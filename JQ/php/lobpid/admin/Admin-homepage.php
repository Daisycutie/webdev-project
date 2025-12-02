<?php
session_start();
include "../connect.php";
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../Profile-Login.php");
    exit();
}

$restaurant_id = $_SESSION['restaurant_id'];

// นับจำนวนคิวในร้านตัวเอง
$stmt = $pdo->prepare("SELECT COUNT(*) FROM jq_queues WHERE restaurant_id = ?");
$stmt->bindParam(1, $restaurant_id);
$stmt->execute();
$total_queues = $stmt->fetch();

// นับจำนวนคิวที่รออยู่
$stmt = $pdo->prepare("SELECT COUNT(*) FROM jq_queues WHERE restaurant_id = ? AND status = 'waiting'");
$stmt->bindParam(1, $restaurant_id);
$stmt->execute();
$waiting_queues = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<link rel="stylesheet" href="style-admin.css">
</head>
<body>
<h2>Welcome, <?= $_SESSION['admin_name'] ?></h2>
<div class="dashboard-cards">
    <div class="card">คิวทั้งหมด: <?= $total_queues ?></div>
    <div class="card">คิวที่รออยู่: <?= $waiting_queues ?></div>
    <div class="card"><a href="manage-queues.php">จัดการคิว</a></div>
    <div class="card"><a href="manage-restaurants.php">จัดการร้าน</a></div>
</div>
</body>
</html>
