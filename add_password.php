<?php
require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/auth_guard.php';

$userId = $_SESSION['user_id'];
$rawKey = base64_decode($_SESSION['raw_key']);
$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save'])) {
    $serviceName = trim($_POST['service_name'] ?? '');
    $password    = $_POST['password']           ?? '';

    if (!$serviceName || !$password) {
        $error = 'Service name and password are both required.';
    } else {
        try {
            $repo = new PasswordRecord();
            $repo->save($userId, $rawKey, $serviceName, $password);
            $success = 'Password for "' . htmlspecialchars($serviceName) . '" saved successfully!';
        } catch (Exception $e) {
            $error = 'Could not save: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Password – Password Manager</title>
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

<div class="container" style="max-width:640px">

    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success">
            <?= $success ?> &nbsp;<a href="dashboard.php">View all &rarr;</a>
        </div>
    <?php endif; ?>

    <!-- ── Save form ── -->
    <div class="card">
        <h2>Save a Password</h2>

        <form method="POST" action="add_password.php">

            <div class="form-group">
                <label for="service_name">Service / Website Name</label>
                <input type="text" id="service_name" name="service_name"
                       value="<?= htmlspecialchars($_POST['service_name'] ?? '') ?>"
                       placeholder="e.g. Facebook, Gmail, Netflix" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="text" id="password" name="password"
                       placeholder="Type a password, or generate one below" required>
            </div>

            <button type="submit" name="save" class="btn btn-primary btn-full">
                 Save Password
            </button>
        </form>
    </div>

    <!-- ── Password Generator ── -->
    <div class="card" style="margin-top:1.5rem">
        <h2>&#127922; Password Generator</h2>
        <p class="hint">Set the parameters, click Generate, then click "Use This Password".</p>

        <div class="gen-controls">
            <div>
                <label for="g-length">Total length</label>
                <input type="number" id="g-length" value="12" min="4" max="64">
            </div>
            <div>
                <label for="g-lower">Lowercase</label>
                <input type="number" id="g-lower" value="3" min="0">
            </div>
            <div>
                <label for="g-upper">Uppercase</label>
                <input type="number" id="g-upper" value="3" min="0">
            </div>
            <div>
                <label for="g-nums">Numbers</label>
                <input type="number" id="g-nums" value="2" min="0">
            </div>
            <div>
                <label for="g-spec">Special</label>
                <input type="number" id="g-spec" value="2" min="0">
            </div>
        </div>

        <div style="display:flex;gap:0.75rem;flex-wrap:wrap;margin-bottom:1rem">
            <button class="btn btn-success" onclick="generatePassword()">Generate</button>
            <button class="btn btn-secondary" onclick="useGenerated()"> Use This Password</button>
        </div>

        <label class="gen-label">Generated password:</label>
        <div class="generated-result" id="gen-result">—</div>

        <div id="gen-error" class="alert alert-error" style="display:none;margin-top:0.75rem"></div>
    </div>

</div>

<script>
async function generatePassword() {
    const errBox = document.getElementById('gen-error');
    const result = document.getElementById('gen-result');
    errBox.style.display = 'none';

    const form = new FormData();
    form.append('length',    document.getElementById('g-length').value);
    form.append('lowercase', document.getElementById('g-lower').value);
    form.append('uppercase', document.getElementById('g-upper').value);
    form.append('numbers',   document.getElementById('g-nums').value);
    form.append('special',   document.getElementById('g-spec').value);

    try {
        const resp = await fetch('api/generate_password.php', { method: 'POST', body: form });
        const data = await resp.json();

        if (data.error) {
            errBox.textContent   = data.error;
            errBox.style.display = 'block';
            result.textContent   = '—';
        } else {
            result.textContent = data.password;
        }
    } catch (e) {
        errBox.textContent   = 'Request failed. Make sure your PHP server is running.';
        errBox.style.display = 'block';
    }
}

function useGenerated() {
    const pwd = document.getElementById('gen-result').textContent;
    if (pwd && pwd !== '—') {
        document.getElementById('password').value = pwd;
    }
}
</script>

</body>
</html>
