<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$root = dirname(__DIR__);

require_once $root . '/config/database.php';
require_once $root . '/classes/Database.php';
require_once $root . '/classes/Encryption.php';
require_once $root . '/classes/BaseModel.php';
require_once $root . '/classes/User.php';
require_once $root . '/classes/PasswordRecord.php';
require_once $root . '/classes/PasswordGenerator.php';
