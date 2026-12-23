<?php
/*
 * Full Name: Nurnisrin Sofiyya binti Hasan
 * Student Reg. Number: 18DIT25F1021
 * Class: DIT4B
 * Track & Group: SW4_G1
 * Course: DFP40443 - Full Stack Web Development
 * Assessment: Practical Work 1
 * Academic Session: Session II : 2026/2027
 */

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => false,
    'httponly' => true,
    'samesite' => 'Lax'
]);

session_start();

$users = require __DIR__ . '/data/users.php';

$error = '';
$remainingTime = 0;

if (isset($_SESSION['lockout_until'])) {
    $remainingTime = $_SESSION['lockout_until'] - time();

    if ($remainingTime <= 0) {
        unset($_SESSION['lockout_until']);
        $_SESSION['login_attempts'] = 0;
        $remainingTime = 0;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if ($remainingTime > 0) {
        $error = 'Too many failed attempts. Please try again in '
            . $remainingTime . ' seconds.';
    } else {

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (
            isset($users[$username]) &&
            password_verify($password, $users[$username]['password'])
        ) {

            session_regenerate_id(true);

            $_SESSION['user'] = $username;
            $_SESSION['login_attempts'] = 0;

            unset($_SESSION['lockout_until']);

            header('Location: index.php');
            exit;
        } else {

            $_SESSION['login_attempts'] =
                ($_SESSION['login_attempts'] ?? 0) + 1;

            if ($_SESSION['login_attempts'] >= 3) {

                $_SESSION['lockout_until'] = time() + 300;

                $remainingTime = 300;

                $error = 'Too many failed attempts. Please try again in 300 seconds.';
            } else {

                $error = 'Invalid username or password.';
            }
        }
    }
}
require_once __DIR__ . '/includes/header.php';
?>

<h2>Login</h2>

<?php if ($error): ?>
    <div class="alert alert-danger">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<?php if (isset($_GET['status']) && $_GET['status'] === 'timeout'): ?>
    <div class="alert alert-warning">
        Your session has expired due to inactivity. Please login again.
    </div>
<?php endif; ?>

<form method="POST">

    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="text" name="username"
               class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password"
               class="form-control" required>
    </div>

    <button type="submit" class="btn btn-primary">
        Login
    </button>
</form>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

