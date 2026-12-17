<?php
declare(strict_types=1);

session_start();

define('APP_NAME', 'Safe Haven');
define('DATA_DIR', __DIR__ . '/assets/classes/data');

require_once __DIR__ . '/assets/classes/Jsonstore.php';
require_once __DIR__ . '/assets/classes/auth.php';
require_once __DIR__ . '/assets/classes/csrf.php';
require_once __DIR__ . '/assets/classes/Helpers.php';

$store = new JsonStore(DATA_DIR);

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
