<link rel="stylesheet" href="../style/style1.css">
<?php
	session_start();

    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );

	session_destroy(); // ทำลาย session
?>
<div id="logout-succ">
    <span><h2>ออกจากระบบสำเร็จ</h2></span> <hr><br>
    <div class="logout-success">
        <a href="../Profile-Login.php">
            <button type="button">กดเพื่อเข้าสู่ระบบอีกครั้ง</button>
        </a>
    </div>
</div>

