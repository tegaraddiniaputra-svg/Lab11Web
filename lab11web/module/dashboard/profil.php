<?php
$currentUser = Auth::user();
?>
<div class="card">
    <h2>Profil Pengguna</h2>
    <p class="subtitle">Informasi akun yang tersimpan pada sesi aktif saat ini.</p>

    <table class="data-table profile-table">
        <tr>
            <th>ID Pengguna</th>
            <td><?= htmlspecialchars((string)$currentUser["id"], ENT_QUOTES, "UTF-8") ?></td>
        </tr>
        <tr>
            <th>Nama Lengkap</th>
            <td><?= htmlspecialchars($currentUser["nama"], ENT_QUOTES, "UTF-8") ?></td>
        </tr>
        <tr>
            <th>Email</th>
            <td><?= htmlspecialchars($currentUser["email"], ENT_QUOTES, "UTF-8") ?></td>
        </tr>
        <tr>
            <th>Role Akses</th>
            <td><span class="badge badge-role"><?= htmlspecialchars($currentUser["role"], ENT_QUOTES, "UTF-8") ?></span></td>
        </tr>
    </table>

    <div style="margin-top: 18px;">
        <a href="/lab11web/dashboard/index" class="btn btn-secondary">Kembali ke Dashboard</a>
    </div>
</div>
