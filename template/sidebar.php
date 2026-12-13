<nav>
<?php if (Auth::check()): ?>
    <a href="/Lab11Web/dashboard/index">Dashboard</a>
    <a href="/Lab11Web/artikel/index">Daftar Artikel</a>
    <a href="/Lab11Web/artikel/tambah">Tambah Artikel</a>
    <a href="/Lab11Web/profil/index">Profil</a>
    <?php if ((Auth::user()["role"] ?? "") === "admin"): ?>
        <a href="/Lab11Web/admin/kelola">Kelola (Admin)</a>
    <?php endif; ?>
    <a href="/Lab11Web/auth/logout">Logout</a>
<?php else: ?>
    <a href="/Lab11Web/artikel/index">Daftar Artikel</a>
    <a href="/Lab11Web/auth/login">Login</a>
    <a href="/Lab11Web/auth/register">Registrasi</a>
<?php endif; ?>
</nav>
