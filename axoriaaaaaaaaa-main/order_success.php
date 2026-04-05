<?php
$pageTitle = "Order Success";
include 'includes/header.php';

if (!isset($_GET['oid'])) {
    header("Location: home.php");
    exit();
}
$order_id = (int)$_GET['oid'];
?>
<div class="success-container fade-slide-up">
    <div class="checkmark-circle">
        <div class="background"></div>
        <div class="checkmark draw"></div>
    </div>
    <h1 style="font-size: 36px; font-weight: 800; color: var(--primary); margin-top: 10px;">Order Confirmed!</h1>
    <p style="font-size: 18px; color: #555; margin: 20px 0;">Thank you for your purchase. Your order number is <strong style="color: var(--primary);">#<?php echo str_pad($order_id, 6, "0", STR_PAD_LEFT); ?></strong>.</p>
    <p style="color: #888; margin-bottom: 40px;">We'll email you an order confirmation with details and tracking info.</p>
    <a href="home.php" class="btn-checkout" style="display:inline-block; text-decoration:none;">Continue Shopping</a>
</div>
<?php include 'includes/footer.php'; ?>
