<?php
$page_title = 'Visitor Requests - Prison Management';
require_once '../includes/header.php';
redirectIfNotLoggedIn();
redirectIfNotWarden();

// Handle visitor actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];
    $prisoner_id = $_POST['prisoner_id'];
    $visitor_id = $_POST['visitor_id'];
    
    if ($action == 'approve_visitor') {
        $stmt = $conn->prepare("UPDATE Prison_Visitors SET Status = 'approved' WHERE Prisoner_ID = ? AND Visitor_ID = ?");
        $stmt->execute([$prisoner_id, $visitor_id]);
        $_SESSION['success'] = 'Visitor request approved!';
    } elseif ($action == 'reject_visitor') {
        $stmt = $conn->prepare("DELETE FROM Prison_Visitors WHERE Prisoner_ID = ? AND Visitor_ID = ?");
        $stmt->execute([$prisoner_id, $visitor_id]);
        $stmt = $conn->prepare("DELETE FROM Visitor WHERE Prisoner_ID = ? AND Visitor_ID = ?");
        $stmt->execute([$prisoner_id, $visitor_id]);
        $_SESSION['success'] = 'Visitor request rejected and removed!';
    }
    
    header('Location: visitors.php');
    exit;
}
?>

<h2>Visitor Requests Management</h2>

<div class="card">
    <h3>Pending Visitor Requests</h3>
    
    <?php
    $query = "SELECT pv.*, p.Crime, p.Cell_type FROM Prison_Visitors pv 
             LEFT JOIN Prisoner p ON pv.Prisoner_ID = p.Prisoner_ID 
             WHERE pv.Status = 'pending'";
    $stmt = $conn->query($query);
    
    echo '<table class="table">
            <tr>
                <th>Prisoner ID</th>
                <th>Visitor ID</th>
                <th>Crime</th>
                <th>Threat Level</th>
                <th>Documentation</th>
                <th>Actions</th>
            </tr>';
    
    while ($visitor = $stmt->fetch()) {
        echo "<tr>
                <td>{$visitor['Prisoner_ID']}</td>
                <td>{$visitor['Visitor_ID']}</td>
                <td>{$visitor['Crime']}</td>
                <td>{$visitor['Cell_type']}</td>
                <td>" . substr($visitor['Documentation'], 0, 50) . "...</td>
                <td>
                    <form method='POST' style='display: inline;'>
                        <input type='hidden' name='action' value='approve_visitor'>
                        <input type='hidden' name='prisoner_id' value='{$visitor['Prisoner_ID']}'>
                        <input type='hidden' name='visitor_id' value='{$visitor['Visitor_ID']}'>
                        <button type='submit' class='btn btn-success'>Approve</button>
                    </form>
                    <form method='POST' style='display: inline;'>
                        <input type='hidden' name='action' value='reject_visitor'>
                        <input type='hidden' name='prisoner_id' value='{$visitor['Prisoner_ID']}'>
                        <input type='hidden' name='visitor_id' value='{$visitor['Visitor_ID']}'>
                        <button type='submit' class='btn btn-danger'>Reject</button>
                    </form>
                </td>
              </tr>";
    }
    echo '</table>';
    ?>
</div>

<div class="card">
    <h3>Approved Visitors</h3>
    
    <?php
    $query = "SELECT pv.*, p.Crime FROM Prison_Visitors pv 
             LEFT JOIN Prisoner p ON pv.Prisoner_ID = p.Prisoner_ID 
             WHERE pv.Status = 'approved'";
    $stmt = $conn->query($query);
    
    echo '<table class="table">
            <tr>
                <th>Prisoner ID</th>
                <th>Visitor ID</th>
                <th>Crime</th>
                <th>Documentation</th>
                <th>Status</th>
            </tr>';
    
    while ($visitor = $stmt->fetch()) {
        echo "<tr>
                <td>{$visitor['Prisoner_ID']}</td>
                <td>{$visitor['Visitor_ID']}</td>
                <td>{$visitor['Crime']}</td>
                <td>" . substr($visitor['Documentation'], 0, 50) . "...</td>
                <td><span style='color: green; font-weight: bold;'>Approved</span></td>
              </tr>";
    }
    echo '</table>';
    ?>
</div>

<?php require_once '../includes/footer.php'; ?>