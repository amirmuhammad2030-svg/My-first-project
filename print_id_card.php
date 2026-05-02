<?php
session_start();
if (!isset($_SESSION["admin_id"])) die("Unauthorized access.");
require_once 'config/database.php';

$student_id = $_GET['id'] ?? 0;
$class_name = $_GET['class'] ?? '';

$allowed_classes = ['kg', 'class1', 'class2', 'class3', 'class4', 'class5', 'class6', 'class7', 'class8', 'class9', 'class10'];
if (!in_array($class_name, $allowed_classes)) die("Invalid class.");

$table_name = "students_" . $class_name;
$stmt = $pdo->prepare("SELECT * FROM $table_name WHERE id = :id");
$stmt->execute([':id' => $student_id]);
$student = $stmt->fetch();

if (!$student) die("Student not found.");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ID Card - <?php echo htmlspecialchars($student['name']); ?></title>
    <style>
        body { font-family: Arial, sans-serif; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; background-color: #f0f2f5; }
        
        .id-card-wrapper {
            width: 2.125in; /* Standard CR80 Card Width */
            height: 3.375in; /* Standard CR80 Card Height */
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            overflow: hidden;
            position: relative;
            border: 1px solid #ccc;
        }

        .id-header {
            background: linear-gradient(135deg, #1e1b4b, #4f46e5);
            color: #fff;
            text-align: center;
            padding: 10px 5px;
            font-size: 10px;
            font-weight: bold;
            border-bottom: 3px solid #f59e0b;
        }
        .id-header h1 { margin: 0; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; }

        .photo-placeholder {
            width: 70px;
            height: 80px;
            background: #e2e8f0;
            border: 2px solid #1e1b4b;
            margin: 10px auto;
            border-radius: 5px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 10px;
            color: #94a3b8;
        }

        .student-name {
            text-align: center;
            font-size: 14px;
            font-weight: bold;
            color: #1e1b4b;
            margin: 5px 0 10px;
            text-transform: uppercase;
        }

        .details {
            padding: 0 15px;
            font-size: 10px;
            color: #333;
            line-height: 1.6;
        }
        .details span.label { font-weight: bold; color: #1e1b4b; display: inline-block; width: 45px; }

        .footer {
            position: absolute;
            bottom: 0;
            width: 100%;
            background: #1e1b4b;
            color: #fff;
            text-align: center;
            padding: 5px 0;
            font-size: 8px;
        }

        @media print {
            body { background: none; display: block; padding: 20px; }
            .id-card-wrapper { box-shadow: none; float: left; margin: 10px; border: 1px dashed #ccc; }
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">

<div class="no-print" style="position: absolute; top: 20px; text-align: center; width: 100%;">
    <button onclick="window.print()" style="padding: 10px 20px; font-size: 16px; cursor: pointer;">Print ID Card</button>
</div>

<div class="id-card-wrapper">
    <div class="id-header">
        <img src="assets/img/logo.png" alt="Logo" style="width: 40px; height: 40px; border-radius: 50%; border: 2px solid #fff; margin-bottom: 5px;">
        <h1>Tameer-e-Millat<br>Public School</h1>
    </div>
    
    <div class="photo-placeholder" style="padding: 0; overflow: hidden;">
        <?php if($student['photo'] && $student['photo'] != 'default.png'): ?>
            <img src="assets/uploads/students/<?php echo $student['photo']; ?>" style="width: 100%; height: 100%; object-fit: cover;">
        <?php else: ?>
            <span style="padding: 10px; text-align: center;">Paste Photo</span>
        <?php endif; ?>
    </div>
    
    <div class="student-name">
        <?php echo htmlspecialchars($student['name']); ?>
    </div>
    
    <div class="details">
        <div><span class="label">S/O:</span> <?php echo htmlspecialchars($student['father_name']); ?></div>
        <div><span class="label">Class:</span> <?php echo strtoupper($class_name); ?></div>
        <div><span class="label">Roll No:</span> <?php echo htmlspecialchars($student['roll_number']); ?></div>
        <div><span class="label">Reg No:</span> <?php echo htmlspecialchars($student['reg_number']); ?></div>
        <div><span class="label">DOB:</span> <?php echo date('d-m-Y', strtotime($student['dob'])); ?></div>
    </div>
    
    <div class="footer">
        Student Identity Card
    </div>
</div>

</body>
</html>
