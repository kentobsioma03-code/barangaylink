<?php
function page_start($title, $u = null) {
    $menus = [
        'resident' => ['resident/dashboard.php'=>'Dashboard', 'resident/profile.php'=>'My profile'],
        'staff' => ['staff/dashboard.php'=>'Dashboard', 'staff/residents.php'=>'Residents'],
        'admin' => ['admin/dashboard.php'=>'Dashboard', 'staff/residents.php'=>'Residents', 'admin/staff.php'=>'Staff accounts'],
    ];
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<title>' . e($title) . ' | BarangayLink</title><link rel="stylesheet" href="' . BASE . '/assets/style.css"></head><body><header><b>BarangayLink</b>';
    if ($u) {
        echo '<nav>';
        foreach ($menus[$u['role']] as $href => $label) echo '<a href="' . BASE . "/$href\">$label</a>";
        echo '<form method="post" action="' . BASE . '/logout.php">' . csrf() . '<button>Log out</button></form></nav>';
    }
    echo '</header><main><h1>' . e($title) . '</h1>';
}
function page_end() { echo '</main></body></html>'; }
function field($name, $label, $type = 'text') {
    $v = $type === 'password' ? '' : e(post($name));
    echo "<label>$label<input type=\"$type\" name=\"$name\" value=\"$v\" required></label>";
}
