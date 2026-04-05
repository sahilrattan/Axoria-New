<?php
$pageTitle = "Edit Product";
include 'includes/header.php';
include 'includes/sidebar.php';

$error = '';
$product = null;

if(isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $result = mysqli_query($conn, "SELECT * FROM products WHERE pid='$id'");
    if($result && mysqli_num_rows($result) > 0) {
        $product = mysqli_fetch_assoc($result);
    } else {
        echo "<script>window.location.href = 'products.php?msg=error';</script>";
        exit();
    }
} else {
    echo "<script>window.location.href = 'products.php';</script>";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $current_image = mysqli_real_escape_string($conn, $_POST['current_image']);
    
    // Image Upload Logic
    $image = $current_image;
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = array('jpg', 'jpeg', 'png', 'gif', 'webp');
        $filename = $_FILES['image']['name'];
        $ext = pathinfo($filename, PATHINFO_EXTENSION);
        
        if(in_array(strtolower($ext), $allowed)) {
            $new_filename = time() . '_' . rand(1000, 9999) . '.' . $ext;
            $upload_path = '../uploads/' . $new_filename;
            
            if(move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                $image = $new_filename;
                // Delete old image if exists
                if(!empty($current_image) && file_exists('../uploads/'.$current_image)) {
                    unlink('../uploads/'.$current_image);
                }
            } else {
                $error = "Failed to upload new image.";
            }
        } else {
            $error = "Invalid image format. Allowed: JPG, PNG, GIF, WEBP.";
        }
    }

    if(empty($error)) {
        $sql = "UPDATE products SET 
                name='$name', 
                price='$price', 
                category='$category', 
                description='$description', 
                image='$image' 
                WHERE pid='$id'";
                
        if(mysqli_query($conn, $sql)) {
            echo "<script>window.location.href = 'products.php?msg=updated';</script>";
            exit();
        } else {
            $error = "Database Error: " . mysqli_error($conn);
        }
    }
}
?>

<div class="page-header">
    <h1 class="page-title">Edit Product #<?php echo $product['pid']; ?></h1>
    <a href="products.php" class="btn-secondary"><i class="fas fa-arrow-left"></i> Back to Products</a>
</div>

<?php if($error): ?>
    <div style="padding:15px; background-color:#f8d7da; color:#721c24; border-radius:6px; margin-bottom:20px;"><?php echo $error; ?></div>
<?php endif; ?>

<div class="form-container">
    <form action="" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $product['pid']; ?>">
        <input type="hidden" name="current_image" value="<?php echo htmlspecialchars($product['image']); ?>">
        
        <div class="form-group">
            <label>Product Name</label>
            <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($product['name']); ?>" required>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label>Price (₹)</label>
                <input type="number" name="price" step="0.01" class="form-control" value="<?php echo $product['price']; ?>" required>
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
            <label>Current Image</label>
            <?php if(!empty($product['image'])): ?>
                <img src="../uploads/<?php echo htmlspecialchars($product['image']); ?>" alt="Current Image" class="current-img-preview" width="100">
            <?php else: ?>
                <p style="color: #888;">No image previously uploaded.</p>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label>Change Product Image (Leave blank to keep current)</label>
            <input type="file" name="image" class="form-control" accept="image/*">
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description" class="form-control"><?php echo htmlspecialchars($product['description']); ?></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-submit"><i class="fas fa-save"></i> Update Product</button>
            <a href="products.php" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
