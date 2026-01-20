<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AGRO | Register</title>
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
                    Join thousands of farmers and consumers in building
                    a sustainable agricultural future together.
                </p>
            </div>
            <div class="auth-decoration">
                <div class="decoration-circle"></div>
                <div class="decoration-circle"></div>
                <div class="decoration-circle"></div>
            </div>
        </div>

        <!-- RIGHT REGISTRATION PANEL -->
        <div class="auth-right">
            <div class="auth-form-container">
                
                <div class="auth-header">
                    <h2>Create Account 🚜</h2>
                    <p>Fill in your details to get started</p>
                </div>

                <form name="regForm"
                      action="../controllers/register_check.php"
                      method="POST"
                      onsubmit="return validateRegisterForm()">

                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" 
                               id="name"
                               name="name" 
                               placeholder="Enter your full name" 
                               required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" 
                               id="email"
                               name="email" 
                               placeholder="yourmail@example.com" 
                               required>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" 
                                   id="password"
                                   name="password" 
                                   placeholder="••••••••" 
                                   required>
                        </div>

                        <div class="form-group">
                            <label for="confirm_password">Confirm Password</label>
                            <input type="password" 
                                   id="confirm_password"
                                   name="confirm_password" 
                                   placeholder="••••••••" 
                                   required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="role">Account Type</label>
                        <select name="role" id="role">
                            <option value="Consumer">Consumer - Buy fresh produce</option>
                            <option value="Farmer">Farmer - Sell your crops</option>
                            <option value="Admin">Admin - Manage platform</option>
                        </select>
                    </div>

                    <button type="submit" name="submit" class="btn-primary">
                        Create Account
                    </button>
                </form>

                <div class="form-footer">
                    Already have an account?
                    <a href="login.php" class="link-primary">Login here</a>
                </div>

            </div>
        </div>

    </div>
</div>

</body>
</html>