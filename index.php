<?php
require_once __DIR__ . '/includes/init.php';

// Send logged-in users to the dashboard; everyone else to login
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
} else {
    header('Location: login.php');
}
exit;
