<?php
session_start();
include("db.php");

$error = '';

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password']; // In production, use password_verify() with hashes

    // 1. Check if the user is an Admin
    $admin_query = "SELECT * FROM admin_users WHERE email = '$email' AND password = '$password'";
    $admin_result = mysqli_query($conn, $admin_query);

    if (mysqli_num_rows($admin_result) > 0) {
        $admin_data = mysqli_fetch_assoc($admin_result);
        $_SESSION['admin_id'] = $admin_data['aid'];
        $_SESSION['admin_name'] = $admin_data['username'];
        header("Location: admin panel/index.php");
        exit();
    }

    // 2. If not admin, check if it's a normal user
    // Note: Assuming a 'users' table exists as per setup.sql
    $user_query = "SELECT * FROM users WHERE email = '$email' AND password = '$password'";
    $user_result = mysqli_query($conn, $user_query);

    if (mysqli_num_rows($user_result) > 0) {
        $user_data = mysqli_fetch_assoc($user_result);
        $_SESSION['user_id'] = $user_data['uid'];
        $_SESSION['user_name'] = $user_data['username'];
        header("Location: home.php");
        exit();
    }
    else {
        $error = "Invalid email or password!";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Login | Axoria</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body>

    <div class="split-screen">
        <div class="login-wrapper">
            <div class="login-left-pane">
                <div class="overlay"></div>
                <div class="content fade-slide-up">
                    <h1>Welcome Back!</h1>
                    <p>Access your premium fashion member perks, track orders, securely checkout, and discover new
                        collections.</p>
                </div>
            </div>

            <div class="login-right-pane">
                <div class="login-box fade-slide-up" style="animation-delay: 0.2s;">
                    <h2>Sign In</h2>

                    <?php if ($error): ?>
                    <div
                        style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 15px; text-align: center;">
                        <?php echo $error; ?>
                    </div>
                    <?php
endif; ?>

                    <form action="login.php" method="POST">
                        <div class="input-group">
                            <label>Email Address</label>
                            <input type="email" name="email" placeholder="Enter your email" required>
                        </div>

                        <div class="input-group">
                            <label>Password</label>
                            <input type="password" name="password" placeholder="Enter your password" required>
                        </div>

                        <div class="extra-options" style="margin-bottom: 25px;">
                            <a href="#">Forgot Password?</a>
                        </div>

                        <button type="submit" name="login" class="login-btn">Login</button>
                    </form>

                    <p style="text-align:center; margin-top:25px; color: #666;">
                        Don't have an account? <a href="signup.php"
                            style="color: var(--primary); font-weight: 700;">Create Account</a>
                    </p>
                </div>
            </div>
        </div>
    </div>

</body>

</html>