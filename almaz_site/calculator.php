<?php

$page_title = 'Калькулятор - ООО «Алмаз»';
include 'includes/header.php';

$materials = getData('materials.json');
$selectedId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$preVolume = isset($_GET['volume']) ? (float)$_GET['volume'] : 1;
$preDistance = isset($_GET['distance']) ? (int)$_GET['distance'] : 10;
$selectedMaterial = null;
foreach ($materials as $material) {
    if ((int)$material['id'] === $selectedId) {
        $selectedMaterial = $material;
        break;
    }
}
$initialMaterialCost = $selectedMaterial ? ((float)$selectedMaterial['price'] * $preVolume) : 0;
$initialDeliveryCost = $preDistance > 0 ? max($preDistance * 200, 1000) : 0;
$initialTotal = $initialMaterialCost + $initialDeliveryCost;
?>

<section class="calculator-page">
    <div class="container">
        <h1 style="margin-bottom: 30px;">Калькулятор стоимости</h1>

        <div class="calculator-container">
            <div class="calculator-form">
                <h2>Расчет стоимости</h2>
                <form id="calculatorForm">
                    <div class="form-group">
                        <label for="calcMaterial" class="form-label">Выберите материал</label>
                        <select id="calcMaterial" name="material" class="form-select" required>
                            <option value="">Выберите материал</option>
                            <?php foreach ($materials as $m): ?>
                            <option value="<?php echo $m['id']; ?>" data-price="<?php echo $m['price']; ?>" data-name="<?php echo htmlspecialchars($m['name']); ?>" <?php echo $selectedId === $m['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($m['name']); ?> - <?php echo number_format($m['price'], 0, '', ' '); ?>₽/<?php echo $m['unit']; ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="calcVolume" class="form-label">Объем (тонн)</label>
                        <input type="number" id="calcVolume" name="volume" class="form-input" value="<?php echo $preVolume; ?>" min="1" max="10000" required>
                    </div>

                    <div class="form-group">
                        <label for="calcDistance" class="form-label">Расстояние доставки (км)</label>
                        <input type="number" id="calcDistance" name="distance" class="form-input" value="<?php echo $preDistance; ?>" min="0" max="500">
                    </div>

                    <div class="form-group">
                        <label for="calcAddress" class="form-label">Адрес доставки</label>
                        <input type="text" id="calcAddress" name="address" class="form-input" placeholder="г. Якутск, ул. Строителей, 15">
                    </div>

                    <div class="form-group">
                        <label for="calcNotes" class="form-label">Комментарий</label>
                        <textarea id="calcNotes" name="notes" class="form-input form-textarea" placeholder="Дополнительные пожелания..."></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">Добавить в корзину</button>
                </form>
            </div>

            <div class="calculator-result">
                <h2>Результат расчета</h2>

                <div class="result-card">
                    <div class="result-row">
                        <span>Материал:</span>
                        <span id="resultMaterial"><?php echo $selectedMaterial ? htmlspecialchars($selectedMaterial['name']) : '-'; ?></span>
                    </div>
                    <div class="result-row">
                        <span>Объем:</span>
                        <span id="resultVolume"><?php echo $selectedMaterial ? htmlspecialchars((string)$preVolume) . ' т' : '-'; ?></span>
                    </div>
                    <div class="result-row">
                        <span>Стоимость материала:</span>
                        <span id="resultMaterialCost"><?php echo number_format($initialMaterialCost, 0, '', ' '); ?> ₽</span>
                    </div>
                    <div class="result-row">
                        <span>Доставка:</span>
                        <span id="resultDelivery"><?php echo number_format($initialDeliveryCost, 0, '', ' '); ?> ₽</span>
                    </div>
                    <div class="result-row">
                        <span>Итого:</span>
                        <span id="resultTotal"><?php echo number_format($initialTotal, 0, '', ' '); ?> ₽</span>
                    </div>
                </div>

                <p class="result-note">* Окончательная стоимость может отличаться в зависимости от условий доставки. Для точного расчета свяжитесь с нашими менеджерами.</p>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
