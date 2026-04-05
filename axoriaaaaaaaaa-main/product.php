<?php
include_once 'db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$query = "SELECT * FROM products WHERE pid = $id";
$result = mysqli_query($conn, $query);
$product = mysqli_fetch_assoc($result);

if (!$product) {
    header("Location: home.php");
    exit();
}

$pageTitle = $product['name'];
include 'includes/header.php';
?>

<div class="product-page-wrapper">
    <a href="home.php" class="back-btn-standalone"><i class="fas fa-arrow-left"></i> Back to Shop</a>
    
    <div class="product-container">
        <!-- Left: Product Gallery -->
        <div class="product-left">
            <div class="product-gallery-vertical">
                <div class="thumbnail-list">
                    <img src="uploads/<?php echo htmlspecialchars($product['image']); ?>" 
                         class="thumb-item active" 
                         onclick="changeImage(this.src, this)"
                         alt="Thumbnail">
                    <?php
                    $img_res = mysqli_query($conn, "SELECT image FROM product_images WHERE pid = $id");
                    if ($img_res) {
                        while($img_row = mysqli_fetch_assoc($img_res)) {
                            echo '<img src="uploads/'.htmlspecialchars($img_row['image']).'" 
                                       class="thumb-item" 
                                       onclick="changeImage(this.src, this)"  
                                       alt="Thumbnail">';
                        }
                    }
                    ?>
                </div>
                <div class="main-display">
                    <img id="main-product-img" src="uploads/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                </div>
            </div>
        </div>

        <!-- Right: Product Information -->
        <div class="product-right">
            <div class="product-info-header">
                <span class="brand-tag"><?php echo htmlspecialchars($product['category']); ?></span>
                <h1 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h1>
                
                <div class="product-rating">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star-half-alt"></i>
                    <span class="rating-text">(4.8 / 5.0)</span>
                </div>
            </div>

            <div class="price-box">
                <span class="price-value">₹<?php echo number_format($product['price'], 2); ?></span>
                <span class="tax-info">Inclusive of all taxes</span>
            </div>

            <hr class="divider">

            <div class="product-description-section">
                <h3>Description</h3>
                <p class="description-text"><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
            </div>

            <div class="product-action-group">
                <button class="add-to-cart-btn" onclick="addToCart(<?php echo $id; ?>)">
                    <i class="fas fa-shopping-cart"></i> Add to Cart
                </button>
                <button class="wishlist-btn-large" onclick="addToWishlist(<?php echo $id; ?>)">
                    <i class="far fa-heart"></i>
                </button>
            </div>

            <div class="trust-badges">
                <div class="badge-item"><i class="fas fa-truck"></i> Free Shipping</div>
                <div class="badge-item"><i class="fas fa-undo"></i> 30 Days Return</div>
                <div class="badge-item"><i class="fas fa-shield-alt"></i> Secure Payment</div>
            </div>
        </div>
    </div>
</div>

<script>
function changeImage(src, element) {
    document.getElementById('main-product-img').src = src;
    document.querySelectorAll('.thumb-item').forEach(t => t.classList.remove('active'));
    element.classList.add('active');
}
</script>

<?php include 'includes/footer.php'; ?>