<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\Database\Connection;
use App\Database\Migration;

try {
    $config = require __DIR__ . '/config/config.php';
    $db = Connection::getInstance($config['database']);

    $migration = new Migration($db);
    $migration->run();
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
