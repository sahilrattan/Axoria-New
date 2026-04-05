<?php
$pageTitle = "My Wishlist";
include 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Handle item removal from wishlist
if (isset($_GET['remove'])) {
    $wish_id = (int)$_GET['remove'];
    mysqli_query($conn, "DELETE FROM wishlist WHERE wid = '$wish_id' AND uid = '$user_id'");
    header("Location: wishlist.php");
    exit();
}
?>

<div class="category-header" style="text-align: center; margin-top: 40px;">
    <h1 class="page-title">My Wishlist</h1>
</div>

<section class="products" style="min-height: 60vh; padding: 40px 20px;">
    <?php
    $query = "SELECT w.wid as wish_id, p.* FROM wishlist w 
              JOIN products p ON w.pid = p.pid 
              WHERE w.uid = '$user_id' 
              ORDER BY w.wid DESC";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        while ($p = mysqli_fetch_assoc($result)) {
            $pimg = !empty($p['image']) ? 'uploads/' . htmlspecialchars($p['image']) : 'images/placeholder.jpg';
            ?>
            <div class="product-card reveal" onclick="window.location.href='product.php?id=<?php echo $p['pid']; ?>'" style="position: relative;">
                <!-- Remove Button -->
                <a href="wishlist.php?remove=<?php echo $p['wish_id']; ?>" 
                   onclick="event.stopPropagation();" 
                   style="position: absolute; top: 15px; right: 15px; background: white; color: black; width: 35px; height: 35px; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 10px rgba(0,0,0,0.1); z-index: 5; text-decoration: none; transition: 0.3s;"
                   onmouseover="this.style.background='#ff4d4d'; this.style.color='white';"
                   onmouseout="this.style.background='white'; this.style.color='black';">
                   <i class="fas fa-trash-alt"></i>
                </a>

                <img src="<?php echo $pimg; ?>" alt="<?php echo htmlspecialchars($p['name']); ?>">
                <div class="product-info">
                    <h3><?php echo htmlspecialchars($p['name']); ?></h3>
                    <p>₹<?php echo number_format($p['price'], 2); ?></p>
                    <button class="btn add-to-cart" onclick="event.stopPropagation(); addToCart(<?php echo $p['pid']; ?>)">Add to Cart</button>
                </div>
            </div>
            <?php
        }
    } else {
        echo '
        <div style="grid-column: 1 / -1; text-align: center; padding: 100px 20px;">
            <i class="fas fa-heart-broken" style="font-size: 4rem; color: #ccc; margin-bottom: 20px;"></i>
            <h2>Your wishlist is empty</h2>
            <p style="color: #888; margin-top: 10px; margin-bottom: 30px;">Looks like you haven\'t added anything to your wishlist yet.</p>
            <a href="home.php" style="background: black; color: white; padding: 15px 40px; text-decoration: none; border-radius: 30px; font-weight: bold;">Continue Shopping</a>
        </div>';
    }
    ?>
</section>

<?php include 'includes/footer.php'; ?>
