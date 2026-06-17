<?php

session_start();

require_once __DIR__ . '/includes/db.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

if (!function_exists('getData')) {
    function getData($file) {
        $path = __DIR__ . '/data/' . $file;
        if (!is_dir(__DIR__ . '/data')) {
            mkdir(__DIR__ . '/data', 0755, true);
        }
        if (file_exists($path)) {
            $json = file_get_contents($path);
            $data = json_decode($json, true);
            return is_array($data) ? $data : [];
        }
        return [];
    }
}

if (!function_exists('saveData')) {
    function saveData($file, $data) {
        $path = __DIR__ . '/data/' . $file;
        $dir = dirname($path);
        if (!is_dir($dir)) {
            if (!mkdir($dir, 0755, true)) {
                return false;
            }
        }
        $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        if ($json === false) {
            return false;
        }
        $result = file_put_contents($path, $json);
        return $result !== false;
    }
}

$action = $_GET['action'] ?? $_POST['action'] ?? '';

if ($action === 'get_product') {
    $id = (int)$_GET['id'];
    $materials = getData('materials.json');
    $product = null;
    
    foreach ($materials as $m) {
        if ($m['id'] === $id) {
            $product = $m;
            break;
        }
    }
    
    echo json_encode(['product' => $product]);
    exit;
}

if ($action === 'get_materials') {
    $materials = getData('materials.json');
    echo json_encode(['materials' => $materials]);
    exit;
}

if ($action === 'get_cart') {
    $cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
    echo json_encode(['cart' => $cart]);
    exit;
}

if ($action === 'add_to_cart') {
    $productId = (int)$_POST['product_id'];
    $quantity = (int)$_POST['quantity'];
    $deliveryDistance = (int)$_POST['delivery_distance'];
    $deliveryAddress = $_POST['delivery_address'] ?? '';
    $notes = $_POST['notes'] ?? '';
    
    $materials = getData('materials.json');
    $product = null;
    
    foreach ($materials as $m) {
        if ($m['id'] === $productId) {
            $product = $m;
            break;
        }
    }
    
    if (!$product) {
        echo json_encode(['success' => false, 'message' => 'Товар не найден']);
        exit;
    }
    
    $cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
    
    $found = false;
    foreach ($cart as &$item) {
        if ($item['material_id'] === $productId) {
            $item['quantity'] = $quantity;
            $item['delivery_distance'] = $deliveryDistance;
            $item['delivery_address'] = $deliveryAddress;
            $item['notes'] = $notes;
            $item['total'] = $product['price'] * $quantity;
            $found = true;
            break;
        }
    }
    
    if (!$found) {
        $cart[] = [
            'material_id' => $productId,
            'name' => $product['name'],
            'price' => $product['price'],
            'quantity' => $quantity,
            'delivery_distance' => $deliveryDistance,
            'delivery_address' => $deliveryAddress,
            'notes' => $notes,
            'total' => $product['price'] * $quantity
        ];
    }
    
    $_SESSION['cart'] = $cart;
    
    echo json_encode(['success' => true, 'message' => 'Товар добавлен в корзину']);
    exit;
}

if ($action === 'checkout') {
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php?redirect=cart.php');
        exit;
    }
    
    $cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
    
    if (empty($cart)) {
        header('Location: cart.php');
        exit;
    }
    
    $subtotal = 0;
    $deliveryTotal = 0;
    foreach ($cart as $item) {
        $subtotal += $item['total'];
        $deliveryTotal += $item['delivery_distance'] > 0 ? max($item['delivery_distance'] * 200, 1000) : 0;
    }
    
    $newOrder = [
        'user_id' => $_SESSION['user_id'],
        'items' => array_map(function($item) {
            return [
                'material_id' => $item['material_id'],
                'name' => $item['name'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'total' => $item['total']
            ];
        }, $cart),
        'total' => $subtotal,
        'status' => 'pending',
        'delivery_address' => $cart[0]['delivery_address'] ?? '',
        'delivery_distance' => $cart[0]['delivery_distance'] ?? 0,
        'delivery_cost' => $deliveryTotal,
        'notes' => $cart[0]['notes'] ?? '',
        'created' => date('Y-m-d H:i:s'),
        'completed' => null
    ];
    
    $newOrderId = createOrder($newOrder);

    if (!$newOrderId) {
        header('Location: cart.php?error=order_create_failed');
        exit;
    }
    
    $_SESSION['cart'] = [];
    
    header('Location: orders.php?success=1&order_id=' . $newOrderId);
    exit;
}

if ($action === 'logout') {
    session_destroy();
    header('Location: index.php');
    exit;
}

if ($action === 'update_order_status') {
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        echo json_encode(['success' => false, 'message' => 'Доступ запрещен']);
        exit;
    }
    
    $orderId = (int)$_POST['order_id'];
    $status = $_POST['status'];
    
    if (updateOrderStatus($orderId, $status)) {
        echo json_encode(['success' => true, 'message' => 'Статус обновлен']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Заказ не найден']);
    }
    exit;
}

