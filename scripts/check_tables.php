<?php
require_once('../config/db.php');
$stmt = $pdo->query("SHOW TABLES");
while ($table = $stmt->fetch(PDO::FETCH_COLUMN)) {
    echo $table . "\n";
}
?>
