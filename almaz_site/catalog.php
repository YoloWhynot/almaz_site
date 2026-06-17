<?php

$page_title = 'Каталог - ООО «Алмаз»';
include 'includes/header.php';

$allMaterials = getData('materials.json');
$categories = array_unique(array_column($allMaterials, 'category'));

$category = isset($_GET['category']) ? $_GET['category'] : '';

if ($category) {
    $materials = array_filter($allMaterials, function($m) use ($category) {
        return $m['category'] === $category;
    });
} else {
    $materials = $allMaterials;
}

function short_text($text, $max = 80) {
    $text = trim($text);
    if (strlen($text) <= $max) return $text;
    $short = substr($text, 0, $max);
    $pos = strrpos($short, ' ');
    if ($pos > 10) {
        return substr($short, 0, $pos) . '...';
    }
    return $short . '...';
}
?>

<div class="page-header">
    <div class="container">
        <h1>Каталог материалов</h1>
        <p>Качественные сыпучие строительные материалы с доставкой</p>
        <div class="breadcrumb">
            <a href="index.php">Главная</a>
            <span>•</span>
            <span>Каталог</span>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="catalog-filters">
            <a href="catalog.php" class="filter-btn <?php echo !$category ? 'active' : ''; ?>">Все</a>
            <?php foreach ($categories as $cat): ?>
            <a href="catalog.php?category=<?php echo urlencode($cat); ?>" class="filter-btn <?php echo $category === $cat ? 'active' : ''; ?>"><?php echo htmlspecialchars($cat); ?></a>
            <?php endforeach; ?>
        </div>

        <div class="catalog-grid">
            <?php foreach ($materials as $material): ?>
            <div class="material-card" onclick="window.location.href='product.php?id=<?php echo $material['id']; ?>'">
                <div class="material-image">
                    <?php 
                    $img_path = 'img/' . ($material['image'] ?? 'default.jpg');
                    if (!empty($material['image']) && $material['image'] !== 'default.jpg' && (isExternalImage($material['image']) || file_exists($img_path))): 
                    ?>
                        <img src="<?php echo isExternalImage($material['image']) ? htmlspecialchars($material['image']) : htmlspecialchars($img_path); ?>" alt="<?php echo htmlspecialchars($material['name']); ?>">
                    <?php else: ?>
                        <?php
                        $icon = '🪨';
                        if ($material['category'] === 'Песок') $icon = '🏖️';
                        elseif ($material['category'] === 'Щебень') $icon = '⛏️';
                        elseif ($material['category'] === 'ПГС') $icon = '🌍';
                        elseif ($material['category'] === 'ЦПС') $icon = '🏭';
                        echo $icon;
                        ?>
                    <?php endif; ?>
                </div>
                <div class="material-info">
                    <div class="material-category"><?php echo htmlspecialchars($material['category']); ?></div>
                    <h3 class="material-name"><?php echo htmlspecialchars($material['name']); ?></h3>
                    <p style="color: var(--text-gray); font-size: 0.9rem; margin-bottom: 10px;">
                        <?php echo short_text($material['description'], 90); ?>
                    </p>
                    <div class="material-price"><?php echo number_format($material['price'], 0, '', ' '); ?>₽<span>/ <?php echo htmlspecialchars($material['unit']); ?></span></div>
                    <div class="material-actions">
                        <button class="btn btn-primary btn-sm add-to-cart-btn" data-product-id="<?php echo $material['id']; ?>">В корзину</button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php if (empty($materials)): ?>
        <div style="text-align: center; padding: 60px 20px;">
            <h3>Материалы не найдены</h3>
            <p style="color: var(--text-gray); margin-top: 10px;">Попробуйте выбрать другую категорию</p>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
