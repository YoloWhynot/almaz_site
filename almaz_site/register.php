<?php

session_start();

require_once __DIR__ . '/includes/db.php';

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

if (!function_exists('saveData')) {
    function saveData($file, $data) {
        $path = __DIR__ . '/data/' . $file;
        file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
}

$page_title = 'Регистрация - ООО «Алмаз»';
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $company = $_POST['company'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    if (empty($name) || empty($email) || empty($password)) {
        $error = 'Заполните все обязательные поля';
    } elseif ($password !== $confirmPassword) {
        $error = 'Пароли не совпадают';
    } else {
        $users = getData('users.json');
        
        foreach ($users as $user) {
            if ($user['email'] === $email) {
                $error = 'Пользователь с таким email уже существует';
                break;
            }
        }
        
        if (!$error) {
            $newUser = [
                'id' => count($users) + 1,
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'company' => $company,
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'role' => 'user',
                'created' => date('Y-m-d')
            ];
            
            $users[] = $newUser;
            saveData('users.json', $users);
            
            $success = 'Регистрация успешна! Теперь вы можете войти.';
        }
    }
}

include 'includes/header.php';
?>

<section class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <h1>Регистрация</h1>
            <p class="subtitle">Создайте личный кабинет</p>

            <?php if ($error): ?>
            <div class="auth-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
            <div class="auth-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <form method="POST" class="auth-form">
                <div class="form-group">
                    <label for="name" class="form-label">ФИО *</label>
                    <input type="text" id="name" name="name" class="form-input" required placeholder="Иванов Иван Иванович">
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email *</label>
                    <input type="email" id="email" name="email" class="form-input" required placeholder="example@mail.ru">
                </div>

                <div class="form-group">
                    <label for="phone" class="form-label">Телефон</label>
                    <input type="tel" id="phone" name="phone" class="form-input" placeholder="+7 (999) 123-45-67">
                </div>

                <div class="form-group">
                    <label for="company" class="form-label">Компания</label>
                    <input type="text" id="company" name="company" class="form-input" placeholder="ООО «СтройСервис»">
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Пароль *</label>
                    <input type="password" id="password" name="password" class="form-input" required placeholder="Минимум 6 символов">
                </div>

                <div class="form-group">
                    <label for="confirm_password" class="form-label">Подтверждение пароля *</label>
                    <input type="password" id="confirm_password" name="confirm_password" class="form-input" required placeholder="Повторите пароль">
                </div>

                <button type="submit" class="btn btn-primary">Зарегистрироваться</button>
            </form>

            <div class="auth-footer">
                Уже есть аккаунт? <a href="login.php">Войти</a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
