<?php
require '../includes/config.php'; require '../includes/layout.php';
$u = require_role('staff','admin');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_role('admin');
    q('UPDATE residents SET is_active = 1 - is_active WHERE resident_id=?', [(int)post('id')]);
    go('staff/residents.php');
}
$s = is_string($_GET['s'] ?? null) ? trim($_GET['s']) : '';
$rows = q("SELECT * FROM residents WHERE CONCAT(first_name,' ',last_name,' ',purok) LIKE ? ORDER BY last_name LIMIT 100", ["%$s%"]);
page_start('Residents', $u);
echo '<form><label>Search by name or purok<input name="s" value="' . e($s) . '"></label><button>Search</button></form><div class="scroll"><table><tr><th>Name</th><th>Purok</th><th>Contact</th><th>Status</th></tr>';
foreach ($rows as $r) {
    echo '<tr><td>' . e($r['first_name'] . ' ' . $r['last_name']) . '</td><td>' . e($r['purok']) . '</td><td>' . e($r['contact_no']) . '</td><td>' . ($r['is_active'] ? 'Active' : 'Deactivated');
    if ($u['role'] === 'admin') echo '<form method="post">' . csrf() . '<input type="hidden" name="id" value="' . $r['resident_id'] . '"><button>' . ($r['is_active'] ? 'Deactivate' : 'Activate') . '</button></form>';
    echo '</td></tr>';
}
echo '</table></div>';
page_end();
