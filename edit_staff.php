<?php
require_once 'includes/header.php';

$id = $_GET['id'] ?? 0;

if (!$id) {
    header("Location: staff.php");
    exit;
}

$staff = [];

try {
    $stmt = $pdo->prepare("SELECT * FROM staff WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $staff = $stmt->fetch();
} catch (PDOException $e) {
    $_SESSION['error'] = "Error fetching staff: " . $e->getMessage();
    header("Location: staff.php");
    exit;
}

if (!$staff) {
    $_SESSION['error'] = "Staff member not found.";
    header("Location: staff.php");
    exit;
}
?>

<div class="topbar-title" style="margin-bottom: 20px;">Edit Staff: <?php echo htmlspecialchars($staff['name']); ?></div>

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
    <form action="backend/staff_actions.php" method="POST">
        <input type="hidden" name="action" value="edit">
        <input type="hidden" name="id" value="<?php echo $staff['id']; ?>">
        
        <div class="grid-2">
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" class="form-control" value="<?php echo htmlspecialchars($staff['name']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="father_name">Father's Name</label>
                <input type="text" id="father_name" name="father_name" class="form-control" value="<?php echo htmlspecialchars($staff['father_name']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="mobile">Mobile Number</label>
                <input type="text" id="mobile" name="mobile" class="form-control" value="<?php echo htmlspecialchars($staff['mobile']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="cnic">CNIC Number</label>
                <input type="text" id="cnic" name="cnic" class="form-control" value="<?php echo htmlspecialchars($staff['cnic']); ?>" required placeholder="e.g. 12345-1234567-1">
            </div>
            
            <div class="form-group">
                <label for="qualification">Highest Qualification</label>
                <input type="text" id="qualification" name="qualification" class="form-control" value="<?php echo htmlspecialchars($staff['qualification']); ?>" required placeholder="e.g. MA B.Ed">
            </div>
            
            <div class="form-group">
                <label for="designation">Designation</label>
                <input type="text" id="designation" name="designation" class="form-control" value="<?php echo htmlspecialchars($staff['designation']); ?>" required placeholder="e.g. Senior Teacher">
            </div>
            
            <div class="form-group">
                <label for="monthly_salary">Monthly Salary (Rs)</label>
                <input type="number" step="0.01" id="monthly_salary" name="monthly_salary" class="form-control" value="<?php echo htmlspecialchars($staff['monthly_salary']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="joining_date">Joining Date</label>
                <input type="date" id="joining_date" name="joining_date" class="form-control" value="<?php echo htmlspecialchars($staff['joining_date']); ?>" required>
            </div>
        </div>

        <button type="submit" class="btn" style="width: auto; margin-top: 10px;">Update Staff Member</button>
        <a href="staff.php" class="btn btn-secondary" style="width: auto; margin-top: 10px;">Cancel</a>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>
