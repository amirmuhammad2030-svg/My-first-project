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
    <div class="topbar-title">Students List</div>
    <a href="add_student.php" class="btn" style="width: auto;"><i class="fas fa-plus"></i> Add New Student</a>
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
    <form method="GET" action="students.php" style="display: flex; gap: 10px; align-items: flex-end;">
        <div class="form-group" style="margin-bottom: 0;">
            <label for="class">Select Class</label>
            <select name="class" id="class" class="form-control" style="width: 200px;">
                <option value="kg" <?php echo $selected_class == 'kg' ? 'selected' : ''; ?>>KG</option>
                <option value="class1" <?php echo $selected_class == 'class1' ? 'selected' : ''; ?>>Class 1</option>
                <option value="class2" <?php echo $selected_class == 'class2' ? 'selected' : ''; ?>>Class 2</option>
                <option value="class3" <?php echo $selected_class == 'class3' ? 'selected' : ''; ?>>Class 3</option>
                <option value="class4" <?php echo $selected_class == 'class4' ? 'selected' : ''; ?>>Class 4</option>
                <option value="class5" <?php echo $selected_class == 'class5' ? 'selected' : ''; ?>>Class 5</option>
                <option value="class6" <?php echo $selected_class == 'class6' ? 'selected' : ''; ?>>Class 6</option>
                <option value="class7" <?php echo $selected_class == 'class7' ? 'selected' : ''; ?>>Class 7</option>
                <option value="class8" <?php echo $selected_class == 'class8' ? 'selected' : ''; ?>>Class 8</option>
                <option value="class9" <?php echo $selected_class == 'class9' ? 'selected' : ''; ?>>Class 9</option>
                <option value="class10" <?php echo $selected_class == 'class10' ? 'selected' : ''; ?>>Class 10</option>
            </select>
        </div>
        <button type="submit" class="btn" style="width: auto;">View</button>
    </form>
</div>

<div class="data-table-container">
    <table class="data-table">
        <thead>
            <tr>
                <th>Photo</th>
                <th>Roll No</th>
                <th>Reg No</th>
                <th>Name</th>
                <th>Father's Name</th>
                <th>Mobile</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($students) > 0): ?>
                <?php foreach ($students as $student): ?>
                    <tr>
                        <td>
                            <img src="assets/uploads/students/<?php echo $student['photo'] ?: 'default.png'; ?>" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover; border: 1px solid #ddd;">
                        </td>
                        <td><?php echo htmlspecialchars($student['roll_number']); ?></td>
                        <td><?php echo htmlspecialchars($student['reg_number']); ?></td>
                        <td><?php echo htmlspecialchars($student['name']); ?></td>
                        <td><?php echo htmlspecialchars($student['father_name']); ?></td>
                        <td><?php echo htmlspecialchars($student['mobile']); ?></td>
                        <td>
                            <a href="edit_student.php?id=<?php echo $student['id']; ?>&class=<?php echo $selected_class; ?>" class="action-btn btn-edit" title="Edit"><i class="fas fa-edit"></i></a>
                            <form action="backend/student_actions.php" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this student?');">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?php echo $student['id']; ?>">
                                <input type="hidden" name="class_name" value="<?php echo htmlspecialchars($selected_class); ?>">
                                <button type="submit" class="action-btn btn-delete" title="Delete"><i class="fas fa-trash"></i></button>
                            </form>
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
