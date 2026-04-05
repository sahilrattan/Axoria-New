<?php
$pageTitle = "Edit Category";
include 'includes/header.php';
include 'includes/sidebar.php';

$error = '';
$success = '';

if(!isset($_GET['id'])) {
    header("Location: categories.php");
    exit;
}

$cat_id = (int)$_GET['id'];
$res = mysqli_query($conn, "SELECT * FROM categories WHERE catid = '$cat_id'");
$category = mysqli_fetch_assoc($res);

if(!$category) {
    header("Location: categories.php");
    exit;
}

if(isset($_POST['update_category'])) {
    $cat_name = mysqli_real_escape_string($conn, trim($_POST['cat_name']));
    $old_name = $category['name'];
    $cat_image = $category['image'];

    if(!empty($cat_name)) {
        // Handle image upload
        if(isset($_FILES['cat_image']) && $_FILES['cat_image']['error'] == 0) {
            $allowed = array('jpg', 'jpeg', 'png', 'gif', 'webp');
            $ext = strtolower(pathinfo($_FILES['cat_image']['name'], PATHINFO_EXTENSION));
            if(in_array($ext, $allowed)) {
                // Delete old image if exists
                if(!empty($cat_image)) {
                    @unlink('../uploads/' . $cat_image);
                }
                
                $new_filename = 'cat_' . time() . '_' . rand(1000,9999) . '.' . $ext;
                $upload_path = '../uploads/' . $new_filename;
                if(move_uploaded_file($_FILES['cat_image']['tmp_name'], $upload_path)) {
                    $cat_image = $new_filename;
                }
            }
        }

        // Check if name already exists (excluding current category)
        $check = mysqli_query($conn, "SELECT catid FROM categories WHERE name='$cat_name' AND catid != '$cat_id'");
        if(mysqli_num_rows($check) > 0) {
            $error = "Category '$cat_name' already exists.";
        } else {
            // Update Category
            $update_cat = mysqli_query($conn, "UPDATE categories SET name='$cat_name', image='$cat_image' WHERE catid='$cat_id'");
            
            if($update_cat) {
                // Update products associated with this category if name changed
                if($cat_name !== $old_name) {
                    mysqli_query($conn, "UPDATE products SET category='$cat_name' WHERE category='$old_name'");
                }
                $success = "Category updated successfully!";
                // Refresh data
                $category['name'] = $cat_name;
                $category['image'] = $cat_image;
            } else {
                $error = "Failed to update category.";
            }
        }
    } else {
        $error = "Category name cannot be empty.";
    }
}
?>

<div class="page-header">
    <h1 class="page-title">Edit Category</h1>
    <a href="categories.php" class="btn-add"><i class="fas fa-arrow-left"></i> Back to Categories</a>
</div>

<?php if($error): ?>
    <div style="padding:15px; background-color:#f8d7da; color:#721c24; border-radius:6px; margin-bottom:20px;"><?php echo $error; ?></div>
<?php endif; ?>
<?php if($success): ?>
    <div style="padding:15px; background-color:#d4edda; color:#155724; border-radius:6px; margin-bottom:20px;"><?php echo $success; ?></div>
<?php endif; ?>

<div class="form-container">
    <form action="" method="POST" enctype="multipart/form-data">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
            <div class="left-col">
                <div class="form-group">
                    <label>Category Name</label>
                    <input type="text" name="cat_name" class="form-control" value="<?php echo htmlspecialchars($category['name']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Change Category Image (optional)</label>
                    <input type="file" name="cat_image" class="form-control" accept="image/*">
                </div>
            </div>
            
            <div class="right-col" style="text-align: center; background: #f9f9f9; padding: 20px; border-radius: 12px; border: 1px dashed #ddd;">
                <label style="display: block; margin-bottom: 15px; font-weight: 600;">Current Image</label>
                <?php if(!empty($category['image'])): ?>
                    <img src="../uploads/<?php echo htmlspecialchars($category['image']); ?>" alt="" style="max-width: 100%; height: 200px; object-fit: contain; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                <?php else: ?>
                    <div style="height: 200px; display: flex; align-items: center; justify-content: center; color: #888;">
                        <i class="fas fa-image" style="font-size: 3rem; margin-bottom: 10px; display: block;"></i>
                        No image uploaded
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="form-actions" style="margin-top: 30px; border-top: 1px solid #eee; padding-top: 20px;">
            <button type="submit" name="update_category" class="btn-submit"><i class="fas fa-save"></i> Save Changes</button>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
