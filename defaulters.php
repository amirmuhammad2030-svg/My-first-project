<?php
require_once 'includes/header.php';

$allowed_classes = ['kg', 'class1', 'class2', 'class3', 'class4', 'class5', 'class6', 'class7', 'class8', 'class9', 'class10'];
$fee_month = $_GET['fee_month'] ?? date('Y-m');

$dateObj = DateTime::createFromFormat('!Y-m', $fee_month);
if (!$dateObj) $dateObj = new DateTime();
$monthName = $dateObj->format('F Y');

$defaulters = [];

try {
    foreach ($allowed_classes as $cls) {
        // Get all students for this class
        $table_name = "students_" . $cls;
        $stmt_students = $pdo->query("SELECT id, roll_number, name, father_name, mobile FROM $table_name");
        $class_students = $stmt_students->fetchAll(PDO::FETCH_ASSOC);

        // Get paid fees for this class and month
        $stmt_fees = $pdo->prepare("SELECT student_id FROM fees WHERE class_name = :cls AND fee_month = :mth AND status = 'Paid'");
        $stmt_fees->execute([':cls' => $cls, ':mth' => $monthName]);
        $paid_student_ids = $stmt_fees->fetchAll(PDO::FETCH_COLUMN);

        // Defaulters = Students NOT IN paid list
        foreach ($class_students as $student) {
            if (!in_array($student['id'], $paid_student_ids)) {
                $student['class_name'] = $cls;
                $defaulters[] = $student;
            }
        }
    }
} catch (PDOException $e) {
    $error = "Error: " . $e->getMessage();
}
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <div class="topbar-title">Fee Defaulters List</div>
</div>

<p style="color: var(--text-muted); margin-bottom: 20px;">
    Automatically identifies students who have <strong>not</strong> paid their fees for the selected month.
</p>

<div class="card-form" style="max-width: 100%; margin-bottom: 20px;">
    <form method="GET" action="defaulters.php" style="display: flex; gap: 15px; align-items: flex-end;">
        <div class="form-group" style="margin-bottom: 0;">
            <label>Select Fee Month</label>
            <input type="month" name="fee_month" class="form-control" value="<?php echo htmlspecialchars($fee_month); ?>" required>
        </div>
        <button type="submit" class="btn" style="width: auto;"><i class="fas fa-search"></i> Find Defaulters</button>
    </form>
</div>

<div class="data-table-container">
    <div style="padding: 15px; background: #fff; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center;">
        <h3 style="color: var(--danger-color); margin: 0;">Total Defaulters: <?php echo count($defaulters); ?></h3>
        <button onclick="window.print()" class="btn btn-secondary" style="width: auto; padding: 6px 12px;"><i class="fas fa-print"></i> Print List</button>
    </div>
    
    <table class="data-table">
        <thead>
            <tr>
                <th>Class</th>
                <th>Roll No</th>
                <th>Name</th>
                <th>Father's Name</th>
                <th>Contact</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($defaulters) > 0): ?>
                <?php foreach ($defaulters as $student): ?>
                    <tr>
                        <td><span class="badge badge-warning"><?php echo strtoupper($student['class_name']); ?></span></td>
                        <td><?php echo htmlspecialchars($student['roll_number']); ?></td>
                        <td><strong><?php echo htmlspecialchars($student['name']); ?></strong></td>
                        <td><?php echo htmlspecialchars($student['father_name']); ?></td>
                        <td><?php echo htmlspecialchars($student['mobile']); ?></td>
                        <td>
                            <a href="fees.php?class=<?php echo $student['class_name']; ?>" class="btn" style="background-color: var(--success-color); padding: 4px 8px; font-size: 12px; width: auto;"><i class="fas fa-money-bill"></i> Collect Fee</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" style="text-align: center; color: var(--success-color); font-weight: bold;">
                        Outstanding! All students have paid their fees for <?php echo $monthName; ?>.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<style>
@media print {
    .sidebar, .topbar, .card-form, .btn { display: none !important; }
    .main-content { margin-left: 0 !important; padding: 0 !important; }
    .data-table-container { box-shadow: none; border: 1px solid #ccc; }
    body { background: #fff; }
}
</style>

<?php require_once 'includes/footer.php'; ?>
