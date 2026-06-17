<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/db.php';

if (!function_exists('getData')) {
    function getData($file) {
        $path = __DIR__ . '/../data/' . $file;
        if (file_exists($path)) {
            $json = file_get_contents($path);
            return json_decode($json, true);
        }
        return [];
    }
}

if (!function_exists('saveData')) {
    function saveData($file, $data) {
        $path = __DIR__ . '/../data/' . $file;
        file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
}

$current_page = basename($_SERVER['PHP_SELF'], '.php');

$isLoggedIn = isset($_SESSION['user_id']);
$isAdmin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'ООО «Алмаз» - Поставки сыпучих строительных материалов'; ?></title>
    <link rel="stylesheet" href="css/style.css?v=20260612-2">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="img/logo1.png">
    <link rel="shortcut icon" type="image/png" href="img/logo1.png">
</head>
<body>
    <header class="header">
        <div class="container header-container">
            <a href="index.php" class="logo">
                <img src="img/logo1.png" alt="ООО Алмаз" style="height: 50px; width: auto;">
            </a>
            
            <nav class="nav <?php echo $menu_class ?? ''; ?>" id="mainNav">
                <a href="index.php" class="nav-link <?php echo $current_page === 'index' ? 'active' : ''; ?>">Главная</a>
                <a href="catalog.php" class="nav-link <?php echo $current_page === 'catalog' || $current_page === 'product' ? 'active' : ''; ?>">Каталог</a>
                <a href="calculator.php" class="nav-link <?php echo $current_page === 'calculator' ? 'active' : ''; ?>">Калькулятор</a>
                <a href="about.php" class="nav-link <?php echo $current_page === 'about' ? 'active' : ''; ?>">О компании</a>
                <a href="contacts.php" class="nav-link <?php echo $current_page === 'contacts' ? 'active' : ''; ?>">Контакты</a>
            </nav>
            
            <div class="header-actions">
                <a href="cart.php" class="cart-btn" id="cartBtn">
                    Корзина
                    <span class="cart-count" id="cartCount">0</span>
                </a>

                <?php if ($isAdmin): ?>
                    <a href="admin/index.php" class="admin-header-link">Админ-панель</a>
                <?php endif; ?>
                
                <?php if ($isLoggedIn): ?>
                    <div class="user-menu">
                        <button class="user-btn" id="userBtn" title="Личный кабинет">👤</button>
                        <div class="user-dropdown" id="userDropdown">
                            <div class="user-dropdown-header">
                                <strong><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong>
                                <small><?php echo htmlspecialchars($_SESSION['user_email']); ?></small>
                            </div>
                            <a href="account.php">Личный кабинет</a>
                            <a href="orders.php">Мои заказы</a>
                            <a href="cart.php">Корзина</a>
                            <?php if ($isAdmin): ?>
                                <a href="admin/index.php" class="admin-link">Админ-панель</a>
                            <?php endif; ?>
                            <a href="handler.php?action=logout" class="logout-link">Выход</a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="login.php" class="login-btn">Вход</a>
                <?php endif; ?>
                
                <button class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Меню">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
    </header>
    
    <main class="main-content">
