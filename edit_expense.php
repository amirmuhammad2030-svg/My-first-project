<?php
require_once 'includes/header.php';

$id = $_GET['id'] ?? 0;

if (!$id) {
    header("Location: expenses.php");
    exit;
}

$expense = [];

try {
    $stmt = $pdo->prepare("SELECT * FROM expenses WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $expense = $stmt->fetch();
} catch (PDOException $e) {
    $_SESSION['error'] = "Error: " . $e->getMessage();
    header("Location: expenses.php");
    exit;
}

if (!$expense) {
    $_SESSION['error'] = "Expense record not found.";
    header("Location: expenses.php");
    exit;
}
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <div class="topbar-title">Edit Expense</div>
    <a href="expenses.php" class="btn btn-secondary" style="width: auto;">Back to List</a>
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
    <h3 style="margin-bottom: 15px;">Update Expense Details</h3>
    <form method="POST" action="backend/expense_actions.php" style="display: flex; gap: 15px; align-items: flex-end; flex-wrap: wrap;">
        <input type="hidden" name="action" value="edit">
        <input type="hidden" name="id" value="<?php echo $expense['id']; ?>">
        
        <div class="form-group" style="margin-bottom: 0; flex: 2;">
            <label>Expense Title / Details</label>
            <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($expense['title']); ?>" required placeholder="e.g. Electricity Bill">
        </div>
        
        <div class="form-group" style="margin-bottom: 0; flex: 1;">
            <label>Category</label>
            <select name="category" class="form-control" required>
                <option value="Utility Bills" <?php echo $expense['category'] == 'Utility Bills' ? 'selected' : ''; ?>>Utility Bills</option>
                <option value="Maintenance" <?php echo $expense['category'] == 'Maintenance' ? 'selected' : ''; ?>>Maintenance & Repairs</option>
                <option value="Stationery" <?php echo $expense['category'] == 'Stationery' ? 'selected' : ''; ?>>Stationery & Office</option>
                <option value="Events" <?php echo $expense['category'] == 'Events' ? 'selected' : ''; ?>>School Events</option>
                <option value="Miscellaneous" <?php echo $expense['category'] == 'Miscellaneous' ? 'selected' : ''; ?>>Miscellaneous</option>
            </select>
        </div>

        <div class="form-group" style="margin-bottom: 0; flex: 1;">
            <label>Amount (Rs)</label>
            <input type="number" step="0.01" name="amount" class="form-control" value="<?php echo htmlspecialchars($expense['amount']); ?>" required>
        </div>

        <div class="form-group" style="margin-bottom: 0; flex: 1;">
            <label>Date</label>
            <input type="date" name="expense_date" class="form-control" value="<?php echo htmlspecialchars($expense['expense_date']); ?>" required>
        </div>
        
        <button type="submit" class="btn" style="width: auto;"><i class="fas fa-save"></i> Update Expense</button>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>
