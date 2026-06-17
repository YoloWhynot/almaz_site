<?php

session_start();

require_once __DIR__ . '/includes/db.php';

$page_title = 'Мои заказы - ООО «Алмаз»';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php?redirect=orders.php');
    exit;
}

if (!function_exists('getData')) {
    function getData($file) {
        $path = __DIR__ . '/data/' . $file;
        if (file_exists($path)) {
            $json = file_get_contents($path);
            return json_decode($json, true);
        }
        return [];
    }
}

include 'includes/header.php';

$userId = $_SESSION['user_id'];
$orders = getData('orders.json');
$userOrders = array_filter($orders, function($o) use ($userId) {
    return $o['user_id'] == $userId;
});
$userOrders = array_reverse($userOrders);
?>

<section class="orders-page">
    <div class="container">
        <h1 style="margin-bottom: 30px;">Мои заказы</h1>

        <?php if (empty($userOrders)): ?>
        <div class="orders-empty">
            <div class="cart-empty-icon">📦</div>
            <h2>У вас пока нет заказов</h2>
            <p>Оформите первый заказ в нашем каталоге</p>
            <a href="catalog.php" class="btn btn-primary">Перейти в каталог</a>
        </div>
        <?php else: ?>
        <div class="orders-list">
            <?php foreach ($userOrders as $order): ?>
            <div class="order-card">
                <div class="order-header">
                    <div>
                        <div class="order-id">Заказ #<?php echo $order['id']; ?></div>
                        <div class="order-date">Создан: <?php echo date('d.m.Y H:i', strtotime($order['created'])); ?></div>
                    </div>
                    <span class="order-status <?php echo $order['status']; ?>">
                        <?php 
                        $statuses = [
                            'pending' => 'Ожидает',
                            'in_progress' => 'В работе',
                            'completed' => 'Выполнен',
                            'cancelled' => 'Отменен'
                        ];
                        echo $statuses[$order['status']] ?? $order['status'];
                        ?>
                    </span>
                </div>

                <div class="order-items">
                    <?php foreach ($order['items'] as $item): ?>
                    <div class="order-item">
                        <span><?php echo htmlspecialchars($item['name']); ?> × <?php echo $item['quantity']; ?> т</span>
                        <span><?php echo number_format($item['total'], 0, '', ' '); ?>₽</span>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="order-footer">
                    <div>
                        <?php if (!empty($order['delivery_address'])): ?>
                        <div class="order-address">📍 <?php echo htmlspecialchars($order['delivery_address']); ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="order-total"><?php echo number_format($order['total'] + $order['delivery_cost'], 0, '', ' '); ?>₽</div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
