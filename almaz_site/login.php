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

$page_title = 'Вход - ООО «Алмаз»';
$error = '';
$redirect = isset($_GET['redirect']) ? $_GET['redirect'] : 'account.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    $users = getData('users.json');
    
    $userFound = false;
    foreach ($users as $user) {
        if ($user['email'] === $email && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_company'] = $user['company'] ?? '';
            $_SESSION['user_phone'] = $user['phone'] ?? '';
            $_SESSION['role'] = $user['role'];
            
            $userFound = true;
            break;
        }
    }
    
    if ($userFound) {
        header('Location: ' . $redirect);
        exit;
    } else {
        $error = 'Неверный email или пароль';
    }
}

include 'includes/header.php';
?>

<section class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <h1>Вход</h1>
            <p class="subtitle">Войдите в личный кабинет</p>

            <?php if ($error): ?>
            <div class="auth-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST" class="auth-form" action="">
                <input type="hidden" name="redirect" value="<?php echo htmlspecialchars($redirect); ?>">

                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" class="form-input" required placeholder="example@mail.ru" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Пароль</label>
                    <input type="password" id="password" name="password" class="form-input" required placeholder="Введите пароль">
                </div>

                <button type="submit" class="btn btn-primary">Войти</button>
            </form>

            <div class="auth-footer">
                Нет аккаунта? <a href="register.php">Зарегистрироваться</a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
