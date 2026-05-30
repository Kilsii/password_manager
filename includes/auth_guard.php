<?php

if (!isset($_SESSION['user_id'], $_SESSION['raw_key'])) {
    header('Location: login.php');
    exit;
}
