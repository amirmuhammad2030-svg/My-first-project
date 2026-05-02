<?php
require_once 'includes/header.php';

$expenses = [];
$current_month_total = 0;
try {
    // Fetch all expenses
    $stmt = $pdo->query("SELECT * FROM expenses ORDER BY expense_date DESC");
    $expenses = $stmt->fetchAll();

    // Fetch total for current month
    $stmt_tot = $pdo->query("SELECT SUM(amount) FROM expenses WHERE MONTH(expense_date) = MONTH(CURDATE()) AND YEAR(expense_date) = YEAR(CURDATE())");
    $current_month_total = $stmt_tot->fetchColumn() ?: 0;
} catch (PDOException $e) {
    $error = "Error: " . $e->getMessage();
}
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <div class="topbar-title">School Expenses</div>
    <div style="font-size: 18px; font-weight: bold; color: var(--danger-color);">
        This Month: Rs. <?php echo number_format($current_month_total, 2); ?>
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
?>

<div class="card-form" style="max-width: 100%; margin-bottom: 20px;">
    <h3 style="margin-bottom: 15px;">Add New Expense</h3>
    <form method="POST" action="backend/expense_actions.php" style="display: flex; gap: 15px; align-items: flex-end; flex-wrap: wrap;">
        <input type="hidden" name="action" value="add">
        
        <div class="form-group" style="margin-bottom: 0; flex: 2;">
            <label>Expense Title / Details</label>
            <input type="text" name="title" class="form-control" required placeholder="e.g. Electricity Bill">
        </div>
        
        <div class="form-group" style="margin-bottom: 0; flex: 1;">
            <label>Category</label>
            <select name="category" class="form-control" required>
                <option value="Utility Bills">Utility Bills</option>
                <option value="Maintenance">Maintenance & Repairs</option>
                <option value="Stationery">Stationery & Office</option>
                <option value="Events">School Events</option>
                <option value="Miscellaneous">Miscellaneous</option>
            </select>
        </div>

        <div class="form-group" style="margin-bottom: 0; flex: 1;">
            <label>Amount (Rs)</label>
            <input type="number" step="0.01" name="amount" class="form-control" required>
        </div>

        <div class="form-group" style="margin-bottom: 0; flex: 1;">
            <label>Date</label>
            <input type="date" name="expense_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
        </div>
        
        <button type="submit" class="btn" style="width: auto;"><i class="fas fa-plus"></i> Add Expense</button>
    </form>
</div>

<div class="data-table-container">
    <table class="data-table">
        <thead>
            <tr>
                <th>Date</th>
                <th>Title</th>
                <th>Category</th>
                <th>Amount (Rs)</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($expenses) > 0): ?>
                <?php foreach ($expenses as $exp): ?>
                    <tr>
                        <td><?php echo date('d M Y', strtotime($exp['expense_date'])); ?></td>
                        <td><?php echo htmlspecialchars($exp['title']); ?></td>
                        <td><span class="badge badge-warning"><?php echo htmlspecialchars($exp['category']); ?></span></td>
                        <td><strong><?php echo number_format($exp['amount'], 2); ?></strong></td>
                        <td>
                            <a href="edit_expense.php?id=<?php echo $exp['id']; ?>" class="btn btn-edit" style="padding: 6px 10px; font-size: 12px; width: auto; background-color: var(--primary-color); margin-right: 5px;"><i class="fas fa-edit"></i></a>
                            <form action="backend/expense_actions.php" method="POST" onsubmit="return confirm('Delete this expense?');" style="display:inline;">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?php echo $exp['id']; ?>">
                                <button type="submit" class="btn btn-danger" style="padding: 6px 10px; font-size: 12px; width: auto;"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="text-align: center;">No expenses recorded yet.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once 'includes/footer.php'; ?>
