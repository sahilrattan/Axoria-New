<?php
$pageTitle = "Add User";
include 'includes/header.php';
include 'includes/sidebar.php';

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    
    // Check if email already exists
    $check_email = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email'");
    if (mysqli_num_rows($check_email) > 0) {
        $error = "Email already registered!";
    } else {
        $sql = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')";
        if (mysqli_query($conn, $sql)) {
            echo "<script>window.location.href = 'users.php?msg=added';</script>";
            exit();
        } else {
            $error = "Database Error: " . mysqli_error($conn);
        }
    }
}
?>

<div class="page-header">
    <h1 class="page-title">Add New User</h1>
    <a href="users.php" class="btn-secondary"><i class="fas fa-arrow-left"></i> Back to Users</a>
</div>

<?php if($error): ?>
    <div style="padding:15px; background-color:#f8d7da; color:#721c24; border-radius:6px; margin-bottom:20px;"><?php echo $error; ?></div>
<?php endif; ?>

<div class="form-container">
    <form action="" method="POST">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" class="form-control" placeholder="Enter username" required>
        </div>

        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" class="form-control" placeholder="Enter user email" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" class="form-control" placeholder="Enter user password" required>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-submit"><i class="fas fa-user-plus"></i> Save User</button>
            <a href="users.php" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
