<?php
require_once 'includes/header.php';

$search_query = trim($_GET['q'] ?? '');
$results = [];

if (!empty($search_query)) {
    $allowed_classes = ['kg', 'class1', 'class2', 'class3', 'class4', 'class5', 'class6', 'class7', 'class8', 'class9', 'class10'];
    
    try {
        $queries = [];
        foreach ($allowed_classes as $cls) {
            $table = "students_" . $cls;
            $queries[] = "SELECT id, reg_number, roll_number, name, father_name, mobile, '$cls' as class_name FROM $table WHERE name LIKE :search OR reg_number LIKE :search OR roll_number LIKE :search";
        }
        
        $sql = implode(" UNION ", $queries);
        $stmt = $pdo->prepare($sql);
        
        $search_param = "%$search_query%";
        // Execute the statement with the single parameter bound for all placeholders
        // Wait, PDO requires binding each parameter. 
        // Better to use query or bind array if PDO permits, but named params with UNION might require distinct names or just passing an array for positional (?)
        
        $queries_pos = [];
        foreach ($allowed_classes as $cls) {
            $table = "students_" . $cls;
            $queries_pos[] = "SELECT id, reg_number, roll_number, name, father_name, mobile, photo, '$cls' as class_name FROM $table WHERE name LIKE ? OR reg_number LIKE ? OR roll_number LIKE ?";
        }
        $sql_pos = implode(" UNION ", $queries_pos);
        $stmt_pos = $pdo->prepare($sql_pos);
        
        $params = [];
        foreach ($allowed_classes as $cls) {
            $params[] = $search_param;
            $params[] = $search_param;
            $params[] = $search_param;
        }
        
        $stmt_pos->execute($params);
        $results = $stmt_pos->fetchAll();

    } catch (PDOException $e) {
        $error = "Search error: " . $e->getMessage();
    }
}
?>

<div class="topbar-title" style="margin-bottom: 20px;">Global Student Search</div>

<div class="card-form" style="max-width: 100%; margin-bottom: 20px;">
    <form method="GET" action="search.php" style="display: flex; gap: 15px; align-items: flex-end;">
        <div class="form-group" style="margin-bottom: 0; flex: 1;">
            <label>Search by Name, Roll No, or Reg Number</label>
            <input type="text" name="q" class="form-control" value="<?php echo htmlspecialchars($search_query); ?>" placeholder="Enter keyword..." required>
        </div>
        <button type="submit" class="btn" style="width: auto;"><i class="fas fa-search"></i> Search</button>
    </form>
</div>

<?php if (isset($error)): ?>
    <div class="alert alert-danger"><?php echo $error; ?></div>
<?php endif; ?>

<?php if (!empty($search_query)): ?>
    <div class="data-table-container">
        <h3>Search Results for "<?php echo htmlspecialchars($search_query); ?>"</h3>
        <table class="data-table" style="margin-top: 15px;">
            <thead>
                <tr>
                    <th>Class</th>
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
                <?php if (count($results) > 0): ?>
                    <?php foreach ($results as $student): ?>
                        <tr>
                            <td><span class="badge badge-warning"><?php echo strtoupper($student['class_name']); ?></span></td>
                            <td>
                                <img src="assets/uploads/students/<?php echo $student['photo'] ?: 'default.png'; ?>" style="width: 35px; height: 35px; border-radius: 50%; object-fit: cover; border: 1px solid #ddd;">
                            </td>
                            <td><?php echo htmlspecialchars($student['roll_number']); ?></td>
                            <td><?php echo htmlspecialchars($student['reg_number']); ?></td>
                            <td><?php echo htmlspecialchars($student['name']); ?></td>
                            <td><?php echo htmlspecialchars($student['father_name']); ?></td>
                            <td><?php echo htmlspecialchars($student['mobile']); ?></td>
                            <td>
                                <a href="print_report.php?student_id=<?php echo $student['id']; ?>&class=<?php echo $student['class_name']; ?>" target="_blank" class="btn btn-secondary" style="padding: 6px 10px; font-size: 12px; width: auto;"><i class="fas fa-print"></i> Profile / Report</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align: center;">No students found matching your search.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
