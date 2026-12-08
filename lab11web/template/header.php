<?php
$activeUser = Auth::user();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Praktikum 11 — Autentikasi, Session &amp; Otorisasi PHP OOP</title>
    <link rel="stylesheet" href="/lab11web/assets/css/style.css">
</head>
<body>
<header class="topbar">
    <div class="topbar-title">Aplikasi Modular PHP OOP — Praktikum 11</div>
    <div class="topbar-user">
        <?php if ($activeUser): ?>
            <span>Halo, <strong><?= htmlspecialchars($activeUser["nama"], ENT_QUOTES, "UTF-8") ?></strong></span>
            <span class="badge badge-role"><?= htmlspecialchars($activeUser["role"], ENT_QUOTES, "UTF-8") ?></span>
        <?php else: ?>
            <span>Status: <em>Belum Login</em></span>
        <?php endif; ?>
    </div>
</header>
<div class="layout">
    <?php include __DIR__ . "/sidebar.php"; ?>
    <main class="content">
