<?php
require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/auth_guard.php';

$userId = $_SESSION['user_id'];
$rawKey = base64_decode($_SESSION['raw_key']);  // convert back to 32 binary bytes
$error   = '';
$success = '';

// ── Handle DELETE ────────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    try {
        $repo = new PasswordRecord();
        if ($repo->delete((int)$_POST['delete_id'], $userId)) {
            $success = 'Record deleted.';
        } else {
            $error = 'Record not found.';
        }
    } catch (Exception $e) {
        $error = 'Could not delete record.';
    }
}

// ── Load all saved passwords ─────────────────────────────────────────────────
$passwords = [];
try {
    $repo      = new PasswordRecord();
    $passwords = $repo->getAllForUser($userId, $rawKey);
} catch (Exception $e) {
    $error = 'Could not load passwords: ' . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard – Password Manager</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav class="navbar">
    <a href="dashboard.php" class="brand">&#128272; Kilocks Password Manager</a>
    <div class="nav-links">
        <span>Welcome, <?= htmlspecialchars($_SESSION['username']) ?></span>
        <a href="add_password.php">+ Add Password</a>
        <a href="change_password.php">Settings</a>
        <a href="logout.php">Log Out</a>
    </div>
</nav>

<div class="container">

    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="dashboard-header">
            <h2>Saved Passwords</h2>
            <a href="add_password.php" class="btn btn-primary">+ Add New</a>
        </div>

        <?php if (empty($passwords)): ?>
            <p class="empty-msg">
                No passwords saved yet. <a href="add_password.php">Add your first one!</a>
            </p>
        <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Service / Website</th>
                    <th>Password</th>
                    <th>Date Added</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($passwords as $i => $row): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= htmlspecialchars($row['service_name']) ?></td>
                    <td class="password-cell">
                       
                      
                        <span class="pwd-hidden"
                              id="pwd-<?= $row['id'] ?>"
                              data-pwd="<?= htmlspecialchars($row['plain_password']) ?>">
                            &#8226;&#8226;&#8226;&#8226;&#8226;&#8226;&#8226;&#8226;
                        </span>
                        <button class="btn btn-secondary"
                                onclick="togglePwd(<?= $row['id'] ?>)"
                                id="btn-<?= $row['id'] ?>">Show</button>
                        <button class="btn btn-secondary"
                                onclick="copyPwd(<?= $row['id'] ?>)">Copy</button>
                    </td>
                    <td><?= htmlspecialchars($row['created_at']) ?></td>
                    <td>
                        <form method="POST" action="dashboard.php"
                              onsubmit="return confirm('Delete this record?')">
                            <input type="hidden" name="delete_id" value="<?= $row['id'] ?>">
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>

</div>

<script>
function togglePwd(id) {
    const span = document.getElementById('pwd-' + id);
    const btn  = document.getElementById('btn-' + id);
    if (span.textContent.includes('\u2022')) {   // bullet character = hidden state
        span.textContent = span.dataset.pwd;
        btn.textContent  = 'Hide';
    } else {
        span.innerHTML = '&#8226;&#8226;&#8226;&#8226;&#8226;&#8226;&#8226;&#8226;';
        btn.textContent = 'Show';
    }
}

function copyPwd(id) {
    const pwd = document.getElementById('pwd-' + id).dataset.pwd;
    navigator.clipboard.writeText(pwd).then(() => {
        alert('Password copied to clipboard!');
    }).catch(() => {
        alert('Could not copy. Try using a modern browser.');
    });
}
</script>

</body>
</html>
