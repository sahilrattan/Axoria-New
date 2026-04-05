<?php
$pageTitle = "Add Product";
include 'includes/header.php';
include 'includes/sidebar.php';

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    
    $allowed = array('jpg', 'jpeg', 'png', 'gif', 'webp');

    // Main Image Upload
    $image = '';
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if(in_array($ext, $allowed)) {
            $new_filename = time() . '_' . rand(1000, 9999) . '.' . $ext;
            if(move_uploaded_file($_FILES['image']['tmp_name'], '../uploads/' . $new_filename)) {
                $image = $new_filename;
            } else {
                $error = "Failed to upload main image.";
            }
        } else {
            $error = "Invalid image format. Allowed: JPG, PNG, GIF, WEBP.";
        }
    }

    if(empty($error)) {
        $sql = "INSERT INTO products (name, price, category, description, image) 
                VALUES ('$name', '$price', '$category', '$description', '$image')";
                
        if(mysqli_query($conn, $sql)) {
            $product_id = mysqli_insert_id($conn);

            // Handle Additional Images (multiple)
            if(isset($_FILES['additional_images']) && !empty($_FILES['additional_images']['name'][0])) {
                $total = count($_FILES['additional_images']['name']);
                for($i = 0; $i < $total; $i++) {
                    if($_FILES['additional_images']['error'][$i] == 0) {
                        $ext2 = strtolower(pathinfo($_FILES['additional_images']['name'][$i], PATHINFO_EXTENSION));
                        if(in_array($ext2, $allowed)) {
                            $add_filename = 'add_' . time() . '_' . rand(1000,9999) . '_' . $i . '.' . $ext2;
                            if(move_uploaded_file($_FILES['additional_images']['tmp_name'][$i], '../uploads/' . $add_filename)) {
                                $safe_fn = mysqli_real_escape_string($conn, $add_filename);
                                mysqli_query($conn, "INSERT INTO product_images (pid, image) VALUES ('$product_id', '$safe_fn')");
                            }
                        }
                    }
                }
            }

            echo "<script>window.location.href = 'products.php?msg=added';</script>";
            exit();
        } else {
            $error = "Database Error: " . mysqli_error($conn);
        }
    }
}
?>

<div class="page-header">
    <h1 class="page-title">Add New Product</h1>
    <a href="products.php" class="btn-secondary"><i class="fas fa-arrow-left"></i> Back to Products</a>
</div>

<?php if($error): ?>
    <div style="padding:15px; background-color:#f8d7da; color:#721c24; border-radius:6px; margin-bottom:20px;"><?php echo $error; ?></div>
<?php endif; ?>

<div class="form-container">
    <form action="" method="POST" enctype="multipart/form-data">
        
        <div class="form-group">
            <label>Product Name</label>
            <input type="text" name="name" class="form-control" placeholder="Enter product name" required>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label>Price (₹)</label>
                <input type="number" name="price" step="0.01" class="form-control" placeholder="e.g. 1999.00" required>
            </div>

            <div class="form-group">
                <label>Category</label>
                <select name="category" class="form-control" required>
                    <option value="">Select Category</option>
                    <?php
                    $cats = mysqli_query($conn, "SELECT * FROM categories ORDER BY name ASC");
                    if($cats && mysqli_num_rows($cats) > 0) {
                        while($cat = mysqli_fetch_assoc($cats)) {
                            echo '<option value="' . htmlspecialchars($cat['name']) . '">' . htmlspecialchars($cat['name']) . '</option>';
                        }
                    } else {
                        echo '<option value="" disabled>No categories yet — add via Categories page</option>';
                    }
                    ?>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label>Main Product Image <span style="color:#d4af37; font-size:0.85rem;">(required — shown on category & listing pages)</span></label>
            <input type="file" name="image" class="form-control" accept="image/*" required>
        </div>

        <div class="form-group">
            <label>Additional Images <span style="color:#888; font-size:0.85rem;">(optional — shown in product detail gallery, select multiple)</span></label>
            <input type="file" name="additional_images[]" class="form-control" accept="image/*" multiple>
            <small style="color: var(--text-muted); margin-top:6px; display:block;">Hold Ctrl (Windows) or Cmd (Mac) to select multiple images at once.</small>
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description" class="form-control" placeholder="Enter product description..."></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-submit"><i class="fas fa-save"></i> Save Product</button>
            <a href="products.php" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
