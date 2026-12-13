<?php
// Hapus hanya lewat POST; route sudah dilindungi di index.php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = (int) ($_POST["id"] ?? 0);
    if ($id > 0) {
        $db = new Database();
        $db->deleteArtikel($id);
    }
}
header("Location: /Lab11Web/artikel/index");
exit;
