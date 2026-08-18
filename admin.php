<?php
session_name('erasmus_session');
session_start();

// EL ESCUDO: Si no estás logueado o tu rol NO es 'admin', te expulso.
if(!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
    <title>Student Library - Admin Panel</title>
    <link href="assets/styles.css?v=6" rel="stylesheet" type="text/css">
</head>
<body>
    <div class="navbar">
        <div class="logo">Student Library <span style="color: #d9534f;">(Admin)</span></div>
        <div class="user-controls">
            <a href="index.php" class="btn-register">Back to Catalog</a>
        </div>
    </div>
    <div style="padding: 50px; text-align: center;">
        <h1 style="color: #d9534f;">Admin Dashboard</h1>
        <p>Welcome to the restricted administration panel.</p>
        <div style="border: 2px dashed #d9534f; padding: 20px; max-width: 600px; margin: 0 auto; background: #fff;">
            <h3>System Status</h3>
            <p>✅ 2-Level Access Control is Active.</p>
            <p><i>(More administrative features coming in Version 2.0)</i></p>
        </div>
    </div>
</body>
</html>