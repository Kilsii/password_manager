<?php
require_once __DIR__ . '/includes/init.php';

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password']      ?? '';

    if (!$username || !$password) {
        $error = 'Please enter your username and password.';
    } else {
        try {
            $user   = new User();
            $result = $user->login($username, $password);

            if ($result === null) {
                $error = 'Incorrect username or password.';
            } else {
                // Regenerate session ID — prevents session fixation attacks
                session_regenerate_id(true);

                $_SESSION['user_id']  = $result['id'];
                $_SESSION['username'] = $result['username'];
                // The master KEY is stored as base64 in the session
                // so it survives PHP session serialisation
                $_SESSION['raw_key']  = $result['raw_key'];

                header('Location: dashboard.php');
                exit;
            }
        } catch (Exception $e) {
            $error = 'An unexpected error occurred. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login – Password Manager</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container-sm">
    <div class="auth-header">
        <h1>KILOCKS PASSWORD MANAGER</h1>
        <p>&#128272;Log in to access your saved passwords</p>
    </div>

    <div class="card">
        <h2>Log In</h2>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">

            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username"
                       value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                       placeholder="Your username" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password"
                       placeholder="Your password" required>
            </div>

            <button type="submit" class="btn btn-primary btn-full">Log In</button>
        </form>
    </div>

    <p class="auth-footer">
        No account yet? <a href="register.php">Register</a>
    </p>
</div>

</body>
</html>
