<link rel="stylesheet" href="../style/style1.css">
<?php
  include "../connect.php";
  
  session_start();

  $stmt = $pdo->prepare("SELECT * FROM jq_users WHERE username = ? AND password = ?");
  $stmt->bindParam(1, $_POST["username"]);
  $stmt->bindParam(2, $_POST["password"]);
  $stmt->execute();
  $user = $stmt->fetch();

   if (!$user) {
        $stmt = $pdo->prepare("SELECT * FROM jq_admins WHERE username = ? AND password = ?");
        $stmt->bindParam(1, $_POST["username"]);
        $stmt->bindParam(2, $_POST["password"]);  
        $stmt->execute();
        $admin = $stmt->fetch();
   }

  // หาก username และ password ตรงกัน จะมีข้อมูลในตัวแปร $user
  if (!empty($user) ) { 
    // นำข้อมูลผู้ใช้จากฐานข้อมูลเขียนลง session 2 ค่า
    $_SESSION["user_id"] = $user["user_id"];   
    $_SESSION["username"] = $user["username"];
    $_SESSION["fullname"] = $user["fullname"];


     header("Location: ../Homepage.php");
     exit();

  // กรณี username และ password ไม่ตรงกัน
  } else if (!empty($admin)) {
    // นำข้อมูลผู้ใช้จากฐานข้อมูลเขียนลง session 2 ค่า
    $_SESSION["admin_id"] = $admin["admin_id"];   
    $_SESSION["admin_name"] = $admin["username"];
    $_SESSION["admin_fullname"] = $admin["fullname"];
  
    header("Location: ../admin/Admin-Homepage.php");
    exit();
  } else {
    echo '<h2 style="margin-top: 20px; text-align: center;">ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง<br></h2><hr><br>';
    echo '<div class="login-again">';
    echo '    <a href="../Profile-Login.php">'; 
    echo '        <button type="button">เข้าสู่ระบบใหม่อีกครั้ง</button>'; 
    echo '    </a>';
    echo '</div>';
    exit();
}

?>
