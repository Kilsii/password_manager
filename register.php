<?php
require_once __DIR__ . '/includes/init.php';

// Already logged in? Go to dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username  = trim($_POST['username']  ?? '');
    $email     = trim($_POST['email']     ?? '');
    $password  = $_POST['password']       ?? '';
    $password2 = $_POST['password2']      ?? '';

    if (!$username || !$email || !$password || !$password2) {
        $error = 'All fields are required.';
    } elseif (strlen($username) < 3) {
        $error = 'Username must be at least 3 characters.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters.';
    } elseif ($password !== $password2) {
        $error = 'Passwords do not match.';
    } else {
        try {
            $user = new User();
            $user->register($username, $email, $password);
            $success = 'Account created successfully! You can now log in.';
        } catch (RuntimeException $e) {
            $error = $e->getMessage();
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
    <title>Register – Password Manager</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container-sm">
    <div class="auth-header">
        <h1>&#128272; Kilocks Password Manager</h1>
        <p>Create your secure account</p>
    </div>

    <div class="card">
        <h2>Register</h2>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success" style="font-size:1.2rem; padding:2rem; text-align:center;">
                <?= htmlspecialchars($success) ?>
                <br><br>
                <a href="login.php" class="btn btn-primary">Go to Login</a>
            </div>
        <?php else: ?>
            <form method="POST" action="register.php">

                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username"
                           value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                           placeholder="e.g. tamerl" required>
                </div>

                <div class="form-group">
                    <label for="email">Email address</label>
                    <input type="email" id="email" name="email"
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                           placeholder="musali@example.com" required>
                </div>

                <div class="form-group">
                    <label for="password">Password <small>(min. 8 characters)</small></label>
                    <input type="password" id="password" name="password"
                           placeholder="Choose a strong password" required>
                </div>

                <div class="form-group">
                    <label for="password2">Confirm password</label>
                    <input type="password" id="password2" name="password2"
                           placeholder="Repeat your password" required>
                </div>

                <button type="submit" class="btn btn-primary btn-full">Create Account</button>
            </form>
        <?php endif; ?>
    </div>

    <p class="auth-footer">
        Already have an account? <a href="login.php">Log in</a>
    </p>
</div>

</body>
</html>