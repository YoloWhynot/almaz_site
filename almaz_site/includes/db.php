<?php

declare(strict_types=1);

const DB_HOST = 'localhost';
const DB_NAME = 'almaz_db';
const DB_USER = 'root';
const DB_PASS = '';
const DB_CHARSET = 'utf8mb4';

function db(): ?PDO
{
    static $pdo = null;
    static $failed = false;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    if ($failed) {
        return null;
    }

    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        return $pdo;
    } catch (PDOException $e) {
        $failed = true;
        return null;
    }
}

function readJsonFallback(string $file): array
{
    $path = __DIR__ . '/../data/' . $file;
    if (!file_exists($path)) {
        return [];
    }

    $data = json_decode((string)file_get_contents($path), true);
    return is_array($data) ? $data : [];
}

function isExternalImage(?string $image): bool
{
    return is_string($image) && (str_starts_with($image, 'http://') || str_starts_with($image, 'https://'));
}

function writeJsonFallback(string $file, array $data): bool
{
    $dir = __DIR__ . '/../data';
    if (!is_dir($dir) && !mkdir($dir, 0755, true)) {
        return false;
    }

    return file_put_contents(
        $dir . '/' . $file,
        json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
    ) !== false;
}

function getData(string $file): array
{
    $pdo = db();
    if (!$pdo) {
        return readJsonFallback($file);
    }

    if ($file === 'users.json') {
        return $pdo->query(
            "SELECT id, name, email, phone, company, password, role, DATE(created_at) AS created
             FROM users
             ORDER BY id"
        )->fetchAll();
    }

    if ($file === 'materials.json') {
        $rows = $pdo->query(
            "SELECT id, name, category, price, unit, description, characteristics, image, popular
             FROM materials
             ORDER BY id"
        )->fetchAll();

        foreach ($rows as &$row) {
            $row['id'] = (int)$row['id'];
            $row['price'] = (int)$row['price'];
            $row['popular'] = (bool)$row['popular'];
            $decoded = json_decode((string)$row['characteristics'], true);
            $row['characteristics'] = is_array($decoded) ? $decoded : [];
        }

        return $rows;
    }

    if ($file === 'orders.json') {
        $orders = $pdo->query(
            "SELECT id, user_id, total, status, delivery_address, delivery_distance,
                    delivery_cost, notes, created_at AS created, completed_at AS completed
             FROM orders
             ORDER BY id"
        )->fetchAll();

        $itemStmt = $pdo->prepare(
            "SELECT material_id, name, quantity, price, total
             FROM order_items
             WHERE order_id = ?
             ORDER BY id"
        );

        foreach ($orders as &$order) {
            $order['id'] = (int)$order['id'];
            $order['user_id'] = (int)$order['user_id'];
            $order['total'] = (int)$order['total'];
            $order['delivery_distance'] = (int)$order['delivery_distance'];
            $order['delivery_cost'] = (int)$order['delivery_cost'];

            $itemStmt->execute([$order['id']]);
            $items = $itemStmt->fetchAll();
            foreach ($items as &$item) {
                $item['material_id'] = (int)$item['material_id'];
                $item['quantity'] = (int)$item['quantity'];
                $item['price'] = (int)$item['price'];
                $item['total'] = (int)$item['total'];
            }
            $order['items'] = $items;
        }

        return $orders;
    }

    return readJsonFallback($file);
}

function saveData(string $file, array $data): bool
{
    $pdo = db();
    if (!$pdo) {
        return writeJsonFallback($file, $data);
    }

    try {
        $pdo->beginTransaction();

        if ($file === 'users.json') {
            $stmt = $pdo->prepare(
                "INSERT INTO users (id, name, email, phone, company, password, role, created_at)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                 ON DUPLICATE KEY UPDATE
                    name = VALUES(name),
                    email = VALUES(email),
                    phone = VALUES(phone),
                    company = VALUES(company),
                    password = VALUES(password),
                    role = VALUES(role),
                    created_at = VALUES(created_at)"
            );
            foreach ($data as $user) {
                $stmt->execute([
                    $user['id'],
                    $user['name'],
                    $user['email'],
                    $user['phone'] ?? '',
                    $user['company'] ?? '',
                    $user['password'],
                    $user['role'] ?? 'user',
                    ($user['created'] ?? date('Y-m-d')) . ' 00:00:00',
                ]);
            }
        } elseif ($file === 'materials.json') {
            $pdo->exec('DELETE FROM materials');
            $stmt = $pdo->prepare(
                "INSERT INTO materials (id, name, category, price, unit, description, characteristics, image, popular)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );
            foreach ($data as $material) {
                $stmt->execute([
                    $material['id'],
                    $material['name'],
                    $material['category'],
                    (int)$material['price'],
                    $material['unit'] ?? '',
                    $material['description'] ?? '',
                    json_encode($material['characteristics'] ?? [], JSON_UNESCAPED_UNICODE),
                    $material['image'] ?? 'default.jpg',
                    !empty($material['popular']) ? 1 : 0,
                ]);
            }
        } elseif ($file === 'orders.json') {
            $pdo->exec('DELETE FROM order_items');
            $pdo->exec('DELETE FROM orders');
            $orderStmt = $pdo->prepare(
                "INSERT INTO orders (id, user_id, total, status, delivery_address, delivery_distance,
                                     delivery_cost, notes, created_at, completed_at)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );
            $itemStmt = $pdo->prepare(
                "INSERT INTO order_items (order_id, material_id, name, quantity, price, total)
                 VALUES (?, ?, ?, ?, ?, ?)"
            );
            foreach ($data as $order) {
                $orderStmt->execute([
                    $order['id'],
                    $order['user_id'],
                    (int)$order['total'],
                    $order['status'] ?? 'pending',
                    $order['delivery_address'] ?? '',
                    (int)($order['delivery_distance'] ?? 0),
                    (int)($order['delivery_cost'] ?? 0),
                    $order['notes'] ?? '',
                    $order['created'] ?? date('Y-m-d H:i:s'),
                    $order['completed'] ?? null,
                ]);

                foreach (($order['items'] ?? []) as $item) {
                    $itemStmt->execute([
                        $order['id'],
                        $item['material_id'],
                        $item['name'],
                        (int)$item['quantity'],
                        (int)$item['price'],
                        (int)$item['total'],
                    ]);
                }
            }
        } else {
            $pdo->rollBack();
            return writeJsonFallback($file, $data);
        }

        $pdo->commit();
        return true;
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        return false;
    }
}

