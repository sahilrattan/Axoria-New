<?php
$pageTitle = "Edit User";
include 'includes/header.php';
include 'includes/sidebar.php';

$error = '';
$user_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($user_id == 0) {
    echo "<script>window.location.href = 'users.php';</script>";
    exit();
}

// Fetch current user data
$res = mysqli_query($conn, "SELECT * FROM users WHERE uid = '$user_id'");
if (mysqli_num_rows($res) == 0) {
    echo "<script>window.location.href = 'users.php';</script>";
    exit();
}
$user = mysqli_fetch_assoc($res);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    
    // Check if email already exists (excluding current user)
    $check_email = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email' AND uid != '$user_id'");
    if (mysqli_num_rows($check_email) > 0) {
        $error = "Email already registered by another user!";
    } else {
        $sql = "UPDATE users SET username = '$username', email = '$email' WHERE uid = '$user_id'";
        if (mysqli_query($conn, $sql)) {
            echo "<script>window.location.href = 'users.php?msg=updated';</script>";
            exit();
        } else {
            $error = "Database Error: " . mysqli_error($conn);
        }
    }
}
?>

<div class="page-header">
    <h1 class="page-title">Edit User Details</h1>
    <a href="users.php" class="btn-secondary"><i class="fas fa-arrow-left"></i> Back to Users</a>
</div>

<?php if($error): ?>
    <div style="padding:15px; background-color:#f8d7da; color:#721c24; border-radius:6px; margin-bottom:20px;"><?php echo $error; ?></div>
<?php endif; ?>

<div class="form-container">
    <form action="" method="POST">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" class="form-control" value="<?php echo htmlspecialchars($user['username']); ?>" required>
        </div>

        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" required>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-submit"><i class="fas fa-save"></i> Update User</button>
            <a href="users.php" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
