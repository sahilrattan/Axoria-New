<?php 
$pageTitle = "Home";
include 'includes/header.php'; 
?>

<!-- Banner Slider -->
<section class="banner-slider-container">
    <button class="slider-btn prev-btn" onclick="plusSlides(-1)"><i class="fas fa-chevron-left"></i></button>
    <div class="banner-slider">
        <!-- Slide 1 -->
        <div class="banner-slide active">
            <div class="banner-card">
                <div class="banner-content">
                    <h2>Modern Saree Collection</h2>
                    <p>Elegance redefined with our latest 2026 collection of classic and contemporary sarees.</p>
                    <a href="category.php?cat=Saree" class="shop-btn">SHOP NOW</a>
                    <div class="offer-badge">
                        <div class="badge-item"><span>Top</span><span>BRANDS</span></div>
                        <div class="badge-item"><span>Latest</span><span>TRENDS</span></div>
                    </div>
                </div>
                <div class="banner-image">
                    <img src="images/denim banner.jpg" alt="Modern Saree">
                </div>
            </div>
        </div>
        <!-- Slide 2 -->
        <div class="banner-slide">
            <div class="banner-card">
                <div class="banner-content">
                    <h2>Summer Vibes 2026</h2>
                    <p>Stay cool and stylish with our lightweight breathable fabrics designed for the heat.</p>
                    <a href="category.php?cat=Dresses" class="shop-btn">BROWSE STYLE</a>
                    <div class="offer-badge">
                        <div class="badge-item"><span>Sale</span><span>UP TO 40%</span></div>
                        <div class="badge-item"><span>Limited</span><span>EDITIONS</span></div>
                    </div>
                </div>
                <div class="banner-image">
                    <img src="images/dress_banner.jfif" alt="Summer Fashion">
                </div>
            </div>
        </div>
        <!-- Slide 3 -->
        <div class="banner-slide">
            <div class="banner-card">
                <div class="banner-content">
                    <h2>Premium Essentials</h2>
                    <p>Everyday luxury that doesn't break the bank. Quality you can feel in every stitch.</p>
                    <a href="category.php?cat=Tops" class="shop-btn">VIEW ALL</a>
                    <div class="offer-badge">
                        <div class="badge-item"><span>New</span><span>ARRIVALS</span></div>
                        <div class="badge-item"><span>Under</span><span>₹999</span></div>
                    </div>
                </div>
                <div class="banner-image">
                    <img src="images/wallet banner.jpg" alt="Quicksaves">
                </div>
            </div>
        </div>
        <!-- Slide 4 -->
        <div class="banner-slide">
            <div class="banner-card">
                <div class="banner-content">
                    <h2>Exclusive Winter Wear</h2>
                    <p>Keep the chill away with our premium range of sweaters, coats, and accessories.</p>
                    <a href="category.php?cat=Winter" class="shop-btn">GET WARM</a>
                    <div class="offer-badge">
                        <div class="badge-item"><span>Warm</span><span>STYLES</span></div>
                        <div class="badge-item"><span>Free</span><span>SHIPPING</span></div>
                    </div>
                </div>
                <div class="banner-image">
                    <img src="images/download (13).jfif" alt="Winter Fashion">
                </div>
            </div>
        </div>
        <!-- Slide 5 -->
        <div class="banner-slide">
            <div class="banner-card">
                <div class="banner-content">
                    <h2>New Season Arrivals</h2>
                    <p>Discover what's trending this month and refresh your wardrobe with the latest picks.</p>
                    <a href="category.php?cat=New" class="shop-btn">SHOP COLLECTION</a>
                    <div class="offer-badge">
                        <div class="badge-item"><span>Best</span><span>SELLERS</span></div>
                        <div class="badge-item"><span>Fast</span><span>DELIVERY</span></div>
                    </div>
                </div>
                <div class="banner-image">
                    <img src="images/🖤.jfif" alt="Season Arrivals">
                </div>
            </div>
        </div>
    </div>
    <button class="slider-btn next-btn" onclick="plusSlides(1)"><i class="fas fa-chevron-right"></i></button>
    <div class="slider-dots">
        <span class="dot active" onclick="currentSlide(1)"></span>
        <span class="dot" onclick="currentSlide(2)"></span>
        <span class="dot" onclick="currentSlide(3)"></span>
        <span class="dot" onclick="currentSlide(4)"></span>
        <span class="dot" onclick="currentSlide(5)"></span>
    </div>
</section>

<!-- Features Banner -->
<section class="features-banner">
    <div class="feature-item">
        <i class="fas fa-shipping-fast"></i>
        <div class="feature-text">
            <h4>Free Shipping</h4>
            <p>On orders over ₹999</p>
        </div>
    </div>
    <div class="feature-item">
        <i class="fas fa-headset"></i>
        <div class="feature-text">
            <h4>24/7 Support</h4>
            <p>Dedicated assistance</p>
        </div>
    </div>
    <div class="feature-item">
        <i class="fas fa-credit-card"></i>
        <div class="feature-text">
            <h4>Secure Payments</h4>
            <p>100% secure checkout</p>
        </div>
    </div>
    <div class="feature-item">
        <i class="fas fa-undo"></i>
        <div class="feature-text">
            <h4>Easy Returns</h4>
            <p>15-day return policy</p>
        </div>
    </div>
