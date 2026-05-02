<?php
require_once 'includes/header.php';

$allowed_classes = ['kg', 'class1', 'class2', 'class3', 'class4', 'class5', 'class6', 'class7', 'class8', 'class9', 'class10'];
$selected_class = $_GET['class'] ?? 'kg';

if (!in_array($selected_class, $allowed_classes)) {
    $selected_class = 'kg';
}

$table_name = "students_" . $selected_class;
$students = [];
try {
    $stmt = $pdo->query("SELECT * FROM $table_name ORDER BY roll_number ASC");
    $students = $stmt->fetchAll();
} catch (PDOException $e) {
    $error = "Error fetching students: " . $e->getMessage();
}
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <div class="topbar-title">Student ID Card Generator</div>
</div>

<p style="color: var(--text-muted); margin-bottom: 20px;">
    Generate professional, printable ID cards for students.
</p>

<div class="card-form" style="max-width: 100%; margin-bottom: 20px;">
    <form method="GET" action="id_cards.php" style="display: flex; gap: 15px; align-items: flex-end;">
        <div class="form-group" style="margin-bottom: 0;">
            <label>Select Class</label>
            <select name="class" class="form-control" style="width: 200px;">
                <?php foreach ($allowed_classes as $cls): ?>
                    <option value="<?php echo $cls; ?>" <?php echo $selected_class == $cls ? 'selected' : ''; ?>><?php echo strtoupper($cls); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn" style="width: auto;"><i class="fas fa-users"></i> Load Students</button>
    </form>
</div>

<div class="data-table-container">
    <table class="data-table">
        <thead>
            <tr>
                <th>Roll No</th>
                <th>Name</th>
                <th>Father's Name</th>
                <th>Registration Date</th>
                <th>Generate ID</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($students) > 0): ?>
                <?php foreach ($students as $student): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($student['roll_number']); ?></td>
                        <td><strong><?php echo htmlspecialchars($student['name']); ?></strong></td>
                        <td><?php echo htmlspecialchars($student['father_name']); ?></td>
                        <td><?php echo date('d M Y', strtotime($student['created_at'])); ?></td>
                        <td>
                            <a href="print_id_card.php?id=<?php echo $student['id']; ?>&class=<?php echo $selected_class; ?>" target="_blank" class="btn btn-secondary" style="width: auto; padding: 6px 12px; font-size: 12px; background-color: var(--primary-color); border: none; color: white;"><i class="fas fa-id-badge"></i> Print ID Card</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="text-align: center;">No students found in this class.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once 'includes/footer.php'; ?>
