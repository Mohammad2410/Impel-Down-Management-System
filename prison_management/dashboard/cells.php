<?php
$page_title = 'Cells - Prison Management';
require_once '../includes/header.php';
redirectIfNotLoggedIn();

$is_warden = isWarden();

// Handle add cell
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $is_warden) {
    $location = $_POST['location'];
    $capacity = $_POST['capacity'];
    $condition = $_POST['condition'];
    $security = $_POST['security'];
    
    // Set security flags
    $skr_flg = ($security == 'high') ? 1 : 0;
    $sol_flg = ($security == 'medium') ? 1 : 0;
    $patmos_flg = ($security == 'low') ? 1 : 0;
    
    $stmt = $conn->prepare("INSERT INTO Cell (Loc, Cap, Cell_Con, Skr_Flg, Sol_Flg, Patmos_Flg, InspectionR) 
                           VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$location, $capacity, $condition, $skr_flg, $sol_flg, $patmos_flg, "Cell created on " . date('Y-m-d')]);
    
    $_SESSION['success'] = 'Cell added successfully!';
    header('Location: cells.php');
    exit;
}
?>

<h2>Cell Management</h2>

<?php if ($is_warden): ?>
<div class="card">
    <h3>Add New Cell</h3>
    <form method="POST" class="form-grid">
        <div class="form-group">
            <label>Location:</label>
            <input type="text" name="location" required>
        </div>
        <div class="form-group">
            <label>Capacity:</label>
            <input type="number" name="capacity" required>
        </div>
        <div class="form-group">
            <label>Condition:</label>
            <select name="condition" required>
                <option value="good">Good</option>
                <option value="fair">Fair</option>
                <option value="poor">Poor</option>
            </select>
        </div>
        <div class="form-group">
            <label>Security Level:</label>
            <select name="security" required>
                <option value="low">Low</option>
                <option value="medium">Medium</option>
                <option value="high">High</option>
            </select>
        </div>
        <button type="submit" class="btn">Add Cell</button>
    </form>
</div>
<?php endif; ?>

<div class="card">
    <h3>Cells List</h3>
    
    <?php
    $query = "SELECT c.*, COUNT(p.Prisoner_ID) as prisoner_count FROM Cell c 
             LEFT JOIN Prisoner p ON c.Cell_ID = p.Cell_ID 
             GROUP BY c.Cell_ID";
    $stmt = $conn->query($query);
    
    echo '<table class="table">
            <tr>
                <th>Cell ID</th>
                <th>Location</th>
                <th>Capacity</th>
                <th>Current Occupants</th>
                <th>Condition</th>
                <th>Security Level</th>
                <th>Status</th>
            </tr>';
    
    while ($cell = $stmt->fetch()) {
        $status = $cell['prisoner_count'] >= $cell['Cap'] ? 'Full' : 'Available';
        $security_level = $cell['Skr_Flg'] ? 'High' : ($cell['Sol_Flg'] ? 'Medium' : 'Low');
        
        echo "<tr>
                <td>{$cell['Cell_ID']}</td>
                <td>{$cell['Loc']}</td>
                <td>{$cell['Cap']}</td>
                <td>{$cell['prisoner_count']}</td>
                <td>{$cell['Cell_Con']}</td>
                <td>{$security_level}</td>
                <td>{$status}</td>
              </tr>";
    }
    echo '</table>';
    ?>
</div>

<?php require_once '../includes/footer.php'; ?>