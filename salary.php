<?php
require_once 'includes/header.php';

$staff_members = [];
try {
    $stmt = $pdo->query("SELECT * FROM staff ORDER BY name ASC");
    $staff_members = $stmt->fetchAll();

    // Get salary records
    $stmt = $pdo->query("
        SELECT s.id, st.name, s.salary_month, s.amount, s.status, s.paid_date 
        FROM salary s
        JOIN staff st ON s.staff_id = st.id
        ORDER BY s.id DESC
    ");
    $salary_records = $stmt->fetchAll();
} catch (PDOException $e) {
    $error = "Error fetching data: " . $e->getMessage();
}
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <div class="topbar-title">Salary Management</div>
    <a href="staff.php" class="btn btn-secondary" style="width: auto;"><i class="fas fa-arrow-left"></i> Back to Staff</a>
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

<div class="card-form" style="max-width: 100%; margin-bottom: 30px;">
    <h3>Pay Salary</h3>
    <form action="backend/salary_actions.php" method="POST" style="margin-top: 15px;">
        <div class="grid-2">
            <div class="form-group">
                <label for="staff_id">Select Staff Member</label>
                <select id="staff_id" name="staff_id" class="form-control" required onchange="updateSalaryField()">
                    <option value="">-- Select Staff --</option>
                    <?php foreach ($staff_members as $staff): ?>
                        <option value="<?php echo $staff['id']; ?>" data-salary="<?php echo $staff['monthly_salary']; ?>">
                            <?php echo htmlspecialchars($staff['name']); ?> (CNIC: <?php echo htmlspecialchars($staff['cnic']); ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="salary_month">Salary Month</label>
                <input type="month" id="salary_month" name="salary_month" class="form-control" value="<?php echo date('Y-m'); ?>" required>
            </div>

            <div class="form-group">
                <label for="amount">Amount (Rs.)</label>
                <input type="number" step="0.01" id="amount" name="amount" class="form-control" required>
            </div>
        </div>
        <button type="submit" class="btn" style="width: auto;">Mark as Paid</button>
    </form>
</div>

<div class="data-table-container">
    <h3>Salary Records</h3>
    <table class="data-table" style="margin-top: 15px;">
        <thead>
            <tr>
                <th>Staff Name</th>
                <th>Month</th>
                <th>Amount (Rs)</th>
                <th>Status</th>
                <th>Paid Date</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($salary_records) > 0): ?>
                <?php foreach ($salary_records as $record): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($record['name']); ?></td>
                        <td><?php echo htmlspecialchars($record['salary_month']); ?></td>
                        <td><?php echo number_format($record['amount'], 2); ?></td>
                        <td><span class="badge badge-success"><?php echo htmlspecialchars($record['status']); ?></span></td>
                        <td><?php echo htmlspecialchars($record['paid_date']); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="text-align: center;">No salary records found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
function updateSalaryField() {
    var select = document.getElementById('staff_id');
    var selectedOption = select.options[select.selectedIndex];
    var salary = selectedOption.getAttribute('data-salary');
    if(salary) {
        document.getElementById('amount').value = salary;
    } else {
        document.getElementById('amount').value = '';
    }
}
</script>

<?php require_once 'includes/footer.php'; ?>
