<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
    <title>Student Library - Password Recovery</title>
    <link href="assets/styles.css?v=6" rel="stylesheet" type="text/css">
</head>
<body>
    <div class="navbar">
        <div class="logo">Student Library</div>
        <div class="user-controls">
            <a href="login.php" class="btn-login">Back to Login</a>
        </div>
    </div>

    <div style="padding: 50px; max-width: 500px; margin: 0 auto;">
        <h1 style="color: #2E8B57;">Password Recovery</h1>
        
        <?php
        // ==========================================
        // PASSWORD RECOVERY LOGIC
        // ==========================================
        if(isset($_POST['recover_email'])) {
            require_once 'config/config.php';
            
            // Secure input against SQL Injection
            $safe_email = mysqli_real_escape_string($link, $_POST['recover_email']);
            
            // Check if the user exists in the database
            $sql_check = "SELECT id FROM users WHERE email = '$safe_email'";
            $result = mysqli_query($link, $sql_check);
            
            if(mysqli_num_rows($result) > 0) {
                // Generate a temporary password (for university testing purposes: 12345)
                $temp_password = "12345";
                
                // Update the database with the new temporary password
                $sql_update = "UPDATE users SET pwd = '$temp_password' WHERE email = '$safe_email'";
                mysqli_query($link, $sql_update);
                
                echo "<div class='alert-success'>
                        An email has been sent to your address with instructions.<br><br>
                        <i>(For university testing purposes, your temporary password has been reset to: <b>$temp_password</b>)</i>
                      </div>";
            } else {
                echo "<div class='alert-success' style='color: red; border-color: red; background-color: #ffe6e6;'>
                        Error: We could not find any account with that email address.
                      </div>";
            }
            mysqli_free_result($result);
            mysqli_close($link);
        }
        ?>

        <p>Enter your university email address and we will send you a temporary password.</p>

        <form action="forgot.php" method="post">
            <table style="width: 100%; border-left: 1px dashed #333333; border-bottom: 2px dotted #2E8B57; background-color: white; padding: 25px; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
                <tr>
                    <td align="right" style="padding-bottom: 15px;"><b>Email Address:</b></td>
                    <td style="padding-bottom: 15px;"><input type="text" name="recover_email" required style="padding: 8px; width: 100%;"></td>
                </tr>
                <tr>
                    <td colspan="2" align="center" style="padding-top: 10px;">
                        <input type="submit" value="Reset Password" class="btn-borrow" style="width: auto; padding: 10px 30px;">
                    </td>
                </tr>
            </table>
        </form>
    </div>
</body>
</html>