<?php
Auth::requireLogin();

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama       = trim($_POST["nama"] ?? "");
    $kategori   = trim($_POST["kategori"] ?? "");
    $harga_beli = (float)($_POST["harga_beli"] ?? 0);
    $harga_jual = (float)($_POST["harga_jual"] ?? 0);
    $stok       = (int)($_POST["stok"] ?? 0);
    $gambarName = "";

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
        $ok = $db->insertBarang([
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
            $error = "Gagal menyimpan data barang ke database.";
        }
    }
}
?>
<div class="card">
    <h2>Tambah Barang Baru</h2>
    <?php if ($error !== ""): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></div>
    <?php endif; ?>

    <?php
    $form = new Form("/lab11web/barang/tambah", "Simpan Barang", "multipart/form-data");
    $form->addField("nama", "Nama Barang", "text", "", [], true);
    $form->addField("kategori", "Kategori", "select", "Elektronik", [
        "Elektronik" => "Elektronik",
        "Komputer"   => "Komputer",
        "Handphone"  => "Handphone",
        "Aksesoris"  => "Aksesoris",
    ], true);
    $form->addField("harga_beli", "Harga Beli", "number", "", [], true);
    $form->addField("harga_jual", "Harga Jual", "number", "", [], true);
    $form->addField("stok", "Stok", "number", "", [], true);
    $form->addField("gambar", "Gambar Barang", "file");
    $form->displayForm();
    ?>
    <p style="margin-top:14px;"><a href="/lab11web/barang/index" class="btn btn-secondary">Batal</a></p>
</div>
