<?php
$pageTitle = "Checkout";
include 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
$user_id = $_SESSION['user_id'];

// Create tables if they do not exist
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS orders (
    oid INT AUTO_INCREMENT PRIMARY KEY,
    uid INT NOT NULL,
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    address TEXT NOT NULL,
    city VARCHAR(100) NOT NULL,
    zip VARCHAR(20) NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    status VARCHAR(50) DEFAULT 'Pending',
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS order_items (
    orderid INT AUTO_INCREMENT PRIMARY KEY,
    oid INT NOT NULL,
    pid INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL
)");

// Fetch cart items
$cart_query = "SELECT c.quantity, p.pid as product_id, p.name, p.price, p.image 
               FROM cart c JOIN products p ON c.pid = p.pid 
               WHERE c.uid = '$user_id'";
$cart_res = mysqli_query($conn, $cart_query);
$cart_items = [];
$total_amount = 0;
if ($cart_res) {
    while ($row = mysqli_fetch_assoc($cart_res)) {
        $cart_items[] = $row;
        $total_amount += ($row['price'] * $row['quantity']);
    }
}

if (empty($cart_items)) {
    header("Location: cart.php");
    exit();
}

$shipping_fee = ($total_amount > 999) ? 0 : 99;
$grand_total = $total_amount + $shipping_fee;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['place_order'])) {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $zip = mysqli_real_escape_string($conn, $_POST['zip']);
    $payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);

    $insert_order = "INSERT INTO orders (uid, full_name, email, address, city, zip, total_amount, payment_method) 
                     VALUES ('$user_id', '$full_name', '$email', '$address', '$city', '$zip', '$grand_total', '$payment_method')";
    if (mysqli_query($conn, $insert_order)) {
        $order_id = mysqli_insert_id($conn);
        foreach ($cart_items as $item) {
            $pid = $item['product_id'];
            $qty = $item['quantity'];
            $price = $item['price'];
            mysqli_query($conn, "INSERT INTO order_items (oid, pid, quantity, price) VALUES ('$order_id', '$pid', '$qty', '$price')");
        }
        mysqli_query($conn, "DELETE FROM cart WHERE uid = '$user_id'");
        echo "<script>window.location.href='order_success.php?oid=$order_id';</script>";
        exit();
    } else {
        $error = "Failed to place order. Please try again.";
    }
}
?>

<div class="checkout-wrapper fade-slide-up">
    <!-- Left Column: Form -->
    <div class="checkout-form-section">
        <form action="" method="POST">
            <h2>Contact Information</h2>
            <?php if (isset($error))
                echo "<p style='color:red;'>$error</p>"; ?>
            <div class="form-row">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="full_name" required placeholder="Enter Full Name"
                        value="<?php echo isset($_SESSION['user_name']) ? htmlspecialchars($_SESSION['user_name']) : ''; ?>">
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" required placeholder="Enter Email">
                </div>
            </div>

            <h2 style="margin-top: 20px;">Shipping Address</h2>
            <div class="form-group">
                <label>Street Address</label>
                <input type="text" name="address" required placeholder="Enter Address">
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>City</label>
                    <input type="text" name="city" required placeholder="Enter City">
                </div>
                <div class="form-group">
                    <label>Zip/Postal Code</label>
                    <input type="text" name="zip" required placeholder="Enter Zip/Postal Code">
                </div>
            </div>

            <h2 style="margin-top: 20px;">Payment Method</h2>
            <div class="payment-methods">
                <label class="custom-radio">
                    <input type="radio" name="payment_method" value="Credit Card" checked>
                    <span>Credit/Debit Card (Mock)</span>
                    <i class="fab fa-cc-visa"></i>
                </label>
                <label class="custom-radio">
                    <input type="radio" name="payment_method" value="Cash on Delivery">
                    <span>Cash on Delivery (COD)</span>
                    <i class="fas fa-money-bill-wave"></i>
                </label>
            </div>

            <button type="submit" name="place_order" class="btn-place-order">Securely Place Order</button>
        </form>
    </div>

    <!-- Right Column: Order Summary -->
    <div class="checkout-summary">
        <h2 style="font-size: 20px; font-weight: 700; color: var(--primary); margin-bottom: 25px;">Order Summary</h2>

        <div class="summary-items-list">
            <?php foreach ($cart_items as $item):
                $pimg = !empty($item['image']) ? 'uploads/' . htmlspecialchars($item['image']) : 'images/placeholder.jpg';
                ?>
                <div class="summary-item">
                    <div class="summary-item-img">
                        <img src="<?php echo $pimg; ?>" alt="">
                    </div>
                    <div class="summary-item-info">
                        <h4><?php echo htmlspecialchars($item['name']); ?></h4>
                        <p>Qty: <?php echo $item['quantity']; ?></p>
                    </div>
                    <div class="summary-item-price">
                        ₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="summary-totals">
            <div class="totals-row">
                <span>Subtotal</span>
                <span>₹<?php echo number_format($total_amount, 2); ?></span>
            </div>
            <div class="totals-row">
                <span>Shipping</span>
                <span><?php echo ($shipping_fee == 0) ? "Free" : "₹" . number_format($shipping_fee, 2); ?></span>
            </div>
            <div class="totals-row grand-total">
                <span>Total</span>
                <span>₹<?php echo number_format($grand_total, 2); ?></span>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>