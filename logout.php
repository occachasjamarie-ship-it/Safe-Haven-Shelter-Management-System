<?php
require_once __DIR__ . '/config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Csrf::verify();
    Auth::logout();
}
redirect('login.php');
