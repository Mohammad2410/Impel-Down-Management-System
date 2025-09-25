<?php
$page_title = 'Dashboard - Prison Management';
require_once '../includes/header.php';
redirectIfNotLoggedIn();

$officer_id = $_SESSION['officer_id'];
$is_warden = isWarden();

// Get statistics
$prisoner_count = getPrisonerStats($conn, $is_warden ? null : $officer_id);
$cell_count = getCellStats($conn);
$visitor_count = getVisitorStats($conn, $is_warden ? null : $officer_id);
?>

<h2>Dashboard Overview</h2>

<div class="dashboard">
    <div class="card stat-card">
        <h3>Prisoners</h3>
        <h2><?= $prisoner_count ?></h2>
        <p><?= $is_warden ? 'Total prisoners' : 'Your assigned prisoners' ?></p>
    </div>
    <div class="card stat-card">
        <h3>Cells</h3>
        <h2><?= $cell_count ?></h2>
        <p>Total cells available</p>
    </div>
    <div class="card stat-card">
        <h3>Visitor Requests</h3>
        <h2><?= $visitor_count ?></h2>
        <p>Pending requests</p>
    </div>
</div>

<div class="card">
    <h3>Recent Prisoners</h3>
    <?php
    if ($is_warden) {
        $stmt = $conn->query("SELECT p.*, o.Full_name as officer_name FROM Prisoner p 
                             LEFT JOIN Officer o ON p.Officer_ID = o.Officer_ID 
                             ORDER BY p.Prisoner_ID DESC LIMIT 5");
    } else {
        $stmt = $conn->prepare("SELECT p.*, o.Full_name as officer_name FROM Prisoner p 
                               LEFT JOIN Officer o ON p.Officer_ID = o.Officer_ID 
                               WHERE p.Officer_ID = ? ORDER BY p.Prisoner_ID DESC LIMIT 5");
        $stmt->execute([$officer_id]);
    }
    
    echo '<table class="table">
            <tr><th>ID</th><th>Crime</th><th>Sentence Period</th><th>Cell Type</th><th>Officer</th></tr>';
    
    while ($prisoner = $stmt->fetch()) {
        echo "<tr>
                <td>{$prisoner['Prisoner_ID']}</td>
                <td>{$prisoner['Crime']}</td>
                <td>{$prisoner['Sentenced_frm']} to {$prisoner['Sentenced_till']}</td>
                <td>{$prisoner['Cell_type']}</td>
                <td>{$prisoner['officer_name']}</td>
              </tr>";
    }
    echo '</table>';
    ?>
</div>

<?php require_once '../includes/footer.php'; ?>