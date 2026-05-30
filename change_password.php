<?php
require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/auth_guard.php';

$userId = $_SESSION['user_id'];
$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $oldPassword = $_POST['old_password']  ?? '';
    $newPassword = $_POST['new_password']  ?? '';
    $confirmNew  = $_POST['confirm_new']   ?? '';

    if (!$oldPassword || !$newPassword || !$confirmNew) {
        $error = 'All fields are required.';
    } elseif (strlen($newPassword) < 8) {
        $error = 'New password must be at least 8 characters.';
    } elseif ($newPassword !== $confirmNew) {
        $error = 'New passwords do not match.';
    } elseif ($oldPassword === $newPassword) {
        $error = 'New password must be different from the current one.';
    } else {
        try {
            $user = new User();
            $user->changePassword($userId, $oldPassword, $newPassword);


            $success = 'Password changed successfully! All your saved passwords are still accessible.';
        } catch (RuntimeException $e) {
            $error = $e->getMessage();
        } catch (Exception $e) {
            $error = 'An unexpected error occurred.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password – Password Manager</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav class="navbar">
    <a href="dashboard.php" class="brand">&#128272; Password Manager</a>
    <div class="nav-links">
        <span>Welcome, <?= htmlspecialchars($_SESSION['username']) ?></span>
        <a href="dashboard.php">&#8592; Dashboard</a>
        <a href="logout.php">Log Out</a>
    </div>
</nav>

<div class="container-sm">

    <div class="card">
        <h2>Change Login Password</h2>
        <p class="hint">
            Changing your login password will automatically re-encrypt your master KEY.
            All saved passwords remain accessible without any changes on your end.
        </p>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success">
                <?= htmlspecialchars($success) ?>
                <a href="dashboard.php">Return to dashboard</a>
            </div>
        <?php endif; ?>

        <form method="POST" action="change_password.php">

            <div class="form-group">
                <label for="old_password">Current Password</label>
                <input type="password" id="old_password" name="old_password"
                       placeholder="Your current password" required>
            </div>

            <div class="form-group">
                <label for="new_password">New Password <small>(min. 8 characters)</small></label>
                <input type="password" id="new_password" name="new_password"
                       placeholder="Choose a new password" required>
            </div>

            <div class="form-group">
                <label for="confirm_new">Confirm New Password</label>
                <input type="password" id="confirm_new" name="confirm_new"
                       placeholder="Repeat new password" required>
            </div>

            <button type="submit" class="btn btn-primary btn-full">Change Password</button>
        </form>
    </div>

    <p class="auth-footer"><a href="dashboard.php">&#8592; Back to Dashboard</a></p>
</div>

</body>
</html>
