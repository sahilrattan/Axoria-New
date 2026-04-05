<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include_once 'db.php';

// Count items for badges
$cart_count = 0;
$wishlist_count = 0;

if (isset($_SESSION['user_id'])) {
    $uid = $_SESSION['user_id'];
    $res_cart = mysqli_query($conn, "SELECT SUM(quantity) as total FROM cart WHERE uid='$uid'");
    if ($res_cart && $row = mysqli_fetch_assoc($res_cart)) {
        $cart_count = $row['total'] ? $row['total'] : 0;
    }
    
    $res_wish = mysqli_query($conn, "SELECT COUNT(*) as total FROM wishlist WHERE uid='$uid'");
    if ($res_wish && $row = mysqli_fetch_assoc($res_wish)) {
        $wishlist_count = $row['total'] ? $row['total'] : 0;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . " | Axoria" : "Axoria - Premium Fashion"; ?></title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
    <header>
        <div class="header-left">
            <a href="home.php" style="text-decoration: none; color: inherit;"><h1>Axoria</h1></a>
        </div>
        <div class="header-center">
            <div class="search-bar">
                <i class="fas fa-search"></i>
                <input type="text" id="productSearch" placeholder="Search products..." onkeyup="searchProducts()">
            </div>
        </div>
        <nav>
            <a href="about_us.php">About us</a>
            <a href="home.php">Home</a>
            
            <?php if (isset($_SESSION['user_id'])): ?>
                <div class="user-profile-dropdown" style="display: inline-block; position: relative;">
                    <a href="profile.php" class="profile-link">
                        <i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                    </a>
                    <a href="logout.php" style="margin-left: 10px; color: #ff4d4d;"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </div>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="signup.php">Signup</a>
            <?php endif; ?>

            <a href="wishlist.php" class="wishlist-link">
                <i class="fas fa-heart"></i>
                <span class="wishlist-badge" id="wishlist-count"><?php echo $wishlist_count; ?></span>
            </a>
            <a href="cart.php" class="cart-link">
                <i class="fas fa-shopping-cart"></i> Cart
                <span class="cart-badge" id="cart-count"><?php echo $cart_count; ?></span>
            </a>
        </nav>
    </header>
