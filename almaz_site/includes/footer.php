<?php
?>
    </main>
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-section">
                    <h3 class="footer-title">ООО «Алмаз»</h3>
                    <p class="footer-text">Строительно-производственная компания. Более 8-ми лет осуществляем производство и поставку инертных материалов на территории Сибири и Дальнего Востока.</p>
                    <div class="footer-contacts">
                        <a href="tel:+79996033388" class="footer-contact">
                            📞 +7 (999) 603-33-88
                        </a>
                        <a href="mailto:sk_Almaz@bk.ru" class="footer-contact">
                            ✉️ sk_Almaz@bk.ru
                        </a>
                    </div>
                </div>
                
                <div class="footer-section">
                    <h3 class="footer-title">Навигация</h3>
                    <nav class="footer-nav">
                        <a href="index.php">Главная</a>
                        <a href="catalog.php">Каталог</a>
                        <a href="calculator.php">Калькулятор</a>
                        <a href="about.php">О компании</a>
                        <a href="contacts.php">Контакты</a>
                    </nav>
                </div>
                
                <div class="footer-section">
                    <h3 class="footer-title">Услуги</h3>
                    <nav class="footer-nav">
                        <a href="catalog.php?category=Песок">Песок</a>
                        <a href="catalog.php?category=Щебень">Щебень</a>
                        <a href="catalog.php?category=ПГС">ПГС</a>
                        <a href="catalog.php?category=ЦПС">Цементно-песчаные смеси</a>
                    </nav>
                </div>
                
                <div class="footer-section">
                    <h3 class="footer-title">Информация</h3>
                    <nav class="footer-nav">
                        <a href="about.php">О компании</a>
                        <a href="contacts.php">Контакты</a>
                        <a href="calculator.php">Калькулятор</a>
                        <a href="login.php">Вход / Регистрация</a>
                    </nav>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> ООО «Алмаз». Все права защищены.</p>
                <p class="footer-address">Иркутская область, г. Иркутск</p>
            </div>
        </div>
    </footer>
    
    <?php include 'modal.php'; ?>
    
    <script src="js/app.js?v=20260612-2"></script>
</body>
</html>
