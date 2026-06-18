<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' | ' : '' ?>Student IMS - Tanzania</title>
    <link rel="stylesheet" href="<?= $basePath ?? '' ?>css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<?php if (isLoggedIn()): ?>
<nav class="navbar">
    <div class="nav-brand">
        <i class="fas fa-graduation-cap"></i>
        <span>Student IMS</span>
        <small>Tanzania</small>
    </div>
    <ul class="nav-links">
        <li><a href="<?= $basePath ?? '' ?>dashboard.php"><i class="fas fa-th-large"></i> Dashboard</a></li>
        <li><a href="<?= $basePath ?? '' ?>students.php"><i class="fas fa-users"></i> Students</a></li>
        <li><a href="<?= $basePath ?? '' ?>register_student.php"><i class="fas fa-user-plus"></i> Register</a></li>
        <li><a href="<?= $basePath ?? '' ?>search.php"><i class="fas fa-search"></i> Search</a></li>
        <?php if (isAdmin()): ?>
        <li><a href="<?= $basePath ?? '' ?>users.php"><i class="fas fa-user-shield"></i> Users</a></li>
        <?php endif; ?>
    </ul>
    <div class="nav-user">
        <i class="fas fa-user-circle"></i>
        <span><?= htmlspecialchars($_SESSION['full_name'] ?? 'User') ?></span>
        <a href="<?= $basePath ?? '' ?>logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i></a>
    </div>
</nav>
<?php endif; ?>

<main class="main-content">
<?php
$flash = getFlash();
if ($flash): ?>
<div class="alert alert-<?= $flash['type'] ?>">
    <i class="fas fa-<?= $flash['type'] === 'success' ? 'check-circle' : 'exclamation-triangle' ?>"></i>
    <?= htmlspecialchars($flash['msg']) ?>
    <button class="alert-close" onclick="this.parentElement.remove()">&times;</button>
</div>
<?php endif; ?>
