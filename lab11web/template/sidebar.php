<?php
$activeUser = Auth::user();
?>
<aside class="sidebar">
    <nav>
        <ul>
            <?php if ($activeUser): ?>
                <li><a href="/lab11web/dashboard/index">Dashboard</a></li>
                <li><a href="/lab11web/dashboard/profil">Profil Saya</a></li>
                <li><a href="/lab11web/barang/index">Daftar Barang</a></li>
                <li><a href="/lab11web/barang/tambah">Tambah Barang</a></li>
                <?php if (($activeUser["role"] ?? "") === "admin"): ?>
                    <li><a href="/lab11web/admin/kelola">Kelola Admin</a></li>
                <?php endif; ?>
                <li><a href="/lab11web/auth/logout" class="logout-link">Logout</a></li>
            <?php else: ?>
                <li><a href="/lab11web/barang/index">Daftar Barang</a></li>
                <li><a href="/lab11web/auth/login">Login</a></li>
                <li><a href="/lab11web/auth/register">Registrasi</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</aside>
