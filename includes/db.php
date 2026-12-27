<?php
mysqli_report(MYSQLI_REPORT_OFF);

function config($key)
{
    static $file = null;
    if ($file === null) {
        $path = __DIR__ . '/../config.local.php';
        $file = is_file($path) ? require $path : require __DIR__ . '/../config.example.php';
    }
    $env = getenv($key);
    return $env !== false ? $env : $file[$key];
}

$con = new mysqli(config('DB_HOST'), config('DB_USER'), config('DB_PASS'), config('DB_NAME'));
if ($con->connect_errno) {
    error_log('Database: ' . $con->connect_error);
    exit('The shop is not available right now.');
}
$con->set_charset('utf8mb4');

// Form text for a quoted SQL value: HTML is neutralised (it is shown on pages later) and quotes are escaped.
function text_in($value)
{
    global $con;
    return is_string($value) ? $con->real_escape_string(htmlspecialchars(trim($value), ENT_QUOTES)) : '';
}

function id_in($value)
{
    return is_numeric($value) ? max(0, (int) $value) : 0;
}

// Saves an uploaded picture under a new random name. Only real JPEG, PNG, WebP and GIF files are kept.
function save_picture($field)
{
    $tmp = $_FILES[$field]['tmp_name'] ?? '';
    $types = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp', IMAGETYPE_GIF => 'gif'];
    $info = is_uploaded_file($tmp) ? @getimagesize($tmp) : false;
    if (!$info || !isset($types[$info[2]])) return null;
    $name = 'Upload' . date('Ymd') . bin2hex(random_bytes(8)) . '.' . $types[$info[2]];
    return move_uploaded_file($tmp, __DIR__ . '/../upload/Product-Images/' . $name) ? $name : null;
}

function delete_picture($name)
{
    $path = __DIR__ . '/../upload/Product-Images/' . basename((string) $name);
    if ($name && strpos(basename((string) $name), 'Upload') === 0 && is_file($path)) unlink($path);
}

// One token per session; every form that changes something in the admin area carries it.
function csrf_token()
{
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(24));
    return $_SESSION['csrf'];
}

function csrf_ok($given)
{
    return is_string($given) && !empty($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $given);
}
