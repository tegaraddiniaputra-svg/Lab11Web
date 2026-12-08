<?php
session_start();

require_once __DIR__ . '/class/Database.php';
require_once __DIR__ . '/class/Form.php';
require_once __DIR__ . '/class/Auth.php';

$db = new Database();

$path = $_SERVER["PATH_INFO"] ?? "/barang/index";
$segments = array_values(array_filter(explode("/", trim($path, "/"))));

$module = $segments[0] ?? "barang";
$page   = $segments[1] ?? "index";

$routes = [
    "barang/index"     => __DIR__ . "/module/barang/index.php",
    "barang/tambah"    => __DIR__ . "/module/barang/tambah.php",
    "barang/ubah"      => __DIR__ . "/module/barang/ubah.php",
    "auth/register"    => __DIR__ . "/module/auth/register.php",
    "auth/login"       => __DIR__ . "/module/auth/login.php",
    "auth/logout"      => __DIR__ . "/module/auth/logout.php",
    "dashboard/index"  => __DIR__ . "/module/dashboard/index.php",
    "dashboard/profil" => __DIR__ . "/module/dashboard/profil.php",
    "admin/kelola"     => __DIR__ . "/module/admin/kelola.php",
];

$protectedRoutes = [
    "dashboard/index",
    "dashboard/profil",
    "barang/tambah",
    "barang/ubah",
];

$adminRoutes = [
    "admin/kelola",
];

$routeKey = $module . "/" . $page;

// Proteksi route di sisi server sebelum output HTML
if (in_array($routeKey, $adminRoutes, true)) {
    Auth::requireRole("admin");
} elseif (in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
} elseif ($routeKey === "barang/index" && isset($_GET["hapus"])) {
    Auth::requireLogin();
}

// Route logout diproses sebelum template menghasilkan HTML agar header() & setcookie() aman
if ($routeKey === "auth/logout") {
    $db->close();
    require $routes["auth/logout"];
}

include __DIR__ . "/template/header.php";

if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo "<div class='card'><h2>404 - Modul atau halaman tidak ditemukan</h2>";
    echo "<p>Route <code>" . htmlspecialchars($routeKey, ENT_QUOTES, "UTF-8") . "</code> tidak terdaftar pada whitelist router.</p>";
    echo "<p><a class='btn' href='/lab11web/barang/index'>Kembali ke Daftar Barang</a></p></div>";
}

include __DIR__ . "/template/footer.php";
$db->close();
