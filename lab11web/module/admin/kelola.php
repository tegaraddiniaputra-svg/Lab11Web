<?php
Auth::requireRole("admin");
$users = $db->getAllUsers();
?>
<div class="card">
    <h2>Panel Admin — Kelola Pengguna</h2>
    <p class="subtitle">Halaman ini dilindungi otorisasi khusus role <strong>admin</strong>.</p>

    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($users)): ?>
                <tr>
                    <td colspan="4" style="text-align:center;">Belum ada data pengguna.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td><?= htmlspecialchars((string)$u["id"], ENT_QUOTES, "UTF-8") ?></td>
                        <td><?= htmlspecialchars($u["nama"], ENT_QUOTES, "UTF-8") ?></td>
                        <td><?= htmlspecialchars($u["email"], ENT_QUOTES, "UTF-8") ?></td>
                        <td><span class="badge badge-role"><?= htmlspecialchars($u["role"], ENT_QUOTES, "UTF-8") ?></span></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
