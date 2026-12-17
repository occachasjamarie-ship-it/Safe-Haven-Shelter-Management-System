<?php
require_once __DIR__ . '/config.php';
Auth::requireLogin();

$sections = [
    'dashboard' => 'Dashboard',
    'residents' => 'Resident Records',
    'staff' => 'Staff Directory',
    'services' => 'Support Services',
    'inventory' => 'Supplies Inventory',
    'reports' => 'Reports'
];
$page = (string) ($_GET['page'] ?? 'dashboard');
if (!array_key_exists($page, $sections))
    $page = 'dashboard';

$messages = [
    'saved' => 'Record saved successfully.',
    'deleted' => 'Record deleted.',
    'invalid' => 'Please complete all required fields correctly.'
];
$notice = $messages[(string) ($_GET['msg'] ?? '')] ?? '';

function field(string $name, string $label, string $type = 'text', string $value = '', bool $required = true): void
{
    echo '<label>' . e($label) . '</label>';
    echo '<input type="' . e($type) . '" name="' . e($name) . '" value="' . e($value) . '"' . ($required ? ' required' : '') . '>';
}

function render_table(array $records, array $columns, string $page, string $csrf): void
{
    if (!$records) {
        echo '<div class="empty-state"><strong>No records yet</strong><p>Add a sample record using the form.</p></div>';
        return;
    }
    echo '<div class="table-wrap"><table><thead><tr>';
    foreach ($columns as $key => $label)
        echo '<th>' . e($label) . '</th>';
    echo '<th>Action</th></tr></thead><tbody>';
    foreach ($records as $record) {
        echo '<tr>';
        foreach ($columns as $key => $label)
            echo '<td>' . e($record[$key] ?? '') . '</td>';
        echo '<td><form class="inline-form" method="post" action="action.php" onsubmit="return confirm(\'Delete this sample record?\')">';
        echo '<input type="hidden" name="csrf_token" value="' . e($csrf) . '">';
        echo '<input type="hidden" name="action" value="delete"><input type="hidden" name="collection" value="' . e($page) . '">';
        echo '<input type="hidden" name="id" value="' . e($record['id'] ?? '') . '">';
        echo '<button class="btn danger small" type="submit">Delete</button></form></td>';
        echo '</tr>';
    }
    echo '</tbody></table></div>';
}

