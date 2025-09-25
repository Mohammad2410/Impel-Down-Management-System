<?php
$page_title = 'Login - Prison Management';
require_once '../includes/header.php';

if (isLoggedIn()) {
    header('Location: ../dashboard/index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    $stmt = $conn->prepare("SELECT * FROM Officer WHERE Email = ?");
    $stmt->execute([$email]);
    $officer = $stmt->fetch();
    
    if ($officer && password_verify($password, $officer['Pass'])) {
        $_SESSION['officer_id'] = $officer['Officer_ID'];
        $_SESSION['officer_name'] = $officer['Full_name'];
        $_SESSION['is_warden'] = $officer['W_Flg'];
        $_SESSION['is_investigating'] = $officer['I_Flg'];
        header('Location: ../dashboard/index.php');
        exit;
    } else {
        $_SESSION['error'] = 'Invalid email or password';
    }
}
?>

<div class="login-container">
    <h2>Officer Login</h2>
    
    <form method="POST">
        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>Password:</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit" class="btn">Login as Officer</button>
    </form>
    
    <div style="text-align: center; margin-top: 20px;">
        <a href="register.php" class="btn btn-success">Register New Officer</a>
        <a href="../visitor/request.php" class="btn btn-warning">Visitor Access</a>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>