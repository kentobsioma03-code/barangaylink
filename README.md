# BarangayLink
User accounts and authentication module (PHP 8, MySQL/MariaDB, HTML/CSS).

## Setup (XAMPP)
1. Install XAMPP with PHP 8.0 or later. Start Apache and MySQL.
2. Copy this folder to `C:\xampp\htdocs\barangaylink` (the name must match).
3. In http://localhost/phpmyadmin, use Import and choose `database.sql`.
4. Open http://localhost/barangaylink/setup.php and create the first admin.
5. Log in as admin, then add a staff account. Residents use "Create an account".

To edit in Visual Studio 2022: File > Open > Folder. Run the site through XAMPP, not the VS Run button.

If your MySQL root user has a password, change it in `includes/config.php`.

## Roles
Resident: dashboard, own profile. Staff: dashboard, resident records. Admin: the same records plus activation and staff accounts.