function createOrder(array $order): ?int
{
    $pdo = db();
    if (!$pdo) {
        $orders = getData('orders.json');
        $order['id'] = empty($orders) ? 1 : (max(array_column($orders, 'id')) + 1);
        $orders[] = $order;
        return saveData('orders.json', $orders) ? (int)$order['id'] : null;
    }

    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare(
            "INSERT INTO orders (user_id, total, status, delivery_address, delivery_distance,
                                 delivery_cost, notes, created_at, completed_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $order['user_id'],
            (int)$order['total'],
            $order['status'] ?? 'pending',
            $order['delivery_address'] ?? '',
            (int)($order['delivery_distance'] ?? 0),
            (int)($order['delivery_cost'] ?? 0),
            $order['notes'] ?? '',
            $order['created'] ?? date('Y-m-d H:i:s'),
            $order['completed'] ?? null,
        ]);

        $orderId = (int)$pdo->lastInsertId();
        $itemStmt = $pdo->prepare(
            "INSERT INTO order_items (order_id, material_id, name, quantity, price, total)
             VALUES (?, ?, ?, ?, ?, ?)"
        );

        foreach (($order['items'] ?? []) as $item) {
            $itemStmt->execute([
                $orderId,
                $item['material_id'],
                $item['name'],
                (int)$item['quantity'],
                (int)$item['price'],
                (int)$item['total'],
            ]);
        }

        $pdo->commit();
        return $orderId;
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        return null;
    }
}

function updateOrderStatus(int $orderId, string $status): bool
{
    $allowedStatuses = ['pending', 'in_progress', 'completed', 'cancelled'];
    if (!in_array($status, $allowedStatuses, true)) {
        return false;
    }

    $pdo = db();
    if (!$pdo) {
        $orders = getData('orders.json');
        foreach ($orders as &$order) {
            if ((int)$order['id'] === $orderId) {
                $order['status'] = $status;
                $order['completed'] = $status === 'completed' ? date('Y-m-d H:i:s') : null;
                return saveData('orders.json', $orders);
            }
        }
        return false;
    }

    $stmt = $pdo->prepare(
        "UPDATE orders
         SET status = ?, completed_at = ?
         WHERE id = ?"
    );
    $stmt->execute([
        $status,
        $status === 'completed' ? date('Y-m-d H:i:s') : null,
        $orderId,
    ]);

    return $stmt->rowCount() > 0;
}

function deleteOrderById(int $orderId): bool
{
    $pdo = db();
    if (!$pdo) {
        $orders = array_values(array_filter(
            getData('orders.json'),
            fn($order) => (int)$order['id'] !== $orderId
        ));
        return saveData('orders.json', $orders);
    }

    $stmt = $pdo->prepare('DELETE FROM orders WHERE id = ?');
    $stmt->execute([$orderId]);
    return $stmt->rowCount() > 0;
}

function ensureContactRequestsTable(PDO $pdo): void
{
    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS contact_requests (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT,
            name VARCHAR(150) NOT NULL,
            email VARCHAR(190) NOT NULL,
            phone VARCHAR(50) DEFAULT '',
            message TEXT NOT NULL,
            status ENUM('new', 'processed') NOT NULL DEFAULT 'new',
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY contact_requests_status_index (status)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    );
}

function createContactRequest(array $request): bool
{
    $pdo = db();
    if (!$pdo) {
        return writeJsonFallback('contact_requests.json', array_merge(
            readJsonFallback('contact_requests.json'),
            [[
                'id' => time(),
                'name' => $request['name'],
                'email' => $request['email'],
                'phone' => $request['phone'] ?? '',
                'message' => $request['message'],
                'status' => 'new',
                'created' => date('Y-m-d H:i:s'),
            ]]
        ));
    }

    ensureContactRequestsTable($pdo);
    $stmt = $pdo->prepare(
        "INSERT INTO contact_requests (name, email, phone, message)
         VALUES (?, ?, ?, ?)"
    );

    return $stmt->execute([
        $request['name'],
        $request['email'],
        $request['phone'] ?? '',
        $request['message'],
    ]);
}

function getContactRequests(): array
{
    $pdo = db();
    if (!$pdo) {
        return readJsonFallback('contact_requests.json');
    }

    ensureContactRequestsTable($pdo);
    return $pdo->query(
        "SELECT id, name, email, phone, message, status, created_at AS created
         FROM contact_requests
         ORDER BY id DESC"
    )->fetchAll();
}
