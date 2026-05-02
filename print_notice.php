<?php
session_start();
if (!isset($_SESSION["admin_id"])) die("Unauthorized access.");
require_once 'config/database.php';

$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM notices WHERE id = :id");
$stmt->execute([':id' => $id]);
$notice = $stmt->fetch();

if (!$notice) die("Notice not found.");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Print Notice - <?php echo htmlspecialchars($notice['title']); ?></title>
    <style>
        body { font-family: Arial, sans-serif; padding: 40px; color: #000; background: #fff; }
        .notice-container {
            border: 2px solid #000;
            padding: 40px;
            max-width: 800px;
            margin: 0 auto;
            position: relative;
        }
        .header { text-align: center; border-bottom: 3px double #000; padding-bottom: 20px; margin-bottom: 30px; }
        .header h1 { font-size: 32px; margin: 0 0 10px; text-transform: uppercase; }
        .header h2 { font-size: 24px; margin: 0; font-weight: normal; letter-spacing: 5px; }
        .meta { display: flex; justify-content: space-between; margin-bottom: 40px; font-weight: bold; font-size: 18px; }
        .title { text-align: center; font-size: 26px; font-weight: bold; text-decoration: underline; margin-bottom: 30px; }
        .content { font-size: 20px; line-height: 1.8; text-align: justify; margin-bottom: 80px; white-space: pre-wrap; }
        .footer { display: flex; justify-content: flex-end; margin-top: 50px; }
        .signature { width: 250px; text-align: center; border-top: 1px solid #000; padding-top: 10px; font-size: 18px; font-weight: bold; }
        @media print {
            body { padding: 0; }
            .notice-container { border: none; padding: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">

<div class="no-print" style="text-align: center; margin-bottom: 20px;">
    <button onclick="window.print()" style="padding: 10px 20px; font-size: 16px;">Print Notice</button>
</div>

<div class="notice-container">
    <div class="header">
        <h1>Tameer-e-Millat Children Public School</h1>
        <h2>OFFICIAL NOTICE</h2>
    </div>
    
    <div class="meta">
        <div>Ref No: TMCPS/N/<?php echo $notice['id'] . '/' . date('Y', strtotime($notice['date_posted'])); ?></div>
        <div>Date: <?php echo date('d F Y', strtotime($notice['date_posted'])); ?></div>
    </div>
    
    <div class="title"><?php echo htmlspecialchars($notice['title']); ?></div>
    
    <div class="content"><?php echo htmlspecialchars($notice['content']); ?></div>
    
    <div class="footer">
        <div class="signature">Principal / Administration<br>TMCPS</div>
    </div>
</div>

</body>
</html>
