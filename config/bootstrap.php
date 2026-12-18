<?php

spl_autoload_register(function ($class) {
    $file = __DIR__ . '/../classes/' . $class . '.php';
    if (is_file($file)) {
        require $file;
    }
});

require_once __DIR__ . '/helpers.php';

$config = Database::config();
error_reporting(E_ALL);
ini_set('display_errors', $config['debug'] ? '1' : '0');

Session::start();
$pdo = Database::connect();
