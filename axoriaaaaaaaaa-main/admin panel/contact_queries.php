<?php
$pageTitle = "Contact Queries";
include 'includes/header.php';
include 'includes/sidebar.php';

// Handle query deletion
if(isset($_GET['delete'])) {
    $del_id = (int)$_GET['delete'];
    if(mysqli_query($conn, "DELETE FROM contact_submissions WHERE contactid='$del_id'")) {
        echo "<script>window.location.href='contact_queries.php?msg=deleted';</script>";
        exit;
    }
}
?>

<div class="page-header">
    <h1 class="page-title">User Queries <span style="font-size: 0.9rem; font-weight: 400; color: var(--text-muted); margin-left: 10px;">(From Contact Form)</span></h1>
</div>

<?php
if(isset($_GET['msg'])) {
    if($_GET['msg'] == 'deleted') echo '<div style="padding:15px; background-color:#d4edda; color:#155724; border-radius:6px; margin-bottom:20px;">Query deleted successfully!</div>';
}
?>

<div class="table-container">
    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>User Details</th>
                <th>Subject</th>
                <th>Message</th>
                <th>Date</th>
                <th style="text-align: right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = "SELECT * FROM contact_submissions ORDER BY contactid DESC";
            $result = mysqli_query($conn, $query);
            
            if($result && mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
            ?>
            <tr>
                <td>#<?php echo $row['contactid']; ?></td>
                <td>
                    <div style="display: flex; flex-direction: column;">
                        <span style="font-weight: 700; color: var(--primary);"><?php echo htmlspecialchars($row['name']); ?></span>
                        <span style="font-size: 0.85rem; color: var(--text-muted);"><?php echo htmlspecialchars($row['email']); ?></span>
                    </div>
                </td>
                <td><span style="font-weight: 600; color: var(--accent);"><?php echo htmlspecialchars($row['subject']); ?></span></td>
                <td>
                    <div style="max-width: 300px; white-space: normal; line-height: 1.4; color: #444;">
                        <?php echo nl2br(htmlspecialchars($row['message'])); ?>
                    </div>
                </td>
                <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                <td style="text-align: right;">
                    <div class="action-links" style="justify-content: flex-end;">
                        <a href="contact_queries.php?delete=<?php echo $row['contactid']; ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this query?');" title="Delete Query">
                            <i class="fas fa-trash-alt"></i> Delete
                        </a>
                    </div>
                </td>
            </tr>
            <?php
                }
            } else {
                echo '<tr><td colspan="6" style="text-align: center; padding: 40px; color: var(--text-muted);">No queries found. You\'re all caught up!</td></tr>';
            }
            ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
