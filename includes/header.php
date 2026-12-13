<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <title>ClientTaskHub – Support Ticket Manager</title>
    <link rel="stylesheet" href="https://jsdelivr.net">
</head>
<body class="theme-light">
<div class="page">
    <header class="navbar navbar-expand-md navbar-light d-print-none">
        <div class="container-xl">
            <h1 class="navbar-brand navbar-brand-autodark pe-0 pe-md-3">
                <a href="index.php">ClientTaskHub</a>
            </h1>
            <div class="navbar-nav flex-row order-md-last align-items-center gap-2">
                <a href="create.php" class="btn btn-primary">+ New Ticket</a>
                <?php if (isset($_SESSION['user_name'])): ?>
                    <span class="text-muted small ms-2">Hi, <?= htmlspecialchars($_SESSION['user_name']) ?></span>
                    <a href="logout.php" class="btn btn-outline-secondary btn-sm">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-outline-secondary btn-sm">Login</a>
                    <a href="register.php" class="btn btn-outline-primary btn-sm">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </header>
    <div class="page-wrapper">
        <div class="page-body">
            <div class="container-xl">
