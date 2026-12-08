<?php
class Auth
{
    public static function check()
    {
        return isset($_SESSION["user"]) && is_array($_SESSION["user"]) && !empty($_SESSION["user"]["id"]);
    }

    public static function user()
    {
        return self::check() ? $_SESSION["user"] : null;
    }

    public static function requireLogin()
    {
        if (!self::check()) {
            header("Location: /lab11web/auth/login");
            exit;
        }
    }

    public static function requireRole($role)
    {
        self::requireLogin();
        $user = self::user();
        if (($user["role"] ?? "") !== $role) {
            http_response_code(403);
            include __DIR__ . "/../template/header.php";
            echo "<div class='card'><h2>403 - Akses Ditolak</h2>";
            echo "<p>Halaman ini hanya dapat diakses oleh pengguna dengan role <strong>" . htmlspecialchars($role, ENT_QUOTES, "UTF-8") . "</strong>.</p>";
            echo "<p><a class='btn btn-primary' href='/lab11web/dashboard/index'>Kembali ke Dashboard</a></p></div>";
            include __DIR__ . "/../template/footer.php";
            exit;
        }
    }
}
