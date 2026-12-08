<?php
if (isset($_GET["hapus"])) {
    Auth::requireLogin();
    $idHapus = (int)$_GET["hapus"];
    if ($idHapus > 0) {
        $barang = $db->getBarangById($idHapus);
        if ($barang) {
            if (!empty($barang["gambar"])) {
                $filePath = __DIR__ . "/../../assets/img/" . basename($barang["gambar"]);
                if (is_file($filePath)) {
                    @unlink($filePath);
                }
            }
            $db->deleteBarang($idHapus);
        }
    }
    header("Location: /lab11web/barang/index?deleted=1");
    exit;
}

$items = $db->getAllBarang();
$isLoggedIn = Auth::check();
?>
<div class="card">
    <div class="header-flex">
        <div>
            <h2>Daftar Data Barang</h2>
            <p class="subtitle">Manajemen inventaris barang menggunakan PHP OOP dan MySQL.</p>
        </div>
        <?php if ($isLoggedIn): ?>
            <a href="/lab11web/barang/tambah" class="btn btn-primary">+ Tambah Barang</a>
        <?php else: ?>
            <a href="/lab11web/auth/login" class="btn btn-secondary">Login untuk Kelola Data</a>
        <?php endif; ?>
    </div>

    <?php if (isset($_GET["saved"])): ?>
        <div class="alert alert-success">Data barang berhasil disimpan.</div>
    <?php endif; ?>
    <?php if (isset($_GET["deleted"])): ?>
        <div class="alert alert-info">Data barang berhasil dihapus.</div>
    <?php endif; ?>

    <table class="data-table">
        <thead>
            <tr>
                <th>Gambar</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Harga Beli</th>
                <th>Harga Jual</th>
                <th>Stok</th>
                <?php if ($isLoggedIn): ?>
                    <th>Aksi</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($items)): ?>
                <tr>
                    <td colspan="<?= $isLoggedIn ? 7 : 6 ?>" style="text-align:center;">Belum ada data barang.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($items as $row): ?>
                    <tr>
                        <td>
                            <?php if (!empty($row["gambar"])): ?>
                                <img src="/lab11web/assets/img/<?= htmlspecialchars($row["gambar"], ENT_QUOTES, "UTF-8") ?>" alt="Gambar" class="thumb-img">
                            <?php else: ?>
                                <span class="text-muted">Tidak ada</span>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($row["nama"], ENT_QUOTES, "UTF-8") ?></td>
                        <td><?= htmlspecialchars($row["kategori"], ENT_QUOTES, "UTF-8") ?></td>
                        <td>Rp <?= number_format((float)$row["harga_beli"], 0, ",", ".") ?></td>
                        <td>Rp <?= number_format((float)$row["harga_jual"], 0, ",", ".") ?></td>
                        <td><?= htmlspecialchars((string)$row["stok"], ENT_QUOTES, "UTF-8") ?></td>
                        <?php if ($isLoggedIn): ?>
                            <td>
                                <a href="/lab11web/barang/ubah?id=<?= (int)$row["id_barang"] ?>" class="btn btn-sm btn-warning">Ubah</a>
                                <a href="/lab11web/barang/index?hapus=<?= (int)$row["id_barang"] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus barang ini?');">Hapus</a>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
