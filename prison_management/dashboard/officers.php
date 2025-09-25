<?php
$page_title = 'Officers - Prison Management';
require_once '../includes/header.php';
redirectIfNotLoggedIn();
redirectIfNotWarden();
?>

<h2>Officers Management</h2>

<div class="card">
    <h3>All Officers</h3>
    
    <?php
    $query = "SELECT o.Officer_ID, o.Full_name, o.Email, o.DOB, o.Contact_info, o.Shift, 
                     CASE WHEN o.W_Flg = 1 THEN 'Warden' 
                          WHEN o.I_Flg = 1 THEN 'Investigating Officer' 
                          ELSE 'Officer' END as officer_type,
                     COUNT(p.Prisoner_ID) as prisoner_count
              FROM Officer o
              LEFT JOIN Prisoner p ON o.Officer_ID = p.Officer_ID
              GROUP BY o.Officer_ID";
    $stmt = $conn->query($query);
    
    echo '<table class="table">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Type</th>
                <th>Shift</th>
                <th>Assigned Prisoners</th>
                <th>Contact</th>
                <th>Date of Birth</th>
            </tr>';
    
    while ($officer = $stmt->fetch()) {
        echo "<tr>
                <td>{$officer['Officer_ID']}</td>
                <td>{$officer['Full_name']}</td>
                <td>{$officer['Email']}</td>
                <td>{$officer['officer_type']}</td>
                <td>" . ucfirst($officer['Shift']) . "</td>
                <td>{$officer['prisoner_count']}</td>
                <td>{$officer['Contact_info']}</td>
                <td>{$officer['DOB']}</td>
              </tr>";
    }
    echo '</table>';
    ?>
</div>

<div class="card">
    <h3>Officer Statistics</h3>
    
    <?php
    $warden_count = $conn->query("SELECT COUNT(*) as count FROM Officer WHERE W_Flg = 1")->fetch()['count'];
    $investigating_count = $conn->query("SELECT COUNT(*) as count FROM Officer WHERE I_Flg = 1")->fetch()['count'];
    $total_officers = $conn->query("SELECT COUNT(*) as count FROM Officer")->fetch()['count'];
    ?>
    
    <div class="dashboard">
        <div class="card stat-card">
            <h3>Wardens</h3>
            <h2><?= $warden_count ?></h2>
        </div>
        <div class="card stat-card">
            <h3>Investigating Officers</h3>
            <h2><?= $investigating_count ?></h2>
        </div>
        <div class="card stat-card">
            <h3>Total Officers</h3>
            <h2><?= $total_officers ?></h2>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>