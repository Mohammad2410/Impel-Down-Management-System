<?php
$page_title = 'Prisoners - Prison Management';
require_once '../includes/header.php';
redirectIfNotLoggedIn();

$officer_id = $_SESSION['officer_id'];
$is_warden = isWarden();

// Handle actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];
    
    if ($action == 'add_prisoner' && $is_warden) {
        $sentenced_frm = $_POST['sentenced_frm'];
        $sentenced_till = $_POST['sentenced_till'];
        $crime = $_POST['crime'];
        $cell_type = $_POST['cell_type'];
        $assigned_officer = $_POST['officer_id'];
        $cell_id = $_POST['cell_id'];
        
        $stmt = $conn->prepare("INSERT INTO Prisoner (Sentenced_frm, Sentenced_till, Crime, Cell_type, Officer_ID, Cell_ID, Prison_Assigned, Con_time) 
                               VALUES (?, ?, ?, ?, ?, ?, 'Impel Down', 'standard')");
        $stmt->execute([$sentenced_frm, $sentenced_till, $crime, $cell_type, $assigned_officer, $cell_id]);
        
        // Create case file
        $prisoner_id = $conn->lastInsertId();
        $stmt = $conn->prepare("INSERT INTO Case_Files (Prisoner_ID, Description, Active) VALUES (?, ?, 1)");
        $stmt->execute([$prisoner_id, "Case for prisoner ID: $prisoner_id, Crime: $crime"]);
        
        $_SESSION['success'] = 'Prisoner added successfully!';
        header('Location: prisoners.php');
        exit;
    }
}

// Handle delete
if (isset($_GET['delete']) && $is_warden) {
    $prisoner_id = $_GET['delete'];
    
    // Delete related records first
    $conn->prepare("DELETE FROM Prison_Visitors WHERE Prisoner_ID = ?")->execute([$prisoner_id]);
    $conn->prepare("DELETE FROM Visitor WHERE Prisoner_ID = ?")->execute([$prisoner_id]);
    $conn->prepare("DELETE FROM Prisoner_Additionals WHERE Prisoner_ID = ?")->execute([$prisoner_id]);
    $conn->prepare("DELETE FROM Case_Files WHERE Prisoner_ID = ?")->execute([$prisoner_id]);
    $conn->prepare("DELETE FROM Prisoner WHERE Prisoner_ID = ?")->execute([$prisoner_id]);
    
    $_SESSION['success'] = 'Prisoner deleted successfully!';
    header('Location: prisoners.php');
    exit;
}
?>

<h2>Prisoners Management</h2>

<?php if ($is_warden): ?>
<div class="card">
    <h3>Add New Prisoner</h3>
    <form method="POST" class="form-grid">
        <input type="hidden" name="action" value="add_prisoner">
        <div class="form-group">
            <label>Sentence From:</label>
            <input type="date" name="sentenced_frm" required>
        </div>
        <div class="form-group">
            <label>Sentence Till:</label>
            <input type="date" name="sentenced_till" required>
        </div>
        <div class="form-group">
            <label>Crime:</label>
            <input type="text" name="crime" required>
        </div>
        <div class="form-group">
            <label>Threat Level:</label>
            <select name="cell_type" required>
                <option value="low">Low Security</option>
                <option value="medium">Medium Security</option>
                <option value="high">High Security</option>
            </select>
        </div>
        <div class="form-group">
            <label>Assign to Officer:</label>
            <select name="officer_id" required>
                <?php
                $stmt = $conn->query("SELECT Officer_ID, Full_name FROM Officer WHERE I_Flg = 1");
                while ($officer = $stmt->fetch()) {
                    echo "<option value='{$officer['Officer_ID']}'>{$officer['Full_name']}</option>";
                }
                ?>
            </select>
        </div>
        <div class="form-group">
            <label>Assign to Cell:</label>
            <select name="cell_id" required>
                <?php
                $stmt = $conn->query("SELECT Cell_ID, Loc FROM Cell");
                while ($cell = $stmt->fetch()) {
                    echo "<option value='{$cell['Cell_ID']}'>Cell {$cell['Cell_ID']} - {$cell['Loc']}</option>";
                }
                ?>
            </select>
        </div>
        <button type="submit" class="btn">Add Prisoner</button>
    </form>
</div>
<?php endif; ?>

<div class="card">
    <h3>Prisoners List</h3>
    
    <?php
    if ($is_warden) {
        $prisoners = getAllPrisoners($conn);
    } else {
        $prisoners = getOfficerPrisoners($conn, $officer_id);
    }
    
    echo '<table class="table">
            <tr>
                <th>ID</th>
                <th>Crime</th>
                <th>Sentence</th>
                <th>Cell Location</th>
                <th>Threat Level</th>';
    if ($is_warden) echo '<th>Officer</th>';
    echo '<th>Actions</th></tr>';
    
    foreach ($prisoners as $prisoner) {
        echo "<tr>
                <td>{$prisoner['Prisoner_ID']}</td>
                <td>{$prisoner['Crime']}</td>
                <td>{$prisoner['Sentenced_frm']} to {$prisoner['Sentenced_till']}</td>
                <td>{$prisoner['cell_location']}</td>
                <td>{$prisoner['Cell_type']}</td>";
        if ($is_warden) echo "<td>{$prisoner['officer_name']}</td>";
        echo "<td>
                <a href='prisoner_detail.php?id={$prisoner['Prisoner_ID']}' class='btn'>View Details</a>";
        if ($is_warden) {
            echo " <a href='prisoners.php?delete={$prisoner['Prisoner_ID']}' class='btn btn-danger' onclick='return confirm(\"Delete prisoner?\")'>Delete</a>";
        }
        echo "</td></tr>";
    }
    echo '</table>';
    ?>
</div>

<?php require_once '../includes/footer.php'; ?>