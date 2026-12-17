<?php
require_once __DIR__ . '/config.php';
Auth::requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}
Csrf::verify();

$action = (string) ($_POST['action'] ?? '');
$collection = (string) ($_POST['collection'] ?? '');
$allowed = ['residents', 'staff', 'services', 'inventory'];

if (!in_array($collection, $allowed, true)) {
    redirect('index.php?msg=invalid');
}

if ($action === 'delete') {
    $id = trim((string) ($_POST['id'] ?? ''));
    if ($id !== '') {
        $store->delete($collection, $id);
        redirect('index.php?page=' . $collection . '&msg=deleted');
    }
}

$record = ['id' => make_id(strtoupper(substr($collection, 0, 3)))];

switch ($collection) {
    case 'residents':
        $record['display_name'] = trim((string) ($_POST['display_name'] ?? ''));
        $record['age_group'] = trim((string) ($_POST['age_group'] ?? ''));
        $record['status'] = trim((string) ($_POST['status'] ?? 'Active'));
        $record['date_added'] = trim((string) ($_POST['date_added'] ?? ''));
        if ($record['display_name'] === '' || $record['age_group'] === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $record['date_added'])) {
            redirect('index.php?page=residents&msg=invalid');
        }
        break;
    case 'staff':
        $record['name'] = trim((string) ($_POST['name'] ?? ''));
        $record['position'] = trim((string) ($_POST['position'] ?? ''));
        $record['shift'] = trim((string) ($_POST['shift'] ?? ''));
        if ($record['name'] === '' || $record['position'] === '' || $record['shift'] === '') {
            redirect('index.php?page=staff&msg=invalid');
        }
        break;
    case 'services':
        $record['service_name'] = trim((string) ($_POST['service_name'] ?? ''));
        $record['category'] = trim((string) ($_POST['category'] ?? ''));
        $record['service_date'] = trim((string) ($_POST['service_date'] ?? ''));
        $record['status'] = trim((string) ($_POST['status'] ?? 'Pending'));
        if ($record['service_name'] === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $record['service_date'])) {
            redirect('index.php?page=services&msg=invalid');
        }
        break;
    case 'inventory':
        $record['item_name'] = trim((string) ($_POST['item_name'] ?? ''));
        $record['category'] = trim((string) ($_POST['category'] ?? ''));
        $record['quantity'] = filter_var($_POST['quantity'] ?? null, FILTER_VALIDATE_INT);
        $record['unit'] = trim((string) ($_POST['unit'] ?? ''));
        if ($record['item_name'] === '' || $record['quantity'] === false || $record['quantity'] < 0 || $record['unit'] === '') {
            redirect('index.php?page=inventory&msg=invalid');
        }
        break;
}

$store->add($collection, $record);
redirect('index.php?page=' . $collection . '&msg=saved');
