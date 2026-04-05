<?php
$pageTitle = "My Cart";
include 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Handle item removal
if (isset($_GET['remove'])) {
    $cart_id = (int)$_GET['remove'];
    mysqli_query($conn, "DELETE FROM cart WHERE cartid = '$cart_id' AND uid = '$user_id'");
    header("Location: cart.php");
    exit();
}

// Handle quantity updates
if (isset($_POST['update_qty'])) {
    $cart_id = (int)$_POST['cart_id'];
    $new_qty = (int)$_POST['quantity'];
    if ($new_qty > 0) {
        mysqli_query($conn, "UPDATE cart SET quantity = '$new_qty' WHERE cartid = '$cart_id' AND uid = '$user_id'");
    } else {
        mysqli_query($conn, "DELETE FROM cart WHERE cartid = '$cart_id' AND uid = '$user_id'");
    }
    header("Location: cart.php");
    exit();
}
?>

<div class="cart-container">
    <h1 class="page-title">Your Shopping Cart</h1>

    <div class="table-container fade-slide-up">
        <table class="modern-cart-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th style="text-align: right;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = "SELECT c.cartid as cart_id, c.quantity, p.name, p.price, p.image, p.pid as product_id 
                          FROM cart c 
                          JOIN products p ON c.pid = p.pid 
                          WHERE c.uid = '$user_id'";
                $result = mysqli_query($conn, $query);
                $grand_total = 0;
                $delay = 0;

                if ($result && mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        $subtotal = $row['price'] * $row['quantity'];
                        $grand_total += $subtotal;
                        $pimg = !empty($row['image']) ? 'uploads/' . htmlspecialchars($row['image']) : 'images/placeholder.jpg';
                        $delay += 0.1;
                        ?>
                        <tr class="cart-item-row" style="animation-delay: <?php echo $delay; ?>s;">
                            <td>
                                <div class="cart-product">
                                    <div class="cart-product-img">
                                        <img src="<?php echo $pimg; ?>" alt="">
                                    </div>
                                    <div class="cart-product-info">
                                        <strong><?php echo htmlspecialchars($row['name']); ?></strong>
                                    </div>
                                </div>
                            </td>
                            <td class="cart-price">₹<?php echo number_format($row['price'], 2); ?></td>
                            <td>
                                <form action="" method="POST" class="qty-form">
                                    <input type="hidden" name="cart_id" value="<?php echo $row['cart_id']; ?>">
                                    <div class="qty-control">
                                        <button type="button" class="qty-btn minus" onclick="updateQty(this, -1)"><i class="fas fa-minus"></i></button>
                                        <input type="number" name="quantity" value="<?php echo $row['quantity']; ?>" min="1" class="qty-input" readonly>
                                        <button type="button" class="qty-btn plus" onclick="updateQty(this, 1)"><i class="fas fa-plus"></i></button>
                                    </div>
                                    <button type="submit" name="update_qty" class="hidden-submit" style="display:none;"></button>
                                </form>
                            </td>
                            <td class="cart-subtotal">₹<?php echo number_format($subtotal, 2); ?></td>
                            <td style="text-align: right;">
                                <a href="cart.php?remove=<?php echo $row['cart_id']; ?>" class="action-btn remove-btn" onclick="return confirm('Remove product from cart?')"><i class="fas fa-trash-alt"></i></a>
                            </td>
                        </tr>
                        <?php
                    }
                } else {
                    echo '<tr><td colspan="5" style="text-align: center; padding: 50px; color: #888;">Your cart is empty. <a href="home.php" style="color: #000; font-weight: bold;">Start Shopping</a></td></tr>';
                }
                ?>
            </tbody>
        </table>
    </div>

    <?php if ($grand_total > 0): ?>
    <div class="cart-summary fade-slide-up" style="animation-delay: 0.2s;">
        <div class="summary-details">
            <h2>Grand Total: <span>₹<?php echo number_format($grand_total, 2); ?></span></h2>
        </div>
        <div class="summary-actions">
            <button class="btn-checkout" onclick="window.location.href='checkout.php'">Proceed to Checkout</button>
        </div>
    </div>
    <?php endif; ?>
</div>

<script>
function updateQty(btn, change) {
    let form = btn.closest('form');
    let input = form.querySelector('.qty-input');
    let newVal = parseInt(input.value) + change;
    if (newVal >= 1) {
        input.value = newVal;
        form.querySelector('.hidden-submit').click(); // trigger form submission
    }
}
</script>

<?php include 'includes/footer.php'; ?>
