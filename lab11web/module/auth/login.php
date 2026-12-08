<?php
if (Auth::check()) {
    header("Location: /lab11web/dashboard/index");
    exit;
}

$errors = [];
$email  = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email    = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email === "" || $password === "") {
        $errors[] = "Email dan password wajib diisi.";
    } else {
        $user = $db->findUserByEmail($email);
        if ($user && password_verify($password, $user["password_hash"])) {
            session_regenerate_id(true);
            $_SESSION["user"] = [
                "id"    => (int)$user["id"],
                "nama"  => $user["nama"],
                "email" => $user["email"],
                "role"  => $user["role"],
            ];
            header("Location: /lab11web/dashboard/index");
            exit;
        } else {
            $errors[] = "Email atau password salah.";
        }
    }
}
?>
<div class="card auth-card">
    <h2>Login Pengguna</h2>
    <p class="subtitle">Masuk menggunakan email dan password akun Anda.</p>

    <?php if (isset($_GET["registered"]) && $_GET["registered"] === "1"): ?>
        <div class="alert alert-success">Registrasi berhasil! Silakan login menggunakan akun Anda.</div>
    <?php endif; ?>

    <?php if (isset($_GET["logout"]) && $_GET["logout"] === "1"): ?>
        <div class="alert alert-info">Anda telah berhasil logout dari sesi.</div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $err): ?>
                <p><?= htmlspecialchars($err, ENT_QUOTES, "UTF-8") ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form action="/lab11web/auth/login" method="POST" class="app-form">
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" value="<?= htmlspecialchars($email, ENT_QUOTES, "UTF-8") ?>" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" required>
        </div>
        <button type="submit" class="btn btn-primary">Masuk</button>
    </form>

    <p class="auth-switch">Belum memiliki akun? <a href="/lab11web/auth/register">Registrasi di sini</a></p>
</div>
