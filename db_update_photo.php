<?php
require 'config/database.php';
try {
    $classes = ['kg', 'class1', 'class2', 'class3', 'class4', 'class5', 'class6', 'class7', 'class8', 'class9', 'class10'];
    foreach ($classes as $cls) {
        $table = "students_" . $cls;
        // Adding photo column if it doesn't exist
        $pdo->exec("ALTER TABLE $table ADD COLUMN photo VARCHAR(255) DEFAULT 'default.png'");
    }
    echo "Photo column added to all student tables successfully.";
} catch(Exception $e) {
    echo "Error (might already exist): " . $e->getMessage();
}
?>