if ($action === 'delete_order') {
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        echo json_encode(['success' => false, 'message' => 'Доступ запрещен']);
        exit;
    }
    
    $orderId = (int)$_POST['order_id'];
    $deleted = deleteOrderById($orderId);
    if (!$deleted) {
        echo json_encode(['success' => false, 'message' => 'Заказ не найден']);
        exit;
    }

    echo json_encode(['success' => true, 'message' => 'Заказ удален']);
    exit;
}

if ($action === 'add_material') {
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        echo json_encode(['success' => false, 'message' => 'Доступ запрещен']);
        exit;
    }
    
    $name = $_POST['name'] ?? '';
    $category = $_POST['category'] ?? '';
    $price = (int)($_POST['price'] ?? 0);
    $unit = $_POST['unit'] ?? 'тонна';
    $description = $_POST['description'] ?? '';
    $imageUrl = trim($_POST['image_url'] ?? '');
    
    if (empty($name) || empty($category) || $price <= 0) {
        echo json_encode(['success' => false, 'message' => 'Заполните все обязательные поля']);
        exit;
    }
    
    $materials = getData('materials.json');
    
    $newId = 1;
    if (!empty($materials)) {
        $ids = array_column($materials, 'id');
        $newId = max($ids) + 1;
    }
    
    $imageName = filter_var($imageUrl, FILTER_VALIDATE_URL) ? $imageUrl : 'default.jpg';
    
    if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
        $uploadDir = __DIR__ . '/img/';
        
        if (!is_dir($uploadDir)) {
            if (!mkdir($uploadDir, 0755, true)) {
                echo json_encode(['success' => false, 'message' => 'Не удалось создать папку img/']);
                exit;
            }
        }
        
        if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            $errorMessages = [
                1 => 'Файл слишком большой (php.ini)',
                2 => 'Файл слишком большой (форм)',
                3 => 'Файл загружен частично',
                4 => 'Файл не загружен',
                6 => 'Нет временной папки',
                7 => 'Не удалось записать на диск',
                8 => 'PHP-расширение остановило загрузку'
            ];
            $errorMsg = $errorMessages[$_FILES['image']['error']] ?? 'Ошибка #' . $_FILES['image']['error'];
            echo json_encode(['success' => false, 'message' => $errorMsg]);
            exit;
        }
        
        if ($_FILES['image']['size'] > 5 * 1024 * 1024) {
            echo json_encode(['success' => false, 'message' => 'Файл слишком большой (макс 5MB)']);
            exit;
        }
        
        $imageInfo = getimagesize($_FILES['image']['tmp_name']);
        if ($imageInfo === false) {
            echo json_encode(['success' => false, 'message' => 'Недопустимый файл. Загрузите изображение']);
            exit;
        }
        
        $mimeType = $imageInfo['mime'];
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (!in_array($mimeType, $allowedTypes)) {
            echo json_encode(['success' => false, 'message' => 'Недопустимый тип файла. Разрешены: JPG, PNG, GIF, WEBP']);
            exit;
        }
        
        $extMap = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/gif' => 'gif',
            'image/webp' => 'webp'
        ];
        $extension = $extMap[$mimeType];
        
        $imageName = 'material_' . $newId . '_' . time() . '.' . $extension;
        $uploadFile = $uploadDir . $imageName;
        
        if (!move_uploaded_file($_FILES['image']['tmp_name'], $uploadFile)) {
            echo json_encode(['success' => false, 'message' => 'Не удалось сохранить файл. Проверьте права на папку img/']);
            exit;
        }
    }
    
    $newMaterial = [
        'id' => $newId,
        'name' => $name,
        'category' => $category,
        'price' => $price,
        'unit' => $unit,
        'description' => $description,
        'image' => $imageName,
        'popular' => false
    ];
    
    $materials[] = $newMaterial;
    
    if (!saveData('materials.json', $materials)) {
        if ($imageName !== 'default.jpg' && file_exists(__DIR__ . '/img/' . $imageName)) {
            unlink(__DIR__ . '/img/' . $imageName);
        }
        echo json_encode(['success' => false, 'message' => 'Ошибка при сохранении в базу данных']);
        exit;
    }
    
    echo json_encode(['success' => true, 'message' => 'Товар добавлен', 'image' => $imageName]);
    exit;
}