$residents = $store->all('residents');
$staff = $store->all('staff');
$services = $store->all('services');
$inventory = $store->all('inventory');
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($sections[$page]) ?> | Safe Haven</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>
    <div class="app-shell">
        <aside class="sidebar">
            <a class="brand" href="index.php"><span class="brand-mark">SH</span><span><strong>Safe
                        Haven</strong><small>Shelter Management</small></span></a>
            <div class="nav-label">WORKSPACE</div>
            <?php foreach ($sections as $key => $label): ?>
                <a class="nav-link <?= $page === $key ? 'active' : '' ?>" href="index.php?page=<?= e($key) ?>">
                    <span
                        class="nav-icon"><?= e(['dashboard' => '▦', 'residents' => '♙', 'staff' => '♧', 'services' => '♡', 'inventory' => '▤', 'reports' => '▥'][$key]) ?></span><?= e($label) ?>
                </a>
            <?php endforeach; ?>
            <div class="sidebar-bottom">
                <div class="user-chip">
                    <div class="avatar">A</div>
                    <span><strong><?= e($_SESSION['user']['username']) ?></strong><small><?= e($_SESSION['user']['role']) ?></small></span>
                </div>
                <form method="post" action="logout.php"><input type="hidden" name="csrf_token"
                        value="<?= e($_SESSION['csrf_token']) ?>"><button class="logout-link" type="submit">↪ Sign
                        out</button></form>
            </div>
        </aside>

        <main class="main-content">
            <header class="topbar">
                <div>
                    <p class="eyebrow">SAFE HAVEN / WORKSPACE</p>
                    <h1><?= e($sections[$page]) ?></h1>
                </div>
                <div class="topbar-date"><?= date('F j, Y') ?></div>
            </header>
            <?php if ($notice): ?>
                <div class="alert success"><?= e($notice) ?></div><?php endif; ?>

            <?php if ($page === 'dashboard'): ?>
                <section class="welcome-panel">
                    <div>
                        <p class="eyebrow light">SHELTER OVERVIEW</p>
                        <h2>Good day, <?= e($_SESSION['user']['username']) ?>.</h2>
                        <p>Manage sample records and monitor general shelter operations.</p>
                    </div>
                    <div class="welcome-symbol">♡</div>
                </section>
                <div class="stat-grid">
                    <article class="stat-card"><span class="stat-icon blue">♙</span>
                        <p>Total residents</p><strong><?= count($residents) ?></strong><small>Sample records</small>
                    </article>
                    <article class="stat-card"><span class="stat-icon violet">♧</span>
                        <p>Staff members</p><strong><?= count($staff) ?></strong><small>Staff directory</small>
                    </article>
                    <article class="stat-card"><span class="stat-icon pink">♡</span>
                        <p>Services recorded</p><strong><?= count($services) ?></strong><small>Support activities</small>
                    </article>
                    <article class="stat-card"><span class="stat-icon green">▤</span>
                        <p>Supply items</p><strong><?= count($inventory) ?></strong><small>Inventory entries</small>
                    </article>
                </div>
                <div class="content-card">
                    <div class="card-heading">
                        <div>
                            <h3>Quick access</h3>
                            <p>Choose a module to manage its sample records.</p>
                        </div>
                    </div>
                    <div class="quick-grid">
                        <?php foreach (['residents', 'staff', 'services', 'inventory', 'reports'] as $key): ?>
                            <a class="quick-link"
                                href="index.php?page=<?= e($key) ?>"><span><?= e($sections[$key]) ?></span><b>→</b></a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="notice-panel"><strong>Privacy reminder</strong>
                    <p>This classroom prototype uses local JSON files. Use fictional information only. Never store real
                        shelter addresses, case details, contact information, or safety plans in this demo.</p>
                </div>

            <?php elseif ($page === 'residents'): ?>
                <div class="two-column">
                    <section class="content-card">
                        <div class="card-heading">
                            <div>
                                <h3>Add resident record</h3>
                                <p>Use fictional sample details only.</p>
                            </div>
                        </div>
                        <form method="post" action="action.php" class="form-grid">
                            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>"><input
                                type="hidden" name="action" value="add"><input type="hidden" name="collection"
                                value="residents">
                            <?php field('display_name', 'Display name / alias'); ?>
                            <?php field('age_group', 'Age group (e.g. Adult)'); ?>
                            <label>Program status</label><select name="status" required>
                                <option value="Active">Active</option>
                                <option value="Transitioning">Transitioning</option>
                                <option value="Discharged">Discharged</option>
                            </select>
                            <?php field('date_added', 'Date added', 'date', date('Y-m-d')); ?>
                            <button class="btn primary full-span" type="submit">＋ Add resident</button>
                        </form>
                    </section>
                    <section class="content-card">
                        <div class="card-heading">
                            <div>
                                <h3>Resident records</h3>
                                <p><?= count($residents) ?> records</p>
                            </div>
                        </div>
                        <?php render_table($residents, ['id' => 'Reference', 'display_name' => 'Display name', 'age_group' => 'Age group', 'status' => 'Status', 'date_added' => 'Date added'], 'residents', $_SESSION['csrf_token']); ?>
                    </section>
                </div>

            <?php elseif ($page === 'staff'): ?>
                <div class="two-column">
                    <section class="content-card">
                        <div class="card-heading">
                            <div>
                                <h3>Add staff member</h3>
                                <p>Use fictional staff details.</p>
                            </div>
                        </div>
                        <form method="post" action="action.php" class="form-grid">
                            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>"><input
                                type="hidden" name="action" value="add"><input type="hidden" name="collection"
                                value="staff">
                            <?php field('name', 'Staff name'); ?>
                            <label>Position</label><select name="position">
                                <option>Social Worker</option>
                                <option>House Parent</option>
                                <option>Administrator</option>
                                <option>Health Worker</option>
                                <option>Support Staff</option>
                            </select>
                            <?php field('shift', 'Shift / schedule', 'text', 'Day shift'); ?>
                            <button class="btn primary full-span" type="submit">＋ Add staff</button>
                        </form>
                    </section>
                    <section class="content-card">
                        <div class="card-heading">
                            <div>
                                <h3>Staff directory</h3>
                                <p><?= count($staff) ?> records</p>
                            </div>
                        </div>
                        <?php render_table($staff, ['id' => 'Reference', 'name' => 'Name', 'position' => 'Position', 'shift' => 'Shift'], 'staff', $_SESSION['csrf_token']); ?>
                    </section>
                </div>

            <?php elseif ($page === 'services'): ?>
                <div class="two-column">
                    <section class="content-card">
                        <div class="card-heading">
                            <div>
                                <h3>Record support service</h3>
                                <p>Record general service categories only.</p>
                            </div>
                        </div>
                        <form method="post" action="action.php" class="form-grid">
                            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>"><input
                                type="hidden" name="action" value="add"><input type="hidden" name="collection"
                                value="services">
                            <?php field('service_name', 'Service name'); ?>
                            <label>Category</label><select name="category">
                                <option>Education</option>
                                <option>Health</option>
                                <option>Psychosocial support</option>
                                <option>Livelihood</option>
                                <option>Life skills</option>
                                <option>Other</option>
                            </select>
                            <?php field('service_date', 'Date', 'date', date('Y-m-d')); ?>
                            <label>General status</label><select name="status">
                                <option>Scheduled</option>
                                <option>Completed</option>
                                <option>Pending</option>
                            </select>
                            <button class="btn primary full-span" type="submit">＋ Add service</button>
                        </form>
                    </section>
                    <section class="content-card">
                        <div class="card-heading">
                            <div>
                                <h3>Support services</h3>
                                <p><?= count($services) ?> records</p>
                            </div>
                        </div>
                        <?php render_table($services, ['id' => 'Reference', 'service_name' => 'Service', 'category' => 'Category', 'service_date' => 'Date', 'status' => 'Status'], 'services', $_SESSION['csrf_token']); ?>
                    </section>
                </div>

            <?php elseif ($page === 'inventory'): ?>
                <div class="two-column">
                    <section class="content-card">
                        <div class="card-heading">
                            <div>
                                <h3>Add supply item</h3>
                                <p>Track general shelter supplies.</p>
                            </div>
                        </div>
                        <form method="post" action="action.php" class="form-grid">
                            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>"><input
                                type="hidden" name="action" value="add"><input type="hidden" name="collection"
                                value="inventory">
                            <?php field('item_name', 'Item name'); ?>
                            <label>Category</label><select name="category">
                                <option>Food</option>
                                <option>Hygiene</option>
                                <option>Clothing</option>
                                <option>School supplies</option>
                                <option>Cleaning supplies</option>
                                <option>Other</option>
                            </select>
                            <?php field('quantity', 'Quantity', 'number'); ?>
                            <?php field('unit', 'Unit (pieces, packs, boxes)'); ?>
                            <button class="btn primary full-span" type="submit">＋ Add item</button>
                        </form>
                    </section>
                    <section class="content-card">
                        <div class="card-heading">
                            <div>
                                <h3>Inventory list</h3>
                                <p><?= count($inventory) ?> records</p>
                            </div>
                        </div>
                        <?php render_table($inventory, ['id' => 'Reference', 'item_name' => 'Item', 'category' => 'Category', 'quantity' => 'Quantity', 'unit' => 'Unit'], 'inventory', $_SESSION['csrf_token']); ?>
                    </section>
                </div>

            <?php elseif ($page === 'reports'): ?>
                <div class="content-card">
                    <div class="card-heading">
                        <div>
                            <h3>Shelter summary report</h3>
                            <p>Automatically calculated from the JSON records.</p>
                        </div>
                    </div>
                    <div class="report-grid">
                        <div><span>Resident records</span><strong><?= count($residents) ?></strong></div>
                        <div><span>Active program
                                records</span><strong><?= count(array_filter($residents, fn($r) => ($r['status'] ?? '') === 'Active')) ?></strong>
                        </div>
                        <div><span>Staff members</span><strong><?= count($staff) ?></strong></div>
                        <div><span>Support services</span><strong><?= count($services) ?></strong></div>
                        <div><span>Inventory entries</span><strong><?= count($inventory) ?></strong></div>
                        <div><span>Total supply
                                quantity</span><strong><?= array_sum(array_map(fn($i) => (int) ($i['quantity'] ?? 0), $inventory)) ?></strong>
                        </div>
                    </div>
                    <button class="btn secondary" onclick="window.print()">Print report</button>
                </div>
            <?php endif; ?>

            <footer class="footer">Safe Haven · Student OOP project · Fictional demonstration data only</footer>
        </main>
    </div>
</body>

</html>