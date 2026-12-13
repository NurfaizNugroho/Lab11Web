<?php
$db = new Database();
$id = (int) ($_GET["id"] ?? $_POST["id"] ?? 0);
$artikel = $db->getArtikel($id);
$pesan = "";

if (!$artikel) {
    http_response_code(404);
    echo "<p>Artikel tidak ditemukan.</p>";
    return;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"] ?? "");
    $isi = trim($_POST["isi"] ?? "");
    if ($judul === "" || $isi === "") {
        $pesan = "Judul dan isi wajib diisi.";
    } else {
        $pesan = $db->updateArtikel($id, $judul, $isi) ? "Artikel berhasil diubah." : "Gagal mengubah.";
        $artikel = $db->getArtikel($id);
    }
}
?>
<h2>Ubah Artikel</h2>
<p><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
<?php
$form = new Form("/Lab11Web/artikel/ubah?id=" . $id, "Perbarui");
$form->addField("judul", "Judul", "text", $artikel["judul"]);
$form->addField("isi", "Isi", "textarea", $artikel["isi"]);
$form->displayForm();
