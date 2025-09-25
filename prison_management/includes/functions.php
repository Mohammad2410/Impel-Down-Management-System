<?php
require_once '../config/database.php';

function isLoggedIn() {
    return isset($_SESSION['officer_id']);
}

function isWarden() {
    return isset($_SESSION['is_warden']) && $_SESSION['is_warden'] == 1;
}

function redirectIfNotLoggedIn() {
    if (!isLoggedIn()) {
        header('Location: ../auth/login.php');
        exit;
    }
}

function redirectIfNotWarden() {
    if (!isWarden()) {
        header('Location: ../dashboard/index.php');
        exit;
    }
}

function showAlert($type, $message) {
    echo "<div class='alert alert-$type'>$message</div>";
}

function getOfficerPrisoners($conn, $officer_id) {
    $stmt = $conn->prepare("SELECT p.*, c.Loc as cell_location FROM Prisoner p 
                           LEFT JOIN Cell c ON p.Cell_ID = c.Cell_ID 
                           WHERE p.Officer_ID = ?");
    $stmt->execute([$officer_id]);
    return $stmt->fetchAll();
}

function getAllPrisoners($conn) {
    $stmt = $conn->query("SELECT p.*, o.Full_name as officer_name, c.Loc as cell_location 
                         FROM Prisoner p 
                         LEFT JOIN Officer o ON p.Officer_ID = o.Officer_ID 
                         LEFT JOIN Cell c ON p.Cell_ID = c.Cell_ID");
    return $stmt->fetchAll();
}

function getPrisonerStats($conn, $officer_id = null) {
    if ($officer_id) {
        $stmt = $conn->prepare("SELECT COUNT(*) as count FROM Prisoner WHERE Officer_ID = ?");
        $stmt->execute([$officer_id]);
    } else {
        $stmt = $conn->query("SELECT COUNT(*) as count FROM Prisoner");
    }
    return $stmt->fetch()['count'];
}

function getCellStats($conn) {
    $stmt = $conn->query("SELECT COUNT(*) as count FROM Cell");
    return $stmt->fetch()['count'];
}

function getVisitorStats($conn, $officer_id = null) {
    if ($officer_id) {
        $stmt = $conn->prepare("SELECT COUNT(*) as count FROM Prison_Visitors 
                               WHERE Prisoner_ID IN (SELECT Prisoner_ID FROM Prisoner WHERE Officer_ID = ?)");
        $stmt->execute([$officer_id]);
    } else {
        $stmt = $conn->query("SELECT COUNT(*) as count FROM Prison_Visitors");
    }
    return $stmt->fetch()['count'];
}
?>