<?php
// Adds an admin. Command line only: php create_admin.php <username>   (the password is asked for)
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require __DIR__ . '/includes/db.php';
$name = $argv[1] ?? '';
if ($name === '') exit("Usage: php create_admin.php <username>\n");
echo 'Password (at least 10 characters): ';
$password = rtrim((string) fgets(STDIN), "\r\n");
if (strlen($password) < 10) exit("Too short.\n");
$hash = password_hash($password, PASSWORD_DEFAULT);
$add = $con->prepare('INSERT INTO admin (admin_username, admin_name, admin_password) VALUES (?, ?, ?)');
$add->bind_param('sss', $name, $name, $hash);
echo $add->execute() ? "Added.\n" : "Could not add the admin.\n";
