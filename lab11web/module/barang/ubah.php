<?php
Auth::requireLogin();

$id = (int)($_GET["id"] ?? 0);
$barang = $db->getBarangById($id);

if (!$barang) {
    echo "<div class='card'><h2>Data tidak ditemukan</h2><p><a class='btn' href='/lab11web/barang/index'>Kembali</a></p></div>";
    return;
}

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama       = trim($_POST["nama"] ?? "");
    $kategori   = trim($_POST["kategori"] ?? "");
    $harga_beli = (float)($_POST["harga_beli"] ?? 0);
    $harga_jual = (float)($_POST["harga_jual"] ?? 0);
    $stok       = (int)($_POST["stok"] ?? 0);
    $gambarName = $barang["gambar"];

    if (!empty($_FILES["gambar"]["name"]) && $_FILES["gambar"]["error"] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES["gambar"]["name"], PATHINFO_EXTENSION));
        $allowed = ["jpg", "jpeg", "png", "gif", "webp"];
        if (in_array($ext, $allowed, true)) {
            $gambarName = time() . "_" . preg_replace("/[^a-zA-Z0-9._-]/", "_", basename($_FILES["gambar"]["name"]));
            move_uploaded_file($_FILES["gambar"]["tmp_name"], __DIR__ . "/../../assets/img/" . $gambarName);
        } else {
            $error = "Format gambar harus JPG, PNG, GIF, atau WEBP.";
        }
    }

    if ($error === "") {
        $ok = $db->updateBarang($id, [
            "kategori"   => $kategori,
            "nama"       => $nama,
            "gambar"     => $gambarName,
            "harga_beli" => $harga_beli,
            "harga_jual" => $harga_jual,
            "stok"       => $stok,
        ]);
        if ($ok) {
            header("Location: /lab11web/barang/index?saved=1");
            exit;
        } else {
            $error = "Gagal memperbarui data barang.";
        }
    }
}
?>
<div class="card">
    <h2>Ubah Data Barang</h2>
    <?php if ($error !== ""): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></div>
    <?php endif; ?>

    <?php
    $form = new Form("/lab11web/barang/ubah?id=" . $id, "Perbarui Barang", "multipart/form-data");
    $form->addField("nama", "Nama Barang", "text", $barang["nama"], [], true);
    $form->addField("kategori", "Kategori", "select", $barang["kategori"], [
        "Elektronik" => "Elektronik",
        "Komputer"   => "Komputer",
        "Handphone"  => "Handphone",
        "Aksesoris"  => "Aksesoris",
    ], true);
    $form->addField("harga_beli", "Harga Beli", "number", $barang["harga_beli"], [], true);
    $form->addField("harga_jual", "Harga Jual", "number", $barang["harga_jual"], [], true);
    $form->addField("stok", "Stok", "number", $barang["stok"], [], true);
    $form->addField("gambar", "Ganti Gambar (opsional)", "file");
    $form->displayForm();
    ?>
    <p style="margin-top:14px;"><a href="/lab11web/barang/index" class="btn btn-secondary">Batal</a></p>
</div>
