<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AGRO | Login</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/auth.css">
    <script src="../js/script.js" defer></script>
</head>
<body>

<div class="auth-wrapper">
    <div class="auth-container">
        
        <!-- LEFT BRAND PANEL -->
        <div class="auth-left">
            <div class="auth-brand">
                <img src="../images/logo.png" alt="AGRO Logo" class="auth-logo">
                <h1 class="brand-name">AGRO</h1>
                <p class="brand-tagline">
                    Connecting farmers and consumers through a smart,
                    reliable and sustainable digital marketplace.
                </p>
            </div>
            <div class="auth-decoration">
                <div class="decoration-circle"></div>
                <div class="decoration-circle"></div>
                <div class="decoration-circle"></div>
            </div>
        </div>

        <!-- RIGHT LOGIN PANEL -->
        <div class="auth-right">
            <div class="auth-form-container">
                
                <div class="auth-header">
                    <h2>Welcome Back 🌱</h2>
                    <p>Enter your credentials to access your account</p>
                </div>

                <?php
                if (isset($_GET['success'])) {
                    echo "<div class='success-msg'>✓ Registration Successful! Please login.</div>";
                }
                if (isset($_GET['error'])) {
                    echo "<div class='error-msg'>✗ Invalid Email or Password</div>";
                }
                ?>

                <form name="loginForm"
                      action="../controllers/login_check.php"
                      method="POST"
                      onsubmit="return validateLoginForm()">

                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" 
                               id="email"
                               name="email" 
                               placeholder="yourmail@example.com" 
                               required>
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" 
                               id="password"
                               name="password" 
                               placeholder="••••••••" 
                               required>
                    </div>

                    <button type="submit" name="login" class="btn-primary">
                        Login to Account
                    </button>
                </form>

                <div class="form-footer">
                    Don't have an account?
                    <a href="register.php" class="link-primary">Create one now</a>
                </div>

            </div>
        </div>

    </div>
</div>

</body>
</html>