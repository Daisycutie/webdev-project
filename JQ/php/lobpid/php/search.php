<?php
include "connect.php";

$stmt = $pdo->prepare("SELECT * FROM jq_restaurants");
$stmt->execute();

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "<pre>";
    print_r($row);
    echo "</pre>";
}
?>
