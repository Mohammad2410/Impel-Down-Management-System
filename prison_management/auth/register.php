<?php
$page_title = 'Register Officer - Prison Management';
require_once '../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $dob = $_POST['dob'];
    $contact_info = $_POST['contact_info'];
    $officer_type = $_POST['officer_type'];
    $shift = $_POST['shift'];
    
    $w_flg = ($officer_type == 'warden') ? 1 : 0;
    $i_flg = ($officer_type == 'investigating') ? 1 : 0;
    
    try {
        $stmt = $conn->prepare("INSERT INTO Officer (Full_name, Email, Pass, DOB, Contact_info, Shift, W_Flg, I_Flg) 
                               VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$full_name, $email, $password, $dob, $contact_info, $shift, $w_flg, $i_flg]);
        
        $_SESSION['success'] = 'Registration successful! You can now login.';
        header('Location: login.php');
        exit;
    } catch (PDOException $e) {
        $_SESSION['error'] = 'Registration failed. Email might already exist.';
    }
}
?>

<div class="login-container">
    <h2>Officer Registration</h2>
    
    <form method="POST">
        <div class="form-group">
            <label>Full Name:</label>
            <input type="text" name="full_name" required>
        </div>
        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>Password:</label>
            <input type="password" name="password" required>
        </div>
        <div class="form-group">
            <label>Date of Birth:</label>
            <input type="date" name="dob" required>
        </div>
        <div class="form-group">
            <label>Contact Info:</label>
            <input type="text" name="contact_info" required>
        </div>
        <div class="form-group">
            <label>Officer Type:</label>
            <select name="officer_type" required>
                <option value="">Select Type</option>
                <option value="warden">Warden</option>
                <option value="investigating">Investigating Officer</option>
            </select>
        </div>
        <div class="form-group">
            <label>Shift:</label>
            <select name="shift" required>
                <option value="morning">Morning</option>
                <option value="evening">Evening</option>
                <option value="night">Night</option>
            </select>
        </div>
        <button type="submit" class="btn">Register</button>
        <a href="login.php" class="btn btn-warning">Back to Login</a>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>