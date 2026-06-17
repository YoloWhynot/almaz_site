<?php

$page_title = 'Корзина - ООО «Алмаз»';
include 'includes/header.php';

$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$materials = getData('materials.json');

$materialsById = [];
foreach ($materials as $m) {
    $materialsById[$m['id']] = $m;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_to_cart') {
    $productId = (int)$_POST['product_id'];
    $quantity = (int)$_POST['quantity'];
    $deliveryDistance = (int)$_POST['delivery_distance'];
    $deliveryAddress = $_POST['delivery_address'] ?? '';
    $notes = $_POST['notes'] ?? '';
    
    $product = $materialsById[$productId] ?? null;
    
    if ($product) {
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
    }
}

if (isset($_GET['remove'])) {
    $removeId = (int)$_GET['remove'];
    foreach ($cart as $key => $item) {
        if ($item['material_id'] === $removeId) {
            unset($cart[$key]);
            break;
        }
    }
    $_SESSION['cart'] = array_values($cart);
    header('Location: cart.php');
    exit;
}

$subtotal = 0;
$deliveryTotal = 0;
foreach ($cart as $item) {
    $subtotal += $item['total'];
    $deliveryTotal += $item['delivery_distance'] > 0 ? max($item['delivery_distance'] * 200, 1000) : 0;
}
$grandTotal = $subtotal + $deliveryTotal;
?>

<section class="cart-page">
    <div class="container">
        <h1 style="margin-bottom: 30px;">Корзина</h1>

        <?php if (empty($cart)): ?>
        <div class="cart-empty">
            <div class="cart-empty-icon">🛒</div>
            <h2>Корзина пуста</h2>
            <p>Добавьте товары из каталога</p>
            <a href="catalog.php" class="btn btn-primary">Перейти в каталог</a>
        </div>
        <?php else: ?>
        <div class="cart-content">
            <div class="cart-items">
                <?php foreach ($cart as $item): ?>
                <?php
                $productInfo = $materialsById[$item['material_id']] ?? null;
                $image = $productInfo['image'] ?? 'default.jpg';
                $productData = $productInfo ? json_encode($productInfo, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) : '{}';
                ?>
                <div class="cart-item" data-product-id="<?php echo $item['material_id']; ?>">
                    <div class="cart-item-image">
                        <?php if (!empty($image) && $image !== 'default.jpg' && (isExternalImage($image) || file_exists('img/' . $image))): ?>
                            <img src="<?php echo isExternalImage($image) ? htmlspecialchars($image) : 'img/' . htmlspecialchars($image); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                        <?php else: ?>
                            <?php
                            $icon = '🪨';
                            if (strpos($item['name'], 'Песок') !== false) $icon = '🏖️';
                            elseif (strpos($item['name'], 'Щебень') !== false) $icon = '⛏️';
                            elseif (strpos($item['name'], 'ПГС') !== false) $icon = '🌍';
                            elseif (strpos($item['name'], 'ЦПС') !== false) $icon = '🏭';
                            echo $icon;
                            ?>
                        <?php endif; ?>
                    </div>
                    <div class="cart-item-info">
                        <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                        <div class="cart-item-price"><?php echo number_format($item['price'], 0, '', ' '); ?>₽ / т</div>
                        <div class="cart-item-qty">
                            <span>Количество:</span>
                            <strong><?php echo $item['quantity']; ?> т</strong>
                        </div>
                        <?php if (!empty($item['delivery_address'])): ?>
                        <div style="margin-top: 10px; font-size: 0.9rem; color: var(--text-gray);">
                            Адрес доставки: <?php echo htmlspecialchars($item['delivery_address']); ?>
                            <?php if ($item['delivery_distance'] > 0): ?> (<?php echo $item['delivery_distance']; ?> км)<?php endif; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="cart-item-total">
                        <div class="total-price"><?php echo number_format($item['total'], 0, '', ' '); ?>₽</div>
                        <div class="cart-item-actions">
                            <button type="button" 
                                    class="btn btn-secondary btn-sm cart-edit-btn" 
                                    data-product-id="<?php echo $item['material_id']; ?>"
                                    data-product='<?php echo $productData; ?>'
                                    data-current-qty="<?php echo $item['quantity']; ?>"
                                    data-current-distance="<?php echo $item['delivery_distance']; ?>"
                                    data-current-address="<?php echo htmlspecialchars($item['delivery_address'] ?? '', ENT_QUOTES); ?>"
                                    data-current-notes="<?php echo htmlspecialchars($item['notes'] ?? '', ENT_QUOTES); ?>">
                                Изменить
                            </button>
                            <a href="cart.php?remove=<?php echo $item['material_id']; ?>" class="btn btn-secondary btn-sm" style="color: var(--danger);">Удалить</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="cart-summary">
                <h3>Итого</h3>
                <div class="summary-row">
                    <span>Товары:</span>
                    <span><?php echo number_format($subtotal, 0, '', ' '); ?>₽</span>
                </div>
                <div class="summary-row">
                    <span>Доставка:</span>
                    <span><?php echo number_format($deliveryTotal, 0, '', ' '); ?>₽</span>
                </div>
                <div class="summary-row total">
                    <span>Итого:</span>
                    <span><?php echo number_format($grandTotal, 0, '', ' '); ?>₽</span>
                </div>
                <?php if (isset($_SESSION['user_id'])): ?>
                <form method="POST" action="handler.php?action=checkout" style="margin: 0;">
                    <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">Оформить заказ</button>
                </form>
                <?php else: ?>
                <a href="login.php?redirect=cart.php" class="btn btn-primary btn-lg">Войти для оформления</a>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
