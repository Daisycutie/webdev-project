<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/style1.css">
    <link rel="stylesheet" href="style/stylemobile.css" media="screen and (max-width: 480px)">
    <link rel="stylesheet" href="style/styletablet.css" media="screen and (min-width: 481px)">
    
</head>
<body>
    <?php include "NavBar.php";
    ?>
    <?php
        session_start();
        include 'connect.php';

        $user_username = $_session["username"];
    
        // ตรวจสอบว่าผู้ใช้ล็อกอินหรือยัง
        if (!isset($_SESSION['username'])) {
            header("Location: Profile-Login.php");
            exit();
        }else {
            header("Location: Profile-info.php");
            exit();
        }

    ?>
</body>
</html>
