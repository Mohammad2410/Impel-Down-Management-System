<?php
$page_title = 'Visitor Request - Prison Management';
require_once '../includes/header.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $prisoner_id = $_POST['prisoner_id'];
    $documentation = $_POST['documentation'];

    // Check if prisoner exists
    $stmt = $conn->prepare("SELECT * FROM Prisoner WHERE Prisoner_ID = ?");
    $stmt->execute([$prisoner_id]);
    $prisoner = $stmt->fetch();

    if ($prisoner) {
        try {
            // Start transaction
            $conn->beginTransaction();

            // 1. Insert into Visitor
            $stmt = $conn->prepare("INSERT INTO Visitor (Prisoner_ID) VALUES (?)");
            $stmt->execute([$prisoner_id]);
            $visitor_id = $conn->lastInsertId();

            if (!$visitor_id) {
                throw new Exception("Visitor_ID was not generated. Check Visitor table AUTO_INCREMENT.");
            }

            // 2. Insert into Prison_Visitors
            $stmt = $conn->prepare("INSERT INTO Prison_Visitors 
                (Prisoner_ID, Visitor_ID, Documentation, Threat_lvl, Status) 
                VALUES (?, ?, ?, 'pending', 'pending')");
            $stmt->execute([$prisoner_id, $visitor_id, $documentation]);

            // Commit transaction
            $conn->commit();

            $_SESSION['success'] = "Visit request submitted successfully! 
                Your visitor ID is: <strong>$visitor_id</strong>. 
                Please wait for approval from the warden.";

        } catch (Exception $e) {
            $conn->rollBack();
            $_SESSION['error'] = "Failed to submit request: " . $e->getMessage();
        }
    } else {
        $_SESSION['error'] = 'Prisoner ID not found. Please check and try again.';
    }
}
?>

<div class="visitor-form">
    <div class="card">
        <h2>Request Prison Visit</h2>
        <p>Please fill out the form below to request permission to visit a prisoner.</p>

        <?php
        // Display messages
        if (isset($_SESSION['success'])) {
            echo '<div class="alert alert-success">'.$_SESSION['success'].'</div>';
            unset($_SESSION['success']);
        }
        if (isset($_SESSION['error'])) {
            echo '<div class="alert alert-danger">'.$_SESSION['error'].'</div>';
            unset($_SESSION['error']);
        }
        ?>

        <form method="POST">
            <div class="form-group">
                <label>Prisoner ID:</label>
                <input type="number" name="prisoner_id" required placeholder="Enter the prisoner's ID number" class="form-control">
            </div>

            <div class="form-group">
                <label>Verification Documents & Information:</label>
                <textarea name="documentation" rows="6" required class="form-control" placeholder="Please provide:
- Your full name and ID number
- Relationship to the prisoner
- Contact information
- Reason for visit
- Any supporting documentation details"></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Submit Visit Request</button>
            <a href="../auth/login.php" class="btn btn-warning">Back to Login</a>
        </form>
    </div>

    <div class="card mt-3">
        <h3>Important Information</h3>
        <ul>
            <li>All visitor requests must be approved by the prison warden</li>
            <li>Please provide accurate information as it will be verified</li>
            <li>You will receive a visitor ID upon submission - keep this for your records</li>
            <li>Approval process may take 24-48 hours</li>
            <li>Valid identification will be required during your visit</li>
        </ul>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
