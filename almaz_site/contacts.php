<?php

require_once __DIR__ . '/includes/db.php';

$page_title = 'Контакты - ООО «Алмаз»';
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '' || $email === '' || $message === '') {
        $error = 'Заполните все обязательные поля';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Укажите корректный email';
    } elseif (createContactRequest([
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'message' => $message,
    ])) {
        $success = 'Сообщение отправлено! Мы свяжемся с вами в ближайшее время.';
        $_POST = [];
    } else {
        $error = 'Не удалось сохранить сообщение. Попробуйте позже.';
    }
}

include 'includes/header.php';
?>

<section class="contacts-page">
    <div class="container">
        <h1 style="margin-bottom: 30px;">Контакты</h1>

        <div class="contacts-grid">
            <div class="contacts-info">
                <h2>Свяжитесь с нами</h2>

                <div class="contact-item">
                    <div class="contact-icon">📍</div>
                    <div class="contact-details">
                        <h4>Адрес</h4>
                        <p>Иркутская область, г. Иркутск, ул. Байкальская, д. 346/4</p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-icon">☎</div>
                    <div class="contact-details">
                        <h4>Телефон</h4>
                        <p>+7 (999) 603-33-88</p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-icon">✉</div>
                    <div class="contact-details">
                        <h4>Email</h4>
                        <p>sk_Almaz@bk.ru</p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-icon">⏱</div>
                    <div class="contact-details">
                        <h4>Режим работы</h4>
                        <p>Пн-Пт: 9:00 - 18:00<br>Сб-Вс: выходные</p>
                    </div>
                </div>
            </div>

            <div class="contact-map">
                <iframe
                    src="https://yandex.ru/map-widget/v1/?ll=104.371632%2C52.252957&z=17&l=map&pt=104.371632%2C52.252957%2Ccomma"
                    width="100%"
                    height="100%"
                    frameborder="0"
                    style="border-radius: 12px;">
                </iframe>
            </div>

            <div class="contact-form-card">
                <h2>Форма обратной связи</h2>

                <?php if ($success): ?>
                <div class="auth-success"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>

                <?php if ($error): ?>
                <div class="auth-error"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <form method="POST" class="contact-form">
                    <div class="form-group">
                        <label for="name" class="form-label">Ваше имя *</label>
                        <input type="text" id="name" name="name" class="form-input" required placeholder="Иванов Иван" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label for="email" class="form-label">Email *</label>
                        <input type="email" id="email" name="email" class="form-input" required placeholder="example@mail.ru" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label for="phone" class="form-label">Телефон</label>
                        <input type="tel" id="phone" name="phone" class="form-input" placeholder="+7 (999) 123-45-67" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label for="message" class="form-label">Сообщение *</label>
                        <textarea id="message" name="message" class="form-input form-textarea" required placeholder="Ваше сообщение..."><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">Отправить сообщение</button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
