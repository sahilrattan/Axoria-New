<?php
$pageTitle = "Users";
include 'includes/header.php';
include 'includes/sidebar.php';

// Handle user deletion if needed (Optional but helpful)
if(isset($_GET['delete'])) {
    $del_id = (int)$_GET['delete'];
    if(mysqli_query($conn, "DELETE FROM users WHERE uid='$del_id'")) {
        echo "<script>window.location.href='users.php?msg=deleted';</script>";
        exit;
    }
}
?>

<div class="page-header">
    <h1 class="page-title">Manage Users</h1>
    <a href="add_user.php" class="btn-primary"><i class="fas fa-user-plus"></i> Add New User</a>
</div>

<?php
if(isset($_GET['msg'])) {
    if($_GET['msg'] == 'deleted') echo '<div style="padding:15px; background-color:#d4edda; color:#155724; border-radius:6px; margin-bottom:20px;">User deleted successfully!</div>';
    if($_GET['msg'] == 'added') echo '<div style="padding:15px; background-color:#d4edda; color:#155724; border-radius:6px; margin-bottom:20px;">User added successfully!</div>';
    if($_GET['msg'] == 'updated') echo '<div style="padding:15px; background-color:#d4edda; color:#155724; border-radius:6px; margin-bottom:20px;">User details updated successfully!</div>';
}
?>

<div class="table-container">
    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Joined On</th>
                <th style="text-align: right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = "SELECT * FROM users ORDER BY uid DESC";
            $result = mysqli_query($conn, $query);
            
            if($result && mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
            ?>
            <tr>
                <td>#<?php echo $row['uid']; ?></td>
                <td><strong><?php echo htmlspecialchars($row['username']); ?></strong></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                <td style="text-align: right;">
                    <div class="action-links" style="justify-content: flex-end;">
                        <a href="edit_user.php?id=<?php echo $row['uid']; ?>" class="btn-edit"><i class="fas fa-user-edit"></i> Edit</a>
                        <a href="users.php?delete=<?php echo $row['uid']; ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this user? This action cannot be undone.');"><i class="fas fa-trash-alt"></i> Delete</a>
                    </div>
                </td>
            </tr>
            <?php
                }
            } else {
                echo '<tr><td colspan="5" style="text-align: center; padding: 40px; color: var(--text-muted);">No users found in the database.</td></tr>';
            }
            ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
