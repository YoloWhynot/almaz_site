<?php

session_start();

require_once __DIR__ . '/includes/db.php';

$page_title = 'Личный кабинет - ООО «Алмаз»';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php?redirect=account.php');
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
?>

<section class="account-page">
    <div class="container">
        <h1 style="margin-bottom: 30px;">Личный кабинет</h1>

        <div class="account-container">
            <div class="account-sidebar">
                <div class="account-user">
                    <div class="account-avatar">👤</div>
                    <h3><?php echo htmlspecialchars($_SESSION['user_name']); ?></h3>
                    <p><?php echo htmlspecialchars($_SESSION['user_email']); ?></p>
                </div>
                <nav class="account-nav">
                    <a href="account.php" class="active">Мои данные</a>
                    <a href="orders.php">Мои заказы</a>
                    <a href="cart.php">Корзина</a>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <a href="admin/index.php">Админ-панель</a>
                    <?php endif; ?>
                    <a href="handler.php?action=logout">Выход</a>
                </nav>
            </div>

            <div class="account-content">
                <div class="account-section">
                    <h3>Информация о пользователе</h3>
                    <div style="display: grid; gap: 15px;">
                        <div class="specs-item">
                            <span class="specs-label">ФИО:</span>
                            <span class="specs-value"><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                        </div>
                        <div class="specs-item">
                            <span class="specs-label">Email:</span>
                            <span class="specs-value"><?php echo htmlspecialchars($_SESSION['user_email']); ?></span>
                        </div>
                        <?php if (!empty($_SESSION['user_company'])): ?>
                        <div class="specs-item">
                            <span class="specs-label">Компания:</span>
                            <span class="specs-value"><?php echo htmlspecialchars($_SESSION['user_company']); ?></span>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="account-section">
                    <h3>Последние заказы</h3>
                    <?php if (empty($userOrders)): ?>
                        <p style="color: var(--text-gray);">У вас пока нет заказов</p>
                        <a href="catalog.php" class="btn btn-primary" style="margin-top: 15px;">Перейти в каталог</a>
                    <?php else: ?>
                        <div class="orders-list">
                            <?php 
                            $recentOrders = array_slice($userOrders, -3);
                            foreach ($recentOrders as $order): 
                            ?>
                            <div class="order-card">
                                <div class="order-header">
                                    <div>
                                        <div class="order-id">Заказ #<?php echo $order['id']; ?></div>
                                        <div class="order-date"><?php echo date('d.m.Y H:i', strtotime($order['created'])); ?></div>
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
                                <div class="order-footer">
                                    <span class="order-total"><?php echo number_format($order['total'] + $order['delivery_cost'], 0, '', ' '); ?>₽</span>
                                    <a href="orders.php" class="btn btn-secondary btn-sm">Подробнее</a>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
