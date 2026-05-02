<?php
require_once 'includes/header.php';

$id = $_GET['id'] ?? 0;
$class_name = $_GET['class'] ?? '';

if (!$id || !$class_name) {
    header("Location: students.php");
    exit;
}

$table_name = "students_" . $class_name;
$student = [];

try {
    $stmt = $pdo->prepare("SELECT * FROM $table_name WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $student = $stmt->fetch();
} catch (PDOException $e) {
    $_SESSION['error'] = "Error fetching student: " . $e->getMessage();
    header("Location: students.php");
    exit;
}

if (!$student) {
    $_SESSION['error'] = "Student not found.";
    header("Location: students.php");
    exit;
}
?>

<div class="topbar-title" style="margin-bottom: 20px;">Edit Student: <?php echo htmlspecialchars($student['name']); ?></div>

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

<div class="card-form">
    <form action="backend/student_actions.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="action" value="edit">
        <input type="hidden" name="id" value="<?php echo $student['id']; ?>">
        <input type="hidden" name="old_class" value="<?php echo htmlspecialchars($class_name); ?>">
        
        <div class="grid-2">
            <div class="form-group">
                <label for="reg_number">Registration Number</label>
                <input type="text" id="reg_number" name="reg_number" class="form-control" value="<?php echo htmlspecialchars($student['reg_number']); ?>" required readonly>
            </div>
            
            <div class="form-group">
                <label for="class_name">Class</label>
                <select id="class_name" name="class_name" class="form-control" required>
                    <option value="kg" <?php echo $class_name == 'kg' ? 'selected' : ''; ?>>KG</option>
                    <option value="class1" <?php echo $class_name == 'class1' ? 'selected' : ''; ?>>Class 1</option>
                    <option value="class2" <?php echo $class_name == 'class2' ? 'selected' : ''; ?>>Class 2</option>
                    <option value="class3" <?php echo $class_name == 'class3' ? 'selected' : ''; ?>>Class 3</option>
                    <option value="class4" <?php echo $class_name == 'class4' ? 'selected' : ''; ?>>Class 4</option>
                    <option value="class5" <?php echo $class_name == 'class5' ? 'selected' : ''; ?>>Class 5</option>
                    <option value="class6" <?php echo $class_name == 'class6' ? 'selected' : ''; ?>>Class 6</option>
                    <option value="class7" <?php echo $class_name == 'class7' ? 'selected' : ''; ?>>Class 7</option>
                    <option value="class8" <?php echo $class_name == 'class8' ? 'selected' : ''; ?>>Class 8</option>
                    <option value="class9" <?php echo $class_name == 'class9' ? 'selected' : ''; ?>>Class 9</option>
                    <option value="class10" <?php echo $class_name == 'class10' ? 'selected' : ''; ?>>Class 10</option>
                </select>
            </div>

            <div class="form-group">
                <label for="roll_number">Roll Number</label>
                <input type="number" id="roll_number" name="roll_number" class="form-control" value="<?php echo htmlspecialchars($student['roll_number']); ?>" required>
            </div>

            <div class="form-group">
                <label for="name">Student Name</label>
                <input type="text" id="name" name="name" class="form-control" value="<?php echo htmlspecialchars($student['name']); ?>" required>
            </div>

            <div class="form-group">
                <label for="father_name">Father's Name</label>
                <input type="text" id="father_name" name="father_name" class="form-control" value="<?php echo htmlspecialchars($student['father_name']); ?>" required>
            </div>

            <div class="form-group">
                <label for="mobile">Mobile Number</label>
                <input type="text" id="mobile" name="mobile" class="form-control" value="<?php echo htmlspecialchars($student['mobile']); ?>" required>
            </div>

            <div class="form-group">
                <label for="dob">Date of Birth</label>
                <input type="date" id="dob" name="dob" class="form-control" value="<?php echo htmlspecialchars($student['dob']); ?>" required>
            </div>

            <div class="form-group">
                <label for="photo">Update Photo (Leave blank to keep current)</label>
                <input type="file" id="photo" name="photo" class="form-control" accept="image/*">
                <?php if($student['photo']): ?>
                    <small>Current: <?php echo $student['photo']; ?></small>
                <?php endif; ?>
            </div>
        </div>

        <button type="submit" class="btn" style="width: auto; margin-top: 10px;">Update Student Info</button>
        <a href="students.php" class="btn btn-secondary" style="width: auto; margin-top: 10px;">Cancel</a>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>
