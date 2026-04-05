        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2>Axoria</h2>
            </div>
            
            <ul class="sidebar-menu">
                <li>
                    <a href="index.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
                        <i class="fas fa-home" style="width: 25px;"></i> Dashboard
                    </a>
                </li>
                <li>
                    <a href="products.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'products.php' ? 'active' : ''; ?>">
                        <i class="fas fa-box" style="width: 25px;"></i> Products
                    </a>
                </li>
                <li>
                    <a href="add_product.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'add_product.php' ? 'active' : ''; ?>">
                        <i class="fas fa-plus-circle" style="width: 25px;"></i> Add Product
                    </a>
                </li>
                <li>
                    <a href="categories.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'categories.php' ? 'active' : ''; ?>">
                        <i class="fas fa-tags" style="width: 25px;"></i> Categories
                    </a>
                </li>
                <li>
                    <a href="#" class="<?php echo basename($_SERVER['PHP_SELF']) == 'orders.php' ? 'active' : ''; ?>">
                        <i class="fas fa-shopping-cart" style="width: 25px;"></i> Orders
                    </a>
                </li>
                <li>
                    <a href="users.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : ''; ?>">
                        <i class="fas fa-users" style="width: 25px;"></i> Users
                    </a>
                </li>
                <li>
                    <a href="contact_queries.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'contact_queries.php' ? 'active' : ''; ?>">
                        <i class="fas fa-envelope-open-text" style="width: 25px;"></i> Contact Queries
                    </a>
                </li>
            </ul>

            <div class="sidebar-footer">
                <a href="../logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </aside>

        <!-- Main Content Area -->
        <main class="main-content">
