<?php
require_once 'includes/header.php';

$staff_members = [];
try {
    $stmt = $pdo->query("SELECT * FROM staff ORDER BY id DESC");
    $staff_members = $stmt->fetchAll();
} catch (PDOException $e) {
    $error = "Error fetching staff: " . $e->getMessage();
}
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <div class="topbar-title">Staff Members</div>
    <div>
        <a href="salary.php" class="btn btn-secondary" style="width: auto; margin-right: 10px;"><i class="fas fa-money-check-alt"></i> Manage Salaries</a>
        <a href="add_staff.php" class="btn" style="width: auto;"><i class="fas fa-plus"></i> Add New Staff</a>
    </div>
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
if(isset($error)){
    echo '<div class="alert alert-danger">' . $error . '</div>';
}
?>

<div class="data-table-container">
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Father's Name</th>
                <th>Mobile</th>
                <th>CNIC</th>
                <th>Qualification</th>
                <th>Salary (Rs)</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($staff_members) > 0): ?>
                <?php foreach ($staff_members as $staff): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($staff['id']); ?></td>
                        <td><?php echo htmlspecialchars($staff['name']); ?></td>
                        <td><?php echo htmlspecialchars($staff['father_name']); ?></td>
                        <td><?php echo htmlspecialchars($staff['mobile']); ?></td>
                        <td><?php echo htmlspecialchars($staff['cnic']); ?></td>
                        <td><?php echo htmlspecialchars($staff['qualification']); ?></td>
                        <td><?php echo number_format($staff['monthly_salary'], 2); ?></td>
                        <td>
                            <a href="edit_staff.php?id=<?php echo $staff['id']; ?>" class="action-btn btn-edit" title="Edit"><i class="fas fa-edit"></i></a>
                            <form action="backend/staff_actions.php" method="POST" style="display:inline;" onsubmit="return confirm('Delete this staff member?');">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?php echo $staff['id']; ?>">
                                <button type="submit" class="action-btn btn-delete" title="Delete"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8" style="text-align: center;">No staff members found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once 'includes/footer.php'; ?>
