<?php
if (Auth::check()) {
    header("Location: /lab11web/dashboard/index");
    exit;
}

$errors = [];
$nama   = "";
$email  = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama            = trim($_POST["nama"] ?? "");
    $email           = trim($_POST["email"] ?? "");
    $password        = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";

    if ($nama === "") {
        $errors[] = "Nama lengkap wajib diisi.";
    }
    if ($email === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Format email tidak valid.";
    }
    if (strlen($password) < 8) {
        $errors[] = "Password minimal 8 karakter.";
    }
    if ($password !== $confirmPassword) {
        $errors[] = "Konfirmasi password tidak cocok.";
    }

    if (empty($errors)) {
        if ($db->findUserByEmail($email)) {
            $errors[] = "Email sudah terdaftar. Silakan gunakan email lain atau login.";
        } else {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            if ($db->registerUser($nama, $email, $passwordHash, "user")) {
                header("Location: /lab11web/auth/login?registered=1");
                exit;
            } else {
                $errors[] = "Gagal menyimpan data registrasi.";
            }
        }
    }
}
?>
<div class="card auth-card">
    <h2>Registrasi Akun Baru</h2>
    <p class="subtitle">Buat akun pengguna untuk mengakses fitur manajemen data inventaris.</p>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul>
                <?php foreach ($errors as $err): ?>
                    <li><?= htmlspecialchars($err, ENT_QUOTES, "UTF-8") ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="/lab11web/auth/register" method="POST" class="app-form">
        <div class="form-group">
            <label for="nama">Nama Lengkap</label>
            <input type="text" name="nama" id="nama" value="<?= htmlspecialchars($nama, ENT_QUOTES, "UTF-8") ?>" required>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" value="<?= htmlspecialchars($email, ENT_QUOTES, "UTF-8") ?>" required>
        </div>
        <div class="form-group">
            <label for="password">Password (minimal 8 karakter)</label>
            <input type="password" name="password" id="password" minlength="8" required>
        </div>
        <div class="form-group">
            <label for="confirm_password">Konfirmasi Password</label>
            <input type="password" name="confirm_password" id="confirm_password" minlength="8" required>
        </div>
        <button type="submit" class="btn btn-primary">Daftar Sekarang</button>
    </form>

    <p class="auth-switch">Sudah punya akun? <a href="/lab11web/auth/login">Login di sini</a></p>
</div>
