<?php
$pageTitle = "Dashboard";
include 'includes/header.php';
include 'includes/sidebar.php';

// Fetch Statistics
$totalProducts = 0;
$totalUsers = 0;
$totalOrders = 0;
$revenue = 0;

// Query Products
$res_prod = mysqli_query($conn, "SELECT COUNT(*) as count FROM products");
if($res_prod && $row = mysqli_fetch_assoc($res_prod)) {
    $totalProducts = $row['count'];
}

// Query Users (if table exists)
$res_users = mysqli_query($conn, "SELECT COUNT(*) as count FROM users");
if($res_users && $row = mysqli_fetch_assoc($res_users)) {
    $totalUsers = $row['count'];
}

// Query Orders (if table exists)
$res_orders = mysqli_query($conn, "SELECT COUNT(*) as count, SUM(total_amount) as revenue FROM orders");
if($res_orders && $row = mysqli_fetch_assoc($res_orders)) {
    $totalOrders = $row['count'];
    $revenue = $row['revenue'] ? $row['revenue'] : 0;
}
?>

<div class="page-header">
    <h1 class="page-title">Dashboard Overview</h1>
</div>

<div class="dashboard-cards">
    <div class="stat-card">
        <span class="stat-title">Total Products</span>
        <span class="stat-value"><?php echo $totalProducts; ?></span>
    </div>
    
    <div class="stat-card">
        <span class="stat-title">Total Users</span>
        <span class="stat-value"><?php echo $totalUsers; ?></span>
    </div>
    
    <div class="stat-card">
        <span class="stat-title">Total Orders</span>
        <span class="stat-value"><?php echo $totalOrders; ?></span>
    </div>
    
    <div class="stat-card">
        <span class="stat-title">Total Revenue</span>
        <span class="stat-value">₹<?php echo number_format($revenue, 2); ?></span>
    </div>
</div>

<div class="table-container" style="margin-top: 40px;">
    <div style="padding: 20px; border-bottom: 1px solid var(--border-color);">
        <h2 style="font-size: 18px;">Recent Products</h2>
    </div>
    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Product Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Added On</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = "SELECT * FROM products ORDER BY pid DESC LIMIT 5";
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
                <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
            </tr>
            <?php
                }
            } else {
                echo '<tr><td colspan="6" style="text-align: center; padding: 30px;">No products found. Start by adding some!</td></tr>';
            }
            ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
