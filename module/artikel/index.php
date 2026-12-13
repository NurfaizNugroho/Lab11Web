<?php
$db = new Database();
$data = $db->getAllArtikel();
?>
<h2>Daftar Artikel</h2>
<table>
    <tr><th>ID</th><th>Judul</th><th>Isi</th><?php if (Auth::check()): ?><th>Aksi</th><?php endif; ?></tr>
    <?php foreach ($data as $row): ?>
    <tr>
        <td><?= (int) $row["id"] ?></td>
        <td><?= htmlspecialchars($row["judul"], ENT_QUOTES, "UTF-8") ?></td>
        <td><?= htmlspecialchars($row["isi"], ENT_QUOTES, "UTF-8") ?></td>
        <?php if (Auth::check()): ?>
        <td>
            <a href="/Lab11Web/artikel/ubah?id=<?= (int) $row["id"] ?>">Ubah</a>
            <form method="post" action="/Lab11Web/artikel/hapus" style="display:inline"
                  onsubmit="return confirm('Hapus artikel ini?')">
                <input type="hidden" name="id" value="<?= (int) $row["id"] ?>">
                <button type="submit">Hapus</button>
            </form>
        </td>
        <?php endif; ?>
    </tr>
    <?php endforeach; ?>
</table>
