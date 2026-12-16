<?php
require 'includes/config.php'; require 'includes/layout.php';
if (user()) go('index.php');
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $d = [];
    foreach (['first_name','last_name','birthdate','sex','purok','address','contact_no','email'] as $k) $d[$k] = post($k);
    $pw = (string)($_POST['password'] ?? '');
    if (in_array('', $d, true)) $errors[] = 'Fill in all fields.';
    $b = DateTime::createFromFormat('!Y-m-d', $d['birthdate']);
    if (!$b || $b->format('Y-m-d') !== $d['birthdate'] || $b > new DateTime('-18 years')) $errors[] = 'Enter a valid birthdate. You must be at least 18.';
    if (!in_array($d['sex'], ['Male','Female'], true)) $errors[] = 'Select your sex.';
    if (!preg_match('/^(09|\+639)\d{9}$/', $d['contact_no'])) $errors[] = 'Use a mobile number like 09171234567.';
    if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
    foreach (['first_name'=>60,'last_name'=>60,'purok'=>40,'address'=>200,'email'=>120] as $k=>$max)
        if (mb_strlen($d[$k]) > $max) $errors[] = str_replace('_', ' ', ucfirst($k)) . " is too long.";
    if (strlen($pw) < 8 || strlen($pw) > 72) $errors[] = 'Password must be 8 to 72 characters.';
    if ($pw !== (string)($_POST['confirm'] ?? '')) $errors[] = 'Passwords do not match.';
    if (empty($_POST['consent'])) $errors[] = 'You must agree to the data privacy notice.';
    if (!$errors) {
        try {
            q('INSERT INTO residents (first_name,last_name,birthdate,sex,purok,address,contact_no,email,password_hash) VALUES (?,?,?,?,?,?,?,?,?)',
              [...array_values($d), password_hash($pw, PASSWORD_DEFAULT)]);
            go('login.php?registered=1');
        } catch (PDOException $ex) {
            if ($ex->getCode() !== '23000') throw $ex;
            $errors[] = 'An account with this email, or this name and birthdate, already exists.';
        }
    }
}
page_start('Create a resident account');
foreach ($errors as $m) echo '<p class="error">' . e($m) . '</p>';
echo '<form method="post">' . csrf();
field('first_name','First name'); field('last_name','Last name'); field('birthdate','Birthdate','date');
echo '<label>Sex<select name="sex" required><option value="">Select</option>';
foreach (['Male','Female'] as $s) echo '<option' . (post('sex') === $s ? ' selected' : '') . ">$s</option>";
echo '</select></label>';
field('purok','Purok'); field('address','Address'); field('contact_no','Mobile number','tel'); field('email','Email','email');
field('password','Password (8 characters or more)','password'); field('confirm','Confirm password','password');
echo '<label><input type="checkbox" name="consent" value="1" required>I agree that the barangay may collect and use this information to verify my residency and provide barangay services, under the Data Privacy Act of 2012 (RA 10173).</label>';
echo '<button>Create account</button></form><p><a href="login.php">Back to log in</a></p>';
page_end();
