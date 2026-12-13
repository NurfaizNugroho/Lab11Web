<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Lab11Web - Praktikum 11</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; }
        header { background: #1f3864; color: #fff; padding: 12px 20px; }
        .wrap { display: flex; min-height: 70vh; }
        nav { width: 200px; background: #eef2f8; padding: 16px; }
        nav a { display: block; margin-bottom: 8px; color: #1f3864; text-decoration: none; }
        main { flex: 1; padding: 20px; }
        input, textarea { width: 320px; padding: 6px; margin-bottom: 8px; }
        table { border-collapse: collapse; } td, th { border: 1px solid #999; padding: 6px 10px; }
        footer { background: #eee; padding: 10px 20px; text-align: center; }
    </style>
</head>
<body>
<header><h1>Praktikum 11 - Autentikasi dan Manajemen Sesi</h1></header>
<div class="wrap">
<?php include __DIR__ . "/sidebar.php"; ?>
<main>
