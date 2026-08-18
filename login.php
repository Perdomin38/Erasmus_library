<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
    <title>Erasmus Library - Login</title>
    <link href="assets/styles.css?v=6" rel="stylesheet" type="text/css">
    <script>
        // --- FRONTEND VALIDATION (Sin restricciones) ---
        function validateForm() {
            var email = document.getElementById('email').value;
            var pass = document.getElementById('password').value;
            
            if (email == "" || pass == "") {
                window.alert("Error: Please enter both Email and Password before logging in.");
                return false; 
            }
            return true;
        }
    </script>
</head>
<body>
    <div class="navbar">
        <div class="logo">Erasmus Student Library</div>
        <div class="user-controls">
            <a href="index.php" class="btn-register">Back to Catalog</a>
        </div>
    </div>

    <div style="padding: 50px; max-width: 500px; margin: 0 auto;">
        
        <h1 style="color: #2E8B57;">Welcome Back</h1>
        <p>Please log in to borrow items or manage the catalog.</p>

        <form action="index.php" method="post" onsubmit="return validateForm()">
            <table style="width: 100%; border-left: 1px dashed #333333; border-bottom: 2px dotted #2E8B57; background-color: white; padding: 25px; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
                <tr>
                    <td align="right" style="padding-bottom: 15px;"><b>Email Address:</b></td>
                    <td style="padding-bottom: 15px;"><input type="email" name="email" id="email" required style="padding: 8px; width: 100%;"></td>
                </tr>
                <tr>
                    <td align="right" style="padding-bottom: 15px;"><b>Password:</b></td>
                    <td style="padding-bottom: 15px;"><input type="password" name="pwd" id="password" required style="padding: 8px; width: 100%;"></td>
                </tr>
                <tr>
                    <td colspan="2" align="center" style="padding-top: 10px;">
                        <input type="submit" value="Login!" class="btn-borrow" style="width: auto; padding: 10px 40px;">
                    </td>
                </tr>
            </table>
        </form>

        <div style="text-align: center; margin-top: 20px;">
            <p><a href="forgot.php" style="color: #555; text-decoration: none;">Forgot your password?</a></p>
            <p>Don't have an account? <a href="register.php" style="color: #2E8B57; font-weight: bold;">Register here!</a></p>
        </div>

    </div>
</body>
</html>