<?php
// Pemeriksaan role juga diulang di modul (defense in depth)
Auth::requireRole("admin");
?>
<h2>Halaman Pengelolaan (Admin)</h2>
<p>Halaman ini hanya dapat dibuka oleh pengguna dengan role <strong>admin</strong>.</p>
