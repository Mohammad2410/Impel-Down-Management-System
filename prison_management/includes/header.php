<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Prison Management System'; ?></title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <div class="header">
        <h1>Impel Down Prison Management System</h1>
        <p>CSE370 Group 14</p>
        <?php if (isLoggedIn()): ?>
            <p>Welcome, <?= htmlspecialchars($_SESSION['officer_name']) ?> 
               (<?= isWarden() ? 'Warden' : 'Investigating Officer' ?>)</p>
        <?php endif; ?>
    </div>

    <?php if (isLoggedIn()): ?>
    <div class="nav">
        <a href="../dashboard/index.php">Dashboard</a>
        <a href="../dashboard/prisoners.php">Prisoners</a>
        <a href="../dashboard/cells.php">Cells</a>
        <?php if (isWarden()): ?>
            <a href="../dashboard/visitors.php">Visitor Requests</a>
            <a href="../dashboard/officers.php">Officers</a>
        <?php endif; ?>
        <a href="../auth/logout.php" style="float: right;">Logout</a>
    </div>
    <?php endif; ?>

    <div class="container">
        <?php
        if (isset($_SESSION['success'])) {
            showAlert('success', $_SESSION['success']);
            unset($_SESSION['success']);
        }
        if (isset($_SESSION['error'])) {
            showAlert('error', $_SESSION['error']);
            unset($_SESSION['error']);
        }
        ?>