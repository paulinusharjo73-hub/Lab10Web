<?php
ob_start(); // agar redirect tetap bisa dilakukan setelah header template di-include
session_start();

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require __DIR__ . "/config.php";

define("BASE_URL", rtrim($config["base_url"], "/"));

/* ---------- Helper ---------- */
function e($v)
{
    return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8");
}
function redirect($path)
{
    header("Location: " . BASE_URL . $path);
    exit;
}
function flash($msg)
{
    $_SESSION["flash"] = $msg;
}
function csrf_token()
{
    if (empty($_SESSION["_token"])) $_SESSION["_token"] = bin2hex(random_bytes(32));
    return $_SESSION["_token"];
}
function csrf_ok()
{
    return isset($_POST["_token"], $_SESSION["_token"])
        && hash_equals($_SESSION["_token"], $_POST["_token"]);
}

/* ---------- Routing ---------- */
$path = $_SERVER["PATH_INFO"] ?? "";
if ($path === "") { // cadangan jika PATH_INFO tidak tersedia
    $uri  = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
    $path = (string)substr($uri, strlen(BASE_URL));
    if (strpos($path, "/index.php") === 0) $path = (string)substr($path, strlen("/index.php"));
}
if (trim($path, "/") === "") $path = "/artikel/index";

$segments = array_values(array_filter(explode("/", trim($path, "/"))));
$module   = $segments[0] ?? "artikel";
$page     = $segments[1] ?? "index";

// Whitelist route: hanya route terdaftar yang boleh dimuat
$routes = [
    "artikel/index"   => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah"  => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"    => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus"   => __DIR__ . "/module/artikel/hapus.php",
    "kategori/index"  => __DIR__ . "/module/kategori/index.php",
    "kategori/tambah" => __DIR__ . "/module/kategori/tambah.php",
    "kategori/ubah"   => __DIR__ . "/module/kategori/ubah.php",
    "kategori/hapus"  => __DIR__ . "/module/kategori/hapus.php",
];
$routeKey = $module . "/" . $page;

include __DIR__ . "/template/header.php";

if (isset($routes[$routeKey])) {
    try {
        require $routes[$routeKey];
    } catch (Throwable $ex) {
        error_log($ex->getMessage());
        http_response_code(500);
        echo "<h2>Terjadi kesalahan pada server.</h2>";
    }
} else {
    http_response_code(404);
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
}

include __DIR__ . "/template/footer.php";
?>
