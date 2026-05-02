<?php
session_start();
if (!isset($_SESSION["admin_id"])) die("Unauthorized access.");
require_once 'config/database.php';

$type = $_GET['type'] ?? 'character';
$student_id = $_GET['id'] ?? 0;
$class_name = $_GET['class'] ?? '';

$allowed_classes = ['kg', 'class1', 'class2', 'class3', 'class4', 'class5', 'class6', 'class7', 'class8', 'class9', 'class10'];
if (!in_array($class_name, $allowed_classes)) die("Invalid class.");

$table_name = "students_" . $class_name;
$stmt = $pdo->prepare("SELECT * FROM $table_name WHERE id = :id");
$stmt->execute([':id' => $student_id]);
$student = $stmt->fetch();

if (!$student) die("Student not found.");

$cert_title = ($type == 'leaving') ? 'SCHOOL LEAVING CERTIFICATE' : 'CHARACTER CERTIFICATE';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $cert_title; ?> - <?php echo htmlspecialchars($student['name']); ?></title>
    <style>
        body { font-family: 'Times New Roman', serif; padding: 40px; color: #333; background: #fdfdfd; }
        .certificate-container {
            border: 10px solid #1e1b4b;
            padding: 40px;
            text-align: center;
            max-width: 800px;
            margin: 0 auto;
            position: relative;
            background: #fff;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        .header h1 { font-size: 36px; color: #1e1b4b; margin: 0 0 10px; text-transform: uppercase; }
        .header h3 { font-size: 20px; color: #555; margin: 0 0 30px; font-weight: normal; }
        .title { font-size: 28px; font-weight: bold; text-decoration: underline; margin-bottom: 40px; letter-spacing: 2px; }
        .content { font-size: 18px; line-height: 2; text-align: justify; margin-bottom: 60px; }
        .content .blank { border-bottom: 1px solid #333; font-weight: bold; padding: 0 10px; }
        .footer { display: flex; justify-content: space-between; margin-top: 80px; }
        .signature { width: 200px; border-top: 1px solid #333; padding-top: 10px; font-weight: bold; }
        @media print {
            body { padding: 0; background: none; }
            .certificate-container { border: 5px solid #1e1b4b; box-shadow: none; margin-top: 20px; }
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">
<div class="no-print" style="text-align: center; margin-bottom: 20px;">
    <button onclick="window.print()" style="padding: 10px 20px; font-size: 16px;">Print Certificate</button>
</div>

<div class="certificate-container">
    <div class="header">
        <img src="assets/img/logo.png" alt="Logo" style="width: 100px; height: 100px; margin-bottom: 15px;">
        <h1>Tameer-e-Millat Children Public School</h1>
        <h3>Affiliated with Board of Intermediate and Secondary Education</h3>
    </div>
    
    <div class="title"><?php echo $cert_title; ?></div>
    
    <div class="content">
        This is to certify that 
        <span class="blank"><?php echo htmlspecialchars($student['name']); ?></span> 
        son/daughter of 
        <span class="blank"><?php echo htmlspecialchars($student['father_name']); ?></span>, 
        bearing Registration Number 
        <span class="blank"><?php echo htmlspecialchars($student['reg_number']); ?></span> 
        and Roll Number 
        <span class="blank"><?php echo htmlspecialchars($student['roll_number']); ?></span>, 
        has been a bonafide student of this institution in Class 
        <span class="blank"><?php echo strtoupper($class_name); ?></span>.

        <?php if ($type == 'leaving'): ?>
            <br><br>He/She has paid all the school dues up to date and is leaving the school on his/her own accord. We wish him/her success in all future endeavors.
        <?php else: ?>
            <br><br>During his/her stay at the school, he/she has shown excellent moral character and good conduct. He/She has been obedient to teachers and cooperative with fellow students. We wish him/her a bright future.
        <?php endif; ?>
    </div>
    
    <div class="footer">
        <div class="signature">Date of Issue<br><br><?php echo date('d F Y'); ?></div>
        <div class="signature">Principal's Signature & Stamp</div>
    </div>
</div>
</body>
</html>
