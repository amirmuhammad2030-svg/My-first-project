<?php
require 'config/database.php';
$hash = password_hash('admin123', PASSWORD_BCRYPT);
$pdo->exec("UPDATE admin SET password_hash = '$hash' WHERE username = 'admin'");
echo "Admin password hash successfully corrected.";
?>
