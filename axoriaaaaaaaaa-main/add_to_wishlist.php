<?php
session_start();
include 'db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = isset($_POST['pid']) ? (int)$_POST['pid'] : 0;
    
    // Check if user is logged in
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0; 

    if ($user_id == 0) {
        echo json_encode(['status' => 'error', 'message' => 'Please login to add items to wishlist!']);
        exit();
    }

    if ($product_id > 0) {
        // Check if item already exists in wishlist
        $check = mysqli_query($conn, "SELECT wid FROM wishlist WHERE uid='$user_id' AND pid='$product_id'");
        if ($check && mysqli_num_rows($check) > 0) {
            // Remove from wishlist (toggle behavior)
            $row = mysqli_fetch_assoc($check);
            $delete = mysqli_query($conn, "DELETE FROM wishlist WHERE wid='{$row['wid']}'");
            
            if ($delete) {
                echo json_encode(['status' => 'removed', 'message' => 'Removed from wishlist!']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Database error.']);
            }
        } else {
            // Insert new wishlist item
            $insert = mysqli_query($conn, "INSERT INTO wishlist (uid, pid) VALUES ('$user_id', '$product_id')");
            
            if ($insert) {
                echo json_encode(['status' => 'added', 'message' => 'Added to wishlist!']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Failed to add to wishlist.']);
            }
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid product.']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
}
?>
