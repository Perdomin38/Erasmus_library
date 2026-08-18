<?php
session_name('erasmus_session');
session_start();

// Destroy all session variables and the session itself
session_unset();
session_destroy();
?>

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
    <title>Student Library - Logging out...</title>
    <meta http-equiv="refresh" content="2;url=login.php">
    <link href="assets/styles.css?v=6" rel="stylesheet" type="text/css">
</head>
<body>
    <div style="padding: 50px; text-align: center; font-family: Arial, sans-serif;">
        <h2 style="color: #2E8B57;">You have been logged out successfully.</h2>
        <p style="color: #555;">Redirecting to login page...</p>
    </div>
</body>
</html>