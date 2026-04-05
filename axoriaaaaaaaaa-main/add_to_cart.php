<?php
session_start();
include 'db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = isset($_POST['pid']) ? (int)$_POST['pid'] : 0;
    
    // Check if user is logged in
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0; 

    if ($user_id == 0) {
        echo json_encode(['status' => 'error', 'message' => 'Please login to add items to cart!']);
        exit();
    }

    if ($product_id > 0) {
        // Check if item already exists in cart
        $check = mysqli_query($conn, "SELECT cartid, quantity FROM cart WHERE uid='$user_id' AND pid='$product_id'");
        if ($check && mysqli_num_rows($check) > 0) {
            // Update quantity
            $row = mysqli_fetch_assoc($check);
            $new_qty = $row['quantity'] + 1;
            $update = mysqli_query($conn, "UPDATE cart SET quantity='$new_qty' WHERE cartid='{$row['cartid']}'");
            
            if ($update) {
                echo json_encode(['status' => 'success', 'message' => 'Cart quantity updated!']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Database error.']);
            }
        } else {
            // Insert new cart item
            $insert = mysqli_query($conn, "INSERT INTO cart (uid, pid, quantity) VALUES ('$user_id', '$product_id', 1)");
            
            if ($insert) {
                echo json_encode(['status' => 'success', 'message' => 'Product added to cart!']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Failed to add to cart.']);
            }
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid product.']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
}
?>
