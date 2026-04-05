<?php
// Include the database connection
include_once '../db.php';

if(isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    
    // First fetch the image to delete it from server
    $res = mysqli_query($conn, "SELECT image FROM products WHERE pid='$id'");
    if($res && $row = mysqli_fetch_assoc($res)) {
        if(!empty($row['image']) && file_exists('../uploads/'.$row['image'])) {
            unlink('../uploads/'.$row['image']);
        }
    }
    
    // Delete from DB
    $delete = mysqli_query($conn, "DELETE FROM products WHERE pid='$id'");
    
    if($delete) {
        header("Location: products.php?msg=deleted");
    } else {
        header("Location: products.php?msg=error");
    }
} else {
    header("Location: products.php");
}
exit();
?>
