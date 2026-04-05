<?php
$pageTitle = "Categories";
include 'includes/header.php';
include 'includes/sidebar.php';

$error = '';
$success = '';

// Handle Add Category
if(isset($_POST['add_category'])) {
    $cat_name = mysqli_real_escape_string($conn, trim($_POST['cat_name']));
    $cat_image = '';

    if(!empty($cat_name)) {
        // Handle category image upload
        if(isset($_FILES['cat_image']) && $_FILES['cat_image']['error'] == 0) {
            $allowed = array('jpg', 'jpeg', 'png', 'gif', 'webp');
            $ext = strtolower(pathinfo($_FILES['cat_image']['name'], PATHINFO_EXTENSION));
            if(in_array($ext, $allowed)) {
                $new_filename = 'cat_' . time() . '_' . rand(1000,9999) . '.' . $ext;
                $upload_path = '../uploads/' . $new_filename;
                if(move_uploaded_file($_FILES['cat_image']['tmp_name'], $upload_path)) {
                    $cat_image = $new_filename;
                }
            }
        }

        // Check if already exists
        $check = mysqli_query($conn, "SELECT catid FROM categories WHERE name='$cat_name'");
        if(mysqli_num_rows($check) > 0) {
            $error = "Category '$cat_name' already exists.";
        } else {
            if(mysqli_query($conn, "INSERT INTO categories (name, image) VALUES ('$cat_name', '$cat_image')")) {
                $success = "Category '$cat_name' added successfully!";
            } else {
                $error = "Failed to add category.";
            }
        }
    } else {
        $error = "Category name cannot be empty.";
    }
}

// Handle Delete Category
if(isset($_GET['delete'])) {
    $del_id = (int)$_GET['delete'];
    $row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT image FROM categories WHERE catid='$del_id'"));
    if($row && !empty($row['image'])) {
        @unlink('../uploads/' . $row['image']);
    }
    mysqli_query($conn, "DELETE FROM categories WHERE catid='$del_id'");
    echo "<script>window.location.href='categories.php?msg=deleted';</script>";
    exit;
}
?>

<div class="page-header">
    <h1 class="page-title">Manage Categories</h1>
</div>

<?php if($error): ?>
    <div style="padding:15px; background-color:#f8d7da; color:#721c24; border-radius:6px; margin-bottom:20px;"><?php echo $error; ?></div>
<?php endif; ?>
<?php if($success): ?>
    <div style="padding:15px; background-color:#d4edda; color:#155724; border-radius:6px; margin-bottom:20px;"><?php echo $success; ?></div>
<?php endif; ?>
<?php if(isset($_GET['msg']) && $_GET['msg']=='deleted'): ?>
    <div style="padding:15px; background-color:#d4edda; color:#155724; border-radius:6px; margin-bottom:20px;">Category deleted successfully!</div>
<?php endif; ?>

<!-- Add Category Form -->
<div class="form-container" style="margin-bottom: 30px;">
    <h3 style="margin-bottom: 20px; color: var(--text);">Add New Category</h3>
    <form action="" method="POST" enctype="multipart/form-data">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; align-items:end;">
            <div class="form-group" style="margin-bottom:0;">
                <label>Category Name</label>
                <input type="text" name="cat_name" class="form-control" placeholder="e.g. Dresses, Denim..." required>
            </div>
            <div class="form-group" style="margin-bottom:0;">
                <label>Category Image (optional)</label>
                <input type="file" name="cat_image" class="form-control" accept="image/*">
            </div>
        </div>
        <div class="form-actions" style="margin-top: 20px;">
            <button type="submit" name="add_category" class="btn-submit"><i class="fas fa-plus"></i> Add Category</button>
        </div>
    </form>
</div>

<!-- Categories List -->
<div class="table-container">
    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Category Name</th>
                <th style="text-align:right;">Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $cats = mysqli_query($conn, "SELECT * FROM categories ORDER BY catid ASC");
        if($cats && mysqli_num_rows($cats) > 0) {
            while($cat = mysqli_fetch_assoc($cats)) {
                $cimg = !empty($cat['image']) ? '../uploads/' . htmlspecialchars($cat['image']) : '';
        ?>
            <tr>
                <td>#<?php echo $cat['catid']; ?></td>
                <td>
                    <?php if($cimg): ?>
                        <img src="<?php echo $cimg; ?>" alt="" style="width:50px; height:50px; object-fit:cover; border-radius:6px;">
                    <?php else: ?>
                        <span style="color: var(--text-muted); font-size:0.85rem;">No image</span>
                    <?php endif; ?>
                </td>
                <td><strong><?php echo htmlspecialchars($cat['name']); ?></strong></td>
                <td style="text-align:right;">
                    <a href="edit_category.php?id=<?php echo $cat['catid']; ?>" class="btn-edit" style="margin-right:10px;"><i class="fas fa-edit"></i> Edit</a>
                    <a href="categories.php?delete=<?php echo $cat['catid']; ?>" class="btn-delete" onclick="return confirm('Delete this category? Products in this category will NOT be deleted.');"><i class="fas fa-trash-alt"></i> Delete</a>
                </td>
            </tr>
        <?php
            }
        } else {
            echo '<tr><td colspan="4" style="text-align:center; padding:40px; color: var(--text-muted);">No categories found. Add your first one above!</td></tr>';
        }
        ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
