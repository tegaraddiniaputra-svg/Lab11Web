<?php
$currentUser = Auth::user();
$daftarBarang = $db->getAllBarang();
$totalBarang = count($daftarBarang);
?>
<div class="card">
    <h2>Dashboard Aplikasi</h2>
    <p>Selamat datang kembali, <strong><?= htmlspecialchars($currentUser["nama"], ENT_QUOTES, "UTF-8") ?></strong>!</p>

    <div class="stats-grid">
        <div class="stat-box">
            <span class="stat-label">Status Akun</span>
            <span class="stat-value"><span class="badge badge-role"><?= htmlspecialchars(strtoupper($currentUser["role"]), ENT_QUOTES, "UTF-8") ?></span></span>
        </div>
        <div class="stat-box">
            <span class="stat-label">Email Aktif</span>
            <span class="stat-value"><?= htmlspecialchars($currentUser["email"], ENT_QUOTES, "UTF-8") ?></span>
        </div>
        <div class="stat-box">
            <span class="stat-label">Total Item Barang</span>
            <span class="stat-value"><?= $totalBarang ?> Item</span>
        </div>
    </div>

    <div class="action-bar" style="margin-top: 20px;">
        <a href="/lab11web/barang/index" class="btn btn-primary">Kelola Data Barang</a>
        <a href="/lab11web/dashboard/profil" class="btn btn-secondary">Lihat Profil Saya</a>
        <?php if (($currentUser["role"] ?? "") === "admin"): ?>
            <a href="/lab11web/admin/kelola" class="btn btn-warning">Panel Admin</a>
        <?php endif; ?>
    </div>
</div>
