<?php
$page_title = 'Prisoner Details - Prison Management';
require_once '../includes/header.php';
redirectIfNotLoggedIn();

$prisoner_id = $_GET['id'] ?? 0;
$officer_id = $_SESSION['officer_id'];
$is_warden = isWarden();

// Get prisoner details
if ($is_warden) {
    $stmt = $conn->prepare("SELECT p.*, o.Full_name as officer_name, c.Loc as cell_location, c.Cell_Con as cell_condition 
                           FROM Prisoner p 
                           LEFT JOIN Officer o ON p.Officer_ID = o.Officer_ID 
                           LEFT JOIN Cell c ON p.Cell_ID = c.Cell_ID 
                           WHERE p.Prisoner_ID = ?");
    $stmt->execute([$prisoner_id]);
} else {
    $stmt = $conn->prepare("SELECT p.*, o.Full_name as officer_name, c.Loc as cell_location, c.Cell_Con as cell_condition 
                           FROM Prisoner p 
                           LEFT JOIN Officer o ON p.Officer_ID = o.Officer_ID 
                           LEFT JOIN Cell c ON p.Cell_ID = c.Cell_ID 
                           WHERE p.Prisoner_ID = ? AND p.Officer_ID = ?");
    $stmt->execute([$prisoner_id, $officer_id]);
}

$prisoner = $stmt->fetch();

if (!$prisoner) {
    $_SESSION['error'] = 'Prisoner not found or you do not have access to this prisoner.';
    header('Location: prisoners.php');
    exit;
}

// Get case files
$stmt = $conn->prepare("SELECT * FROM Case_Files WHERE Prisoner_ID = ?");
$stmt->execute([$prisoner_id]);
$case_files = $stmt->fetchAll();

// Get additional info
$stmt = $conn->prepare("SELECT * FROM Prisoner_Additionals WHERE Prisoner_ID = ?");
$stmt->execute([$prisoner_id]);
$additional_info = $stmt->fetch();

// Handle add additional info
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['action'] == 'add_info') {
    $info = $_POST['additional_info'];
    
    $stmt = $conn->prepare("INSERT INTO Prisoner_Additionals (Prisoner_ID, Additional_infos) 
                           VALUES (?, ?) ON DUPLICATE KEY UPDATE Additional_infos = ?");
    $stmt->execute([$prisoner_id, $info, $info]);
    
    $_SESSION['success'] = 'Additional information updated!';
    header("Location: prisoner_detail.php?id=$prisoner_id");
    exit;
}
?>

<h2>Prisoner Details - ID: <?= $prisoner['Prisoner_ID'] ?></h2>

<div class="card">
    <h3>Basic Information</h3>
    <div class="form-grid" style="align-items: start;">
        <div>
            <strong>Crime:</strong> <?= htmlspecialchars($prisoner['Crime']) ?><br>
            <strong>Sentence From:</strong> <?= $prisoner['Sentenced_frm'] ?><br>
            <strong>Sentence Till:</strong> <?= $prisoner['Sentenced_till'] ?><br>
            <strong>Threat Level:</strong> <?= ucfirst($prisoner['Cell_type']) ?><br>
        </div>
        <div>
            <strong>Assigned Officer:</strong> <?= htmlspecialchars($prisoner['officer_name']) ?><br>
            <strong>Cell Location:</strong> <?= htmlspecialchars($prisoner['cell_location']) ?><br>
            <strong>Cell Condition:</strong> <?= htmlspecialchars($prisoner['cell_condition']) ?><br>
            <strong>Prison:</strong> <?= htmlspecialchars($prisoner['Prison_Assigned']) ?><br>
        </div>
    </div>
</div>

<div class="card">
    <h3>Case Files</h3>
    <?php if (empty($case_files)): ?>
        <p>No case files available.</p>
    <?php else: ?>
        <table class="table">
            <tr>
                <th>Case ID</th>
                <th>Description</th>
                <th>Status</th>
                <th>Created</th>
            </tr>
            <?php foreach ($case_files as $case): ?>
            <tr>
                <td><?= $case['Case_ID'] ?></td>
                <td><?= htmlspecialchars($case['Description']) ?></td>
                <td><?= $case['Active'] ? 'Active' : 'Closed' ?></td>
                <td>Case #<?= $case['Case_ID'] ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</div>

<div class="card">
    <h3>Additional Information</h3>
    <?php if ($additional_info): ?>
        <p><?= htmlspecialchars($additional_info['Additional_infos']) ?></p>
    <?php else: ?>
        <p>No additional information available.</p>
    <?php endif; ?>
    
    <h4>Add/Update Additional Information</h4>
    <form method="POST">
        <input type="hidden" name="action" value="add_info">
        <div class="form-group">
            <label>Additional Information:</label>
            <textarea name="additional_info" rows="4" placeholder="Enter additional prisoner information..."><?= $additional_info ? htmlspecialchars($additional_info['Additional_infos']) : '' ?></textarea>
        </div>
        <button type="submit" class="btn">Update Information</button>
    </form>
</div>

<div style="margin-top: 20px;">
    <a href="prisoners.php" class="btn btn-warning">Back to Prisoners</a>
</div>

<?php require_once '../includes/footer.php'; ?>