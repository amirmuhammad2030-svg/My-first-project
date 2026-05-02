<?php
require_once 'includes/header.php';

$allowed_classes = ['kg', 'class1', 'class2', 'class3', 'class4', 'class5', 'class6', 'class7', 'class8', 'class9', 'class10'];
$selected_class = $_GET['class'] ?? 'kg';
$fee_month_input = $_GET['fee_month'] ?? date('Y-m');

if (!in_array($selected_class, $allowed_classes)) {
    $selected_class = 'kg';
}

$dateObj = DateTime::createFromFormat('!Y-m', $fee_month_input);
if (!$dateObj) $dateObj = new DateTime();
$monthName = $dateObj->format('F Y');

$table_name = "students_" . $selected_class;
$students = [];
$fee_records = [];
$class_fee = 0;

try {
    // Get class default fee
    $stmt_fee = $pdo->prepare("SELECT monthly_fee FROM fee_structure WHERE class_name = :cls");
    $stmt_fee->execute([':cls' => $selected_class]);
    $class_fee = $stmt_fee->fetchColumn() ?: 1000; // default to 1000 if not found

    // Fetch students
    $stmt = $pdo->query("SELECT * FROM $table_name ORDER BY roll_number ASC");
    $students = $stmt->fetchAll();

    // Fetch fee records for selected month
    $stmt_fees = $pdo->prepare("SELECT student_id, amount, status, paid_date FROM fees WHERE class_name = :cls AND fee_month = :mth");
    $stmt_fees->execute([':cls' => $selected_class, ':mth' => $monthName]);
    while ($row = $stmt_fees->fetch()) {
        $fee_records[$row['student_id']] = $row;
    }

} catch (PDOException $e) {
    $error = "Error fetching data: " . $e->getMessage();
}
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <div class="topbar-title">Fee Management</div>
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

<div class="card-form" style="max-width: 100%; margin-bottom: 20px;">
    <form method="GET" action="fees.php" style="display: flex; gap: 15px; align-items: flex-end;">
        <div class="form-group" style="margin-bottom: 0;">
            <label>Select Class</label>
            <select name="class" class="form-control" style="width: 200px;">
                <?php foreach ($allowed_classes as $cls): ?>
                    <option value="<?php echo $cls; ?>" <?php echo $selected_class == $cls ? 'selected' : ''; ?>><?php echo strtoupper($cls); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group" style="margin-bottom: 0;">
            <label>Fee Month</label>
            <input type="month" name="fee_month" class="form-control" value="<?php echo htmlspecialchars($fee_month_input); ?>" required>
        </div>
        <button type="submit" class="btn" style="width: auto;">Load Students</button>
    </form>
</div>

<div class="data-table-container">
    <h3>Monthly Fee: Rs. <?php echo number_format($class_fee, 2); ?> | Month: <?php echo htmlspecialchars($monthName); ?></h3>
    <table class="data-table" style="margin-top: 15px;">
        <thead>
            <tr>
                <th>Roll No</th>
                <th>Name</th>
                <th>Amount Paid (Rs)</th>
                <th>Status</th>
                <th>Paid Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($students) > 0): ?>
                <?php foreach ($students as $student): 
                    $is_paid = isset($fee_records[$student['id']]) && $fee_records[$student['id']]['status'] == 'Paid';
                    $paid_amount = $is_paid ? $fee_records[$student['id']]['amount'] : $class_fee;
                    $paid_date = $is_paid ? $fee_records[$student['id']]['paid_date'] : '-';
                ?>
                    <tr>
                        <td><?php echo htmlspecialchars($student['roll_number']); ?></td>
                        <td><?php echo htmlspecialchars($student['name']); ?></td>
                        <td>
                            <?php if ($is_paid): ?>
                                <?php echo number_format($paid_amount, 2); ?>
                            <?php else: ?>
                                <form action="backend/fee_actions.php" method="POST" style="display:inline;">
                                    <input type="hidden" name="class_name" value="<?php echo htmlspecialchars($selected_class); ?>">
                                    <input type="hidden" name="fee_month" value="<?php echo htmlspecialchars($fee_month_input); ?>">
                                    <input type="hidden" name="student_id" value="<?php echo $student['id']; ?>">
                                    <input type="hidden" name="action" value="pay">
                                    <input type="number" step="0.01" name="amount" class="form-control" value="<?php echo $class_fee; ?>" style="width: 100px; display:inline-block;" required>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($is_paid): ?>
                                <span class="badge badge-success">Paid</span>
                            <?php else: ?>
                                <span class="badge badge-danger">Pending</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($paid_date); ?></td>
                        <td>
                            <?php if ($is_paid): ?>
                                <form action="backend/fee_actions.php" method="POST" style="display:inline;" onsubmit="return confirm('Mark this as pending?');">
                                    <input type="hidden" name="class_name" value="<?php echo htmlspecialchars($selected_class); ?>">
                                    <input type="hidden" name="fee_month" value="<?php echo htmlspecialchars($fee_month_input); ?>">
                                    <input type="hidden" name="student_id" value="<?php echo $student['id']; ?>">
                                    <input type="hidden" name="action" value="unpay">
                                    <button type="submit" class="btn btn-secondary" style="padding: 6px 12px; font-size: 12px; width: auto;">Mark Pending</button>
                                </form>
                            <?php else: ?>
                                    <button type="submit" class="btn btn-success" style="padding: 6px 12px; font-size: 12px; width: auto; background-color: var(--success-color);">Pay Now</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" style="text-align: center;">No students found in this class.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once 'includes/footer.php'; ?>
