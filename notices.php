<?php
require_once 'includes/header.php';

$notices = [];
try {
    $stmt = $pdo->query("SELECT * FROM notices ORDER BY date_posted DESC");
    $notices = $stmt->fetchAll();
} catch (PDOException $e) {
    $error = "Error: " . $e->getMessage();
}

$edit_notice = null;
if (isset($_GET['edit_id'])) {
    $stmt_edit = $pdo->prepare("SELECT * FROM notices WHERE id = :id");
    $stmt_edit->execute([':id' => $_GET['edit_id']]);
    $edit_notice = $stmt_edit->fetch();
}
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <div class="topbar-title">Notice Board Management</div>
</div>

<?php 
if(isset($_SESSION['success'])){
    echo '<div class="alert alert-success">' . $_SESSION['success'] . '</div>';
    unset($_SESSION['success']);
}
if(isset($_SESSION['error'])){
    echo '<div class="alert alert-danger">' . $_SESSION['error'] . '</div>';
    unset($_SESSION['error']);
}
?>

<div class="card-form" style="max-width: 100%; margin-bottom: 20px;">
    <h3 style="margin-bottom: 15px;"><?php echo $edit_notice ? 'Edit Notice' : 'Post New Notice'; ?></h3>
    <form method="POST" action="backend/notice_actions.php" style="display: flex; gap: 15px; align-items: flex-start; flex-direction: column;">
        <input type="hidden" name="action" value="<?php echo $edit_notice ? 'edit' : 'add'; ?>">
        <?php if($edit_notice): ?>
            <input type="hidden" name="id" value="<?php echo $edit_notice['id']; ?>">
        <?php endif; ?>
        
        <div style="display: flex; gap: 15px; width: 100%;">
            <div class="form-group" style="flex: 3; margin-bottom: 0;">
                <label>Notice Title</label>
                <input type="text" name="title" class="form-control" required placeholder="e.g. Winter Vacations" value="<?php echo $edit_notice ? htmlspecialchars($edit_notice['title']) : ''; ?>">
            </div>
            
            <div class="form-group" style="flex: 1; margin-bottom: 0;">
                <label>Date Posted</label>
                <input type="date" name="date_posted" class="form-control" required value="<?php echo $edit_notice ? $edit_notice['date_posted'] : date('Y-m-d'); ?>">
            </div>
        </div>

        <div class="form-group" style="width: 100%; margin-bottom: 0;">
            <label>Notice Content</label>
            <textarea name="content" class="form-control" rows="4" required placeholder="Enter full details of the notice..."><?php echo $edit_notice ? htmlspecialchars($edit_notice['content']) : ''; ?></textarea>
        </div>
        
        <div>
            <button type="submit" class="btn" style="width: auto;"><i class="fas <?php echo $edit_notice ? 'fa-save' : 'fa-plus'; ?>"></i> <?php echo $edit_notice ? 'Update Notice' : 'Post Notice'; ?></button>
            <?php if($edit_notice): ?>
                <a href="notices.php" class="btn btn-secondary" style="width: auto; margin-left: 10px;">Cancel</a>
            <?php endif; ?>
        </div>
    </form>
</div>

<div class="data-table-container">
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 15%;">Date</th>
                <th style="width: 25%;">Title</th>
                <th style="width: 40%;">Content Preview</th>
                <th style="width: 20%;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($notices) > 0): ?>
                <?php foreach ($notices as $note): ?>
                    <tr>
                        <td><span class="badge badge-success"><?php echo date('d M Y', strtotime($note['date_posted'])); ?></span></td>
                        <td><strong><?php echo htmlspecialchars($note['title']); ?></strong></td>
                        <td>
                            <?php 
                                $content = htmlspecialchars($note['content']);
                                echo (strlen($content) > 60) ? substr($content, 0, 60) . '...' : $content; 
                            ?>
                        </td>
                        <td>
                            <a href="print_notice.php?id=<?php echo $note['id']; ?>" target="_blank" class="btn btn-secondary" style="padding: 6px 10px; font-size: 12px; width: auto;"><i class="fas fa-print"></i> Print</a>
                            
                            <a href="notices.php?edit_id=<?php echo $note['id']; ?>" class="btn" style="background-color: var(--warning-color); padding: 6px 10px; font-size: 12px; width: auto;"><i class="fas fa-edit"></i> Edit</a>
                            
                            <form action="backend/notice_actions.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this notice?');" style="display:inline;">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?php echo $note['id']; ?>">
                                <button type="submit" class="btn btn-danger" style="padding: 6px 10px; font-size: 12px; width: auto;"><i class="fas fa-trash"></i> Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" style="text-align: center;">No notices found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once 'includes/footer.php'; ?>