if ($action === 'update_material') {
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        echo json_encode(['success' => false, 'message' => 'Доступ запрещен']);
        exit;
    }
    
    $materialId = (int)$_POST['material_id'];
    $name = $_POST['name'] ?? '';
    $category = $_POST['category'] ?? '';
    $price = (int)($_POST['price'] ?? 0);
    $unit = $_POST['unit'] ?? 'тонна';
    $description = $_POST['description'] ?? '';
    $imageUrl = trim($_POST['image_url'] ?? '');
    
    if (empty($name) || empty($category) || $price <= 0 || $materialId <= 0) {
        echo json_encode(['success' => false, 'message' => 'Заполните все обязательные поля']);
        exit;
    }
    
    $materials = getData('materials.json');
    $materialIndex = -1;
    $oldImage = '';
    
    foreach ($materials as $index => $m) {
        if ($m['id'] === $materialId) {
            $materialIndex = $index;
            $oldImage = $m['image'] ?? 'default.jpg';
            break;
        }
    }
    
    if ($materialIndex === -1) {
        echo json_encode(['success' => false, 'message' => 'Товар не найден']);
        exit;
    }
    
    $imageName = filter_var($imageUrl, FILTER_VALIDATE_URL) ? $imageUrl : $oldImage;
    
    if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
        $uploadDir = __DIR__ . '/img/';
        
        if (!is_dir($uploadDir)) {
            if (!mkdir($uploadDir, 0755, true)) {
                echo json_encode(['success' => false, 'message' => 'Не удалось создать папку img/']);
                exit;
            }
        }
        
        if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            $errorMessages = [
                1 => 'Файл слишком большой (php.ini)',
                2 => 'Файл слишком большой (форм)',
                3 => 'Файл загружен частично',
                4 => 'Файл не загружен',
                6 => 'Нет временной папки',
                7 => 'Не удалось записать на диск',
                8 => 'PHP-расширение остановило загрузку'
            ];
            $errorMsg = $errorMessages[$_FILES['image']['error']] ?? 'Ошибка #' . $_FILES['image']['error'];
            echo json_encode(['success' => false, 'message' => $errorMsg]);
            exit;
        }
        
        if ($_FILES['image']['size'] > 5 * 1024 * 1024) {
            echo json_encode(['success' => false, 'message' => 'Файл слишком большой (макс 5MB)']);
            exit;
        }
        
        $imageInfo = getimagesize($_FILES['image']['tmp_name']);
        if ($imageInfo === false) {
            echo json_encode(['success' => false, 'message' => 'Недопустимый файл. Загрузите изображение']);
            exit;
        }
        
        $mimeType = $imageInfo['mime'];
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (!in_array($mimeType, $allowedTypes)) {
            echo json_encode(['success' => false, 'message' => 'Недопустимый тип файла. Разрешены: JPG, PNG, GIF, WEBP']);
            exit;
        }
        
        $extMap = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/gif' => 'gif',
            'image/webp' => 'webp'
        ];
        $extension = $extMap[$mimeType];
        
        $imageName = 'material_' . $materialId . '_' . time() . '.' . $extension;
        $uploadFile = $uploadDir . $imageName;
        
        if (!move_uploaded_file($_FILES['image']['tmp_name'], $uploadFile)) {
            echo json_encode(['success' => false, 'message' => 'Не удалось сохранить файл. Проверьте права на папку img/']);
            exit;
        }
        
        if ($oldImage !== 'default.jpg' && !isExternalImage($oldImage) && file_exists(__DIR__ . '/img/' . $oldImage)) {
            unlink(__DIR__ . '/img/' . $oldImage);
        }
    }
    
    $materials[$materialIndex]['name'] = $name;
    $materials[$materialIndex]['category'] = $category;
    $materials[$materialIndex]['price'] = $price;
    $materials[$materialIndex]['unit'] = $unit;
    $materials[$materialIndex]['description'] = $description;
    $materials[$materialIndex]['image'] = $imageName;
    
    if (!saveData('materials.json', $materials)) {
        if ($imageName !== $oldImage && !isExternalImage($imageName) && file_exists(__DIR__ . '/img/' . $imageName)) {
            unlink(__DIR__ . '/img/' . $imageName);
        }
        echo json_encode(['success' => false, 'message' => 'Ошибка при сохранении в базу данных']);
        exit;
    }
    
    echo json_encode(['success' => true, 'message' => 'Товар обновлен', 'image' => $imageName]);
    exit;
}

if ($action === 'delete_material') {
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        echo json_encode(['success' => false, 'message' => 'Доступ запрещен']);
        exit;
    }
    
    $materialId = (int)$_POST['material_id'];
    $materials = getData('materials.json');
    
    $materialToDelete = null;
    foreach ($materials as $m) {
        if ($m['id'] === $materialId) {
            $materialToDelete = $m;
            break;
        }
    }
    
    if ($materialToDelete && !empty($materialToDelete['image']) && $materialToDelete['image'] !== 'default.jpg' && !isExternalImage($materialToDelete['image'])) {
        $photoPath = __DIR__ . '/img/' . $materialToDelete['image'];
        if (file_exists($photoPath)) {
            unlink($photoPath);
        }
    }
    
    $materials = array_filter($materials, function($m) use ($materialId) {
        return $m['id'] !== $materialId;
    });
    
    $materials = array_values($materials);
    saveData('materials.json', $materials);
    
    echo json_encode(['success' => true, 'message' => 'Товар удален']);
    exit;
}

if ($action === 'get_all_orders') {
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        echo json_encode(['success' => false, 'message' => 'Доступ запрещен']);
        exit;
    }
    
    $orders = getData('orders.json');
    echo json_encode(['orders' => $orders]);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Неизвестное действие: ' . $action]);
exit;
