<?php
require 'config/database.php';
$stmt = $pdo->query("SELECT * FROM admin");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
print_r($rows);

$pwd = 'admin123';
if(count($rows) > 0) {
    echo "Verification result: ";
    var_dump(password_verify($pwd, $rows[0]['password_hash']));
} else {
    echo "No admin found. Inserting one...\n";
    $hash = password_hash($pwd, PASSWORD_BCRYPT);
    $pdo->exec("INSERT INTO admin (username, password_hash) VALUES ('admin', '$hash')");
    echo "Inserted admin. Run again.\n";
}
?>
