<?php
$pesan = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"] ?? "");
    $isi = trim($_POST["isi"] ?? "");
    if ($judul === "" || $isi === "") {
        $pesan = "Judul dan isi wajib diisi.";
    } else {
        $db = new Database();
        $pesan = $db->insertArtikel($judul, $isi) ? "Artikel berhasil ditambahkan." : "Gagal menyimpan.";
    }
}
?>
<h2>Tambah Artikel</h2>
<p><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
<?php
$form = new Form("", "Simpan");
$form->addField("judul", "Judul", "text");
$form->addField("isi", "Isi", "textarea");
$form->displayForm();
