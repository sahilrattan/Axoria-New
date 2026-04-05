<?php
include_once 'db.php';

$catName = isset($_GET['cat']) ? $_GET['cat'] : 'All';
$pageTitle = $catName;
include 'includes/header.php';
?>

<div class="category-header">
    <h1 class="page-title"><?php echo htmlspecialchars($catName); ?> Collection</h1>
</div>

<section class="products">
    <?php
    $escapedCat = mysqli_real_escape_string($conn, $catName);
    $query = ($catName == 'All') ? "SELECT * FROM products" : "SELECT * FROM products WHERE category = '$escapedCat'";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        while ($p = mysqli_fetch_assoc($result)) {
            $pimg = !empty($p['image']) ? 'uploads/' . htmlspecialchars($p['image']) : 'images/placeholder.jpg';
            ?>
            <div class="product-card reveal" onclick="window.location.href='product.php?id=<?php echo $p['pid']; ?>'">
                <img src="<?php echo $pimg; ?>" alt="<?php echo htmlspecialchars($p['name']); ?>">
                <div class="product-info">
                    <h3><?php echo htmlspecialchars($p['name']); ?></h3>
                    <p>₹<?php echo number_format($p['price'], 2); ?></p>
                    <button class="btn add-to-cart" onclick="event.stopPropagation(); addToCart(<?php echo $p['pid']; ?>)">Add to Cart</button>
                    <button class="wishlist-btn" onclick="event.stopPropagation(); addToWishlist(<?php echo $p['pid']; ?>)"><i class="fas fa-heart"></i></button>
                </div>
            </div>
            <?php
        }
    } else {
        echo '<p style="text-align:center; width:100%; padding:40px;">No products found in this category.</p>';
    }
    ?>
</section>

<?php include 'includes/footer.php'; ?>
