<?php

$page_title = 'Главная - ООО «Алмаз»';
$menu_class = 'main-nav';

include 'includes/header.php';
?>

<section class="hero">
    <div class="container">
        <div class="hero-content">
            <span class="hero-badge">Строительно-производственная компания</span>
            <h1>Вместе строим будущее</h1>
            <p class="hero-subtitle">Более 8-ми лет осуществляем производство и поставку инертных материалов (щебень различных фракций, отсев, песок и др.) на территории Сибири и Дальнего Востока</p>
            <div class="hero-actions">
                <a href="catalog.php" class="btn btn-primary btn-lg">Смотреть каталог</a>
                <a href="calculator.php" class="btn btn-outline btn-lg">Калькулятор стоимости</a>
            </div>
            <div class="hero-stats">
                <div class="hero-stat">
                    <div class="hero-stat-value">8+</div>
                    <div class="hero-stat-label">лет на рынке</div>
                </div>
                <div class="hero-stat">
                    <div class="hero-stat-value">10+</div>
                    <div class="hero-stat-label">карьеров</div>
                </div>
                <div class="hero-stat">
                    <div class="hero-stat-value">1000+</div>
                    <div class="hero-stat-label">проектов</div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section" id="services-section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Наши услуги</h2>
            <p class="section-subtitle">Комплексные решения для строительных проектов любой сложности</p>
        </div>
        <div class="services-grid">
            <div class="service-card">
                <div class="service-image">
                    <img src="img/uslugi/kareir.jpg">
                </div>
                <div class="service-content">
                    <h3>Разработка карьеров</h3>
                    <p>В наличии у нашей компании имеется тяжелая строительная техника для разработки карьеров любой сложности. Имеются более 10-ти своих карьеров.</p>
                </div>
            </div>
            <div class="service-card">
                <div class="service-image">
                    <img src="img/uslugi/materials.png">
                </div>
                <div class="service-content">
                    <h3>Производство инертных материалов</h3>
                    <p>ПГС, строительный песок, щебень из плотных горных пород, ЦПС. Материалы соответствуют по качеству требованиям ГОСТ.</p>
                </div>
            </div>
            <div class="service-card">
                <div class="service-image">
                    <img src="img/uslugi/sroitel.jpg">
                </div>
                <div class="service-content">
                    <h3>Строительно-монтажные работы</h3>
                    <p>Строительство дорог, строительство площадных объектов для различного использования. Работаем в тяжелых условиях.</p>
                </div>
            </div>
            <div class="service-card">
                <div class="service-image">
                    <img src="img/uslugi/poiskiocenka.jpg">
                </div>
                <div class="service-content">
                    <h3>Доставка материалов</h3>
                    <p>Оперативная доставка сыпучих материалов собственным автопарком. Работаем по всей территории Сибири и Дальнего Востока.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Популярные материалы</h2>
            <p class="section-subtitle">Качественные строительные материалы с доставкой</p>
        </div>
        <div class="materials-grid">
            <?php
            $materials = getData('materials.json');
            $popularMaterials = array_filter($materials, function($m) {
                return isset($m['popular']) && $m['popular'];
            });
            $popularMaterials = array_slice($popularMaterials, 0, 4);

            foreach ($popularMaterials as $material):
            ?>
            <div class="material-card" onclick="window.location.href='product.php?id=<?php echo $material['id']; ?>'">
                <div class="material-image">
                    <?php if (!empty($material['image']) && $material['image'] !== 'default.jpg' && (isExternalImage($material['image']) || file_exists('img/' . $material['image']))): ?>
                    <img src="<?php echo isExternalImage($material['image']) ? htmlspecialchars($material['image']) : 'img/' . htmlspecialchars($material['image']); ?>" alt="<?php echo htmlspecialchars($material['name']); ?>">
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
                    <div class="material-price"><?php echo number_format($material['price'], 0, '', ' '); ?>₽<span>/ <?php echo htmlspecialchars($material['unit']); ?></span></div>
                    <div class="material-actions">
                        <button class="btn btn-primary btn-sm add-to-cart-btn" data-product-id="<?php echo $material['id']; ?>">В корзину</button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div style="text-align: center; margin-top: 40px;">
            <a href="catalog.php" class="btn btn-dark btn-lg">Перейти в каталог</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Ключевые проекты</h2>
            <p class="section-subtitle">Участие в крупнейших инфраструктурных проектах России</p>
        </div>
        <div class="projects-grid">
            <div class="project-card">
                <img src="img/projects/silasibiri.jpg">
                <div class="project-overlay">
                    <h3>Магистральный газопровод «Сила Сибири»</h3>
                    <p>Поставка инертных материалов для строительства газопровода</p>
                </div>
            </div>
            <div class="project-card">
                <img src="img/projects/mestorojdenie.jpg">
                <div class="project-overlay">
                    <h3>Таас-Юряхское нефтегазоконденсатное месторождение</h3>
                    <p>Обеспечение материалами для разработки месторождения</p>
                </div>
            </div>
            <div class="project-card">
                <img src="img/projects/eastsibir-pacificocean.png">
                <div class="project-overlay">
                    <h3>Нефтепровод «Восточная Сибирь — Тихий Океан»</h3>
                    <p>Поставка материалов для строительства нефтепровода ВСТО</p>
                </div>
            </div>
            <div class="project-card project-card-centered">
                <img src="img/projects/mirniy.jpg">
                <div class="project-overlay">
                    <h3>Новый аэропорт г. Мирный</h3>
                    <p>Строительство и поставка материалов для аэропорта</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="about-section">
            <div class="about-content">
                <h2>О компании ООО «Алмаз»</h2>
                <p>ООО «Алмаз» была основана в 2016 году. Наша компания более 8-ми лет осуществляет производство и поставку инертных материалов на территории Сибири и Дальнего Востока.</p>
                <p>В восточном векторе наша компания принимает активное участие в строительстве и поставке инертных материалов в крупнейших инфраструктурных проектах.</p>
                <div class="about-features">
                    <div class="about-feature">
                        <div class="about-feature-icon">✓</div>
                        <div class="about-feature-text">
                            <h4>Качество</h4>
                            <p>Сертификат ГОСТ Р ИСО 9001-2015</p>
                        </div>
                    </div>
                    <div class="about-feature">
                        <div class="about-feature-icon">✓</div>
                        <div class="about-feature-text">
                            <h4>Надежность</h4>
                            <p>Беремся только за то, что сможем выполнить</p>
                        </div>
                    </div>
                    <div class="about-feature">
                        <div class="about-feature-icon">✓</div>
                        <div class="about-feature-text">
                            <h4>Гибкость</h4>
                            <p>Учитываем потребности заказчиков</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="about-image">
                <img src="img/logo1.png" alt="Логотип ООО Алмаз">
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Наши партнёры и заказчики</h2>
            <p class="section-subtitle">Работаем с ведущими компаниями России</p>
        </div>
        <div class="partners-grid">
            <div class="partner-item">
                <img src="img/partners/Gazprom.svg" alt="Газпром">
            </div>
            <div class="partner-item">
                <img src="img/partners/caxaneft.jpg" alt="Саханефть">
            </div>
            <div class="partner-item">
                <img src="img/partners/stroyneftegaz.png" alt="Стройтранснефтегаз">
            </div>
            <div class="partner-item">
                <img src="img/partners/BM.png" alt="ВМ">
            </div>
            <div class="partner-item">
                <img src="img/partners/ink.svg" alt="ИНК">
            </div>
            <div class="partner-item">
                <img src="img/partners/Gazprominvest.jpg" alt="Газпром Инвест">
            </div>
            <div class="partner-item">
                <img src="img/partners/interrao.jpg" alt="Интер РАО">
            </div>
            <div class="partner-item">
                <img src="img/partners/Rosneft.svg" alt="Роснефть">
            </div>
            <div class="partner-item">
                <img src="img/partners/taacuryahneftegazodobicha.png" alt="Таас-Юрях Нефтегазодобыча">
            </div>
            <div class="partner-item">
                <img src="img/partners/energoset.jpg" alt="Энергосеть">
            </div>
            <div class="partner-item">
                <img src="img/partners/Gazstroyprom_logo.jpg" alt="Газстройпром">
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
