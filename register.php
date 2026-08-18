<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
    <title>Student Library - Register</title>
    <link href="assets/styles.css?v=6" rel="stylesheet" type="text/css">
    <script>
        // --- FRONTEND VALIDATION (Sin restricciones de dominio) ---
        function validateRegister() {
            var email = document.getElementById('new_email').value;
            var pass1 = document.getElementById('new_pass1').value;
            var pass2 = document.getElementById('new_pass2').value;
            
            if (email == "" || pass1 == "" || pass2 == "") {
                window.alert("Error: All fields are required.");
                return false;
            }
            
            if (pass1 != pass2) {
                window.alert("Error: Passwords do not match.");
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
        <h1 style="color: #2E8B57;">Join the Erasmus Library</h1>
        
        <?php
        // ==========================================
        // REGISTRATION LOGIC
        // ==========================================
        if(isset($_POST['email']) && isset($_POST['pwd1'])) {
            $new_email = $_POST['email'];
            $new_pass = $_POST['pwd1'];

            // Conexión centralizada a la base de datos
            require_once 'config/config.php';
                
            // Secure inputs against SQL Injection
            $safe_email = mysqli_real_escape_string($link, $new_email);
            $safe_pass = mysqli_real_escape_string($link, $new_pass);
            
            // Check if the email is already registered
            $sql_check = "SELECT id FROM users WHERE email = '$safe_email'";
            $result_check = mysqli_query($link, $sql_check);

            if (mysqli_num_rows($result_check) > 0) {
                echo "<div class='alert-success' style='color: red; border-color: red; background-color: #ffe6e6;'>Error: That email is already registered.</div>";
            } else {
                // Insert new user into database
                $sql_insert = "INSERT INTO users (email, pwd, role) VALUES ('$safe_email', '$safe_pass', 'user')";
                
                if(mysqli_query($link, $sql_insert)) {
                    echo "<div class='alert-success'>Registration successful! You can now log in.</div>";
                } else {
                    echo "<p style='color: red;'>Database error: " . mysqli_error($link) . "</p>";
                }
            }
            mysqli_free_result($result_check); 
            mysqli_close($link);
        }
        ?>

        <p>Please fill out this form to create a new account.</p>

        <form action="register.php" method="post" onsubmit="return validateRegister()">
            <table style="width: 100%; border-left: 1px dashed #333333; border-bottom: 2px dotted #2E8B57; background-color: white; padding: 25px; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
                <tr>
                    <td align="right" style="padding-bottom: 15px;"><b>Email Address:</b></td>
                    <!-- Nota: Cambiado type="text" a type="email" para validación nativa de HTML5 -->
                    <td style="padding-bottom: 15px;"><input type="email" name="email" id="new_email" required style="padding: 8px; width: 100%;"></td>
                </tr>
                <tr>
                    <td align="right" style="padding-bottom: 15px;"><b>Choose Password:</b></td>
                    <td style="padding-bottom: 15px;"><input type="password" name="pwd1" id="new_pass1" required style="padding: 8px; width: 100%;"></td>
                </tr>
                <tr>
                    <td align="right" style="padding-bottom: 15px;"><b>Confirm Password:</b></td>
                    <td style="padding-bottom: 15px;"><input type="password" name="pwd2" id="new_pass2" required style="padding: 8px; width: 100%;"></td>
                </tr>
                <tr>
                    <td colspan="2" align="center" style="padding-top: 10px;">
                        <input type="submit" value="Register Me!" class="btn-borrow" style="width: auto; padding: 10px 30px;">
                    </td>
                </tr>
            </table>
        </form>
        <p style="text-align: center; margin-top: 20px;">Already have an account? <a href="login.php" style="color: #2E8B57; font-weight: bold;">Go to Login</a></p>
    </div>
</body>
</html>