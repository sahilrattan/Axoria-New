<?php
$pageTitle = "My Profile";
include 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$msg = '';
$error = '';

// Fetch current user data
$res = mysqli_query($conn, "SELECT * FROM users WHERE uid = '$user_id'");
$user = mysqli_fetch_assoc($res);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $new_password = $_POST['new_password'];

    // Check email uniqueness
    $check_email = mysqli_query($conn, "SELECT uid FROM users WHERE email = '$email' AND uid != '$user_id'");
    if (mysqli_num_rows($check_email) > 0) {
        $error = "Email already in use by another account.";
    } else {
        $update_sql = "UPDATE users SET username = '$username', email = '$email' WHERE uid = '$user_id'";
        if (!empty($new_password)) {
            $update_sql = "UPDATE users SET username = '$username', email = '$email', password = '$new_password' WHERE uid = '$user_id'";
        }
        
        if (mysqli_query($conn, $update_sql)) {
            $_SESSION['user_name'] = $username; // Update session name
            $msg = "Profile updated successfully!";
            // Refresh local data
            $user['username'] = $username;
            $user['email'] = $email;
        } else {
            $error = "Database Error: " . mysqli_error($conn);
        }
    }
}
?>

<div class="profile-container" style="max-width: 800px; margin: 50px auto; padding: 20px;">
    <div class="page-header" style="text-align: center; margin-bottom: 30px;">
        <h1>My Profile</h1>
        <p>Manage your account settings and personal information.</p>
    </div>

    <?php if($msg): ?>
        <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center;"><?php echo $msg; ?></div>
    <?php endif; ?>
    <?php if($error): ?>
        <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center;"><?php echo $error; ?></div>
    <?php endif; ?>

    <div class="profile-box" style="background: white; padding: 40px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
        <form action="" method="POST">
            <div class="form-group" style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: bold;">Full Name</label>
                <input type="text" name="username" class="form-control" value="<?php echo htmlspecialchars($user['username']); ?>" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px;" required>
            </div>

            <div class="form-group" style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: bold;">Email Address</label>
                <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px;" required>
            </div>

            <div class="form-group" style="margin-bottom: 30px;">
                <label style="display: block; margin-bottom: 8px; font-weight: bold;">New Password (leave blank to keep current)</label>
                <input type="password" name="new_password" class="form-control" placeholder="••••••••" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px;">
            </div>

            <button type="submit" class="btn-primary" style="width: 100%; padding: 15px; background: #000; color: #fff; border: none; border-radius: 8px; font-size: 16px; cursor: pointer; transition: 0.3s; font-weight: bold;">
                Save Changes
            </button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