</section>

<!-- CATEGORY SECTION -->
<section class="hot-categories">
    <h2>HOT CATEGORIES</h2>
    <div class="category-grid">
        <?php
        $cats = mysqli_query($conn, "SELECT * FROM categories ORDER BY catid ASC");
        if($cats && mysqli_num_rows($cats) > 0) {
            while($cat = mysqli_fetch_assoc($cats)) {
                $cimg = !empty($cat['image']) ? 'uploads/' . htmlspecialchars($cat['image']) : 'images/coord.jpg';
                $catName = htmlspecialchars($cat['name']);
                $catUrl = 'category.php?cat=' . urlencode($cat['name']);
                echo '
                <div class="category-card">
                    <img src="' . $cimg . '" alt="' . $catName . '">
                    <nav><a href="' . $catUrl . '">' . strtoupper($catName) . '</a></nav>
                </div>';
            }
        } else {
            echo '<p style="text-align:center; padding:20px; color:#888;">No categories found.</p>';
        }
        ?>
    </div>
</section>

<!-- Flash Sale Section -->
<section class="flash-sale reveal">
    <div class="flash-content">
        <h2>Deal of the Day</h2>
        <p>Get up to 50% off on exclusive 2026 collections. Hurry!</p>
        <div class="countdown" id="countdownTimer">
            <div class="time-box"><span id="cd-days">00</span><p>Days</p></div>
            <div class="time-box"><span id="cd-hours">00</span><p>Hours</p></div>
            <div class="time-box"><span id="cd-minutes">00</span><p>Mins</p></div>
            <div class="time-box"><span id="cd-seconds">00</span><p>Secs</p></div>
        </div>
        <a href="category.php?cat=Sale" class="shop-btn">SHOP THE SALE</a>
    </div>
</section>

<section class="offers-section">
    <h2>SPECIAL OFFERS</h2>
    <div class="offers-grid reveal">
        <div class="offer-card card-390">
            <p class="small-title">ALL AT</p>
            <h1 class="price">₹390</h1>
            <p class="sub-text">BOUJEE & ICONIC PICKS</p>
            <a href="category.php?cat=Dresses" class="shop-btn">SHOP NOW</a>
        </div>
        <div class="offer-card card-590">
            <p class="small-title">ALL UNDER</p>
            <h1 class="price">₹590</h1>
            <p class="sub-text">TOPS & T-SHIRTS</p>
            <a href="category.php?cat=Tops" class="shop-btn">SHOP NOW</a>
        </div>
    </div>
</section>

<center><h1>Latest Products</h1></center>
<section class="products">
    <?php
    $prod_res = mysqli_query($conn, "SELECT * FROM products ORDER BY pid DESC LIMIT 8");
    if($prod_res && mysqli_num_rows($prod_res) > 0) {
        while($p = mysqli_fetch_assoc($prod_res)) {
            $pimg = !empty($p['image']) ? 'uploads/' . htmlspecialchars($p['image']) : 'images/placeholder.jpg';
            ?>
            <div class="product-card reveal" onclick="window.location.href='product.php?id=<?php echo $p['pid']; ?>'">
                <img src="<?php echo $pimg; ?>" alt="<?php echo htmlspecialchars($p['name']); ?>">
                <div class="product-info">
                    <h3><?php echo htmlspecialchars($p['name']); ?></h3>
                    <div class="product-rating">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                        <span>(4.5)</span>
                    </div>
                    <p>₹<?php echo number_format($p['price'], 2); ?></p>
                    <div class="product-actions">
                        <button class="btn add-to-cart" onclick="event.stopPropagation(); addToCart(<?php echo $p['pid']; ?>)">Add to Cart</button>
                        <button class="wishlist-btn" onclick="event.stopPropagation(); addToWishlist(<?php echo $p['pid']; ?>)"><i class="fas fa-heart"></i></button>
                    </div>
                    <div class="quick-view-btn" onclick="event.stopPropagation(); window.location.href='product.php?id=<?php echo $p['pid']; ?>'"><i class="fas fa-eye"></i> Quick View</div>
                </div>
            </div>
            <?php
        }
    } else {
        echo '<p style="text-align:center; width:100%; padding:20px;">No products found.</p>';
    }
    ?>
</section>

<!-- Newsletter Section -->
<section class="newsletter-section reveal">
    <div class="newsletter-container">
        <h2>Subscribe to Our Newsletter</h2>
        <p>Get the latest updates on new products, exclusive deals, and upcoming sales straight to your inbox.</p>
        <form class="newsletter-form" onsubmit="event.preventDefault(); alert('Thank you for subscribing!');">
            <input type="email" placeholder="Enter your email address" required>
            <button type="submit" class="submit-btn">Subscribe</button>
        </form>
    </div>
</section>

<?php include 'includes/footer.php'; ?>