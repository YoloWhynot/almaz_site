<?php

$page_title = 'Товар - ООО «Алмаз»';
include 'includes/header.php';

$productId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$materials = getData('materials.json');
$product = null;

foreach ($materials as $m) {
    if ($m['id'] === $productId) {
        $product = $m;
        break;
    }
}

if (!$product) {
    echo '<div class="container" style="padding: 120px 20px 60px; text-align: center;"><h2>Товар не найден</h2><p><a href="catalog.php">Вернуться в каталог</a></p></div>';
    include 'includes/footer.php';
    exit;
}

$page_title = htmlspecialchars($product['name']) . ' - ООО «Алмаз»';
?>

<section class="product-page">
    <div class="container">
        <div class="breadcrumb" style="margin-bottom: 30px;">
            <a href="index.php">Главная</a>
            <span>•</span>
            <a href="catalog.php">Каталог</a>
            <span>•</span>
            <a href="catalog.php?category=<?php echo urlencode($product['category']); ?>"><?php echo htmlspecialchars($product['category']); ?></a>
            <span>•</span>
            <span><?php echo htmlspecialchars($product['name']); ?></span>
        </div>

        <div class="product-detail">
            <div class="product-gallery">
                <?php if (!empty($product['image']) && $product['image'] !== 'default.jpg' && (isExternalImage($product['image']) || file_exists('img/' . $product['image']))): ?>
                <img src="<?php echo isExternalImage($product['image']) ? htmlspecialchars($product['image']) : 'img/' . htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                <?php else: ?>
                <?php
                $icon = '🪨';
                if ($product['category'] === 'Песок') $icon = '🏖️';
                elseif ($product['category'] === 'Щебень') $icon = '⛏️';
                elseif ($product['category'] === 'ПГС') $icon = '🌍';
                elseif ($product['category'] === 'ЦПС') $icon = '🏭';
                echo $icon;
                ?>
                <?php endif; ?>
            </div>

            <div class="product-info">
                <h1><?php echo htmlspecialchars($product['name']); ?></h1>
                <div class="product-meta">
                    <span>Категория: <?php echo htmlspecialchars($product['category']); ?></span>
                </div>
                <div class="product-price-lg"><?php echo number_format($product['price'], 0, '', ' '); ?>₽<span>/ <?php echo htmlspecialchars($product['unit']); ?></span></div>

                <p class="product-description"><?php echo htmlspecialchars($product['description']); ?></p>

                <div class="product-specs">
                    <h3>Характеристики</h3>
                    <div class="specs-list">
                        <?php if (isset($product['characteristics'])): ?>
                        <?php foreach ($product['characteristics'] as $key => $value): ?>
                        <div class="specs-item">
                            <span class="specs-label"><?php echo htmlspecialchars($key); ?></span>
                            <span class="specs-value"><?php echo htmlspecialchars($value); ?></span>
                        </div>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="product-actions">
                    <button class="btn btn-primary btn-lg add-to-cart-btn" data-product-id="<?php echo $product['id']; ?>">Добавить в корзину</button>
                    <a href="calculator.php?id=<?php echo $product['id']; ?>" class="btn btn-secondary btn-lg">Рассчитать стоимость</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
