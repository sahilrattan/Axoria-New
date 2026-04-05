<?php
$pageTitle = "Products";
include 'includes/header.php';
include 'includes/sidebar.php';

// Handle connection check from header
?>

<div class="page-header">
    <h1 class="page-title">Manage Products</h1>
    <a href="add_product.php" class="btn-primary"><i class="fas fa-plus"></i> Add New Product</a>
</div>

<?php
if(isset($_GET['msg'])) {
    $msg = $_GET['msg'];
    if($msg == 'deleted') echo '<div style="padding:15px; background-color:#d4edda; color:#155724; border-radius:6px; margin-bottom:20px;">Product deleted successfully!</div>';
    if($msg == 'added') echo '<div style="padding:15px; background-color:#d4edda; color:#155724; border-radius:6px; margin-bottom:20px;">Product added successfully!</div>';
    if($msg == 'updated') echo '<div style="padding:15px; background-color:#d4edda; color:#155724; border-radius:6px; margin-bottom:20px;">Product updated successfully!</div>';
    if($msg == 'error') echo '<div style="padding:15px; background-color:#f8d7da; color:#721c24; border-radius:6px; margin-bottom:20px;">An error occurred!</div>';
}
?>

<div class="table-container">
    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th style="text-align: right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = "SELECT * FROM products ORDER BY pid DESC";
            $result = mysqli_query($conn, $query);
            
            if($result && mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    $img = !empty($row['image']) ? '../uploads/' . htmlspecialchars($row['image']) : '../images/placeholder.jpg';
            ?>
            <tr>
                <td>#<?php echo $row['pid']; ?></td>
                <td><img src="<?php echo $img; ?>" alt="Product" class="product-img"></td>
                <td><strong><?php echo htmlspecialchars($row['name']); ?></strong></td>
                <td><?php echo htmlspecialchars($row['category']); ?></td>
                <td>₹<?php echo number_format($row['price'], 2); ?></td>
                <td style="text-align: right;">
                    <div class="action-links" style="justify-content: flex-end;">
                        <a href="edit_product.php?id=<?php echo $row['pid']; ?>" class="btn-edit"><i class="fas fa-edit"></i> Edit</a>
                        <a href="delete_product.php?id=<?php echo $row['pid']; ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this product?');"><i class="fas fa-trash-alt"></i> Delete</a>
                    </div>
                </td>
            </tr>
            <?php
                }
            } else {
                echo '<tr><td colspan="6" style="text-align: center; padding: 40px; color: var(--text-muted);">No products found in the database. <br><br> <a href="add_product.php" class="btn-primary" style="margin-top: 10px;">Add First Product</a></td></tr>';
            }
            ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
