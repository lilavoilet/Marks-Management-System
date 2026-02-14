<?php
include 'config.php';

$error = "";
$success = "";

// Allow registration only if no users exist, otherwise only admin can register
$allow_registration = false;
$res = $conn->query("SELECT COUNT(*) as c FROM users");
if($res){
    $count = $res->fetch_assoc()['c'];
    if((int)$count === 0){
        $allow_registration = true; // allow initial admin creation
    }
}

// If registration is not allowed and user is not an admin, prevent form submission
// but still allow the page to load
$can_register = $allow_registration || (isset($_SESSION['user']) && $_SESSION['role'] === 'admin');

// Registration handling
if(isset($_POST['submit'])){
    // Only process registration if allowed
    if(!$can_register){
        $error = "Registration is currently closed. Only administrators can register new users.";
    } else {
        $username = trim($_POST['username']);
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];
        $role = $_POST['role'];

        // Validation
        if(strlen($username) < 3){
            $error = "Username must be at least 3 characters long.";
        } elseif(strlen($password) > 8){
            $error = "Password must not exceed 8 characters.";
        } elseif($password !== $confirm_password){
            $error = "Passwords do not match.";
        } elseif(!preg_match("/^(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*#?&]).{1,8}$/", $password)){
            $error = "Password must contain a letter, number, and special character (@$!%*#?&).";
        } else {
            // Check if username already exists
            $stmt = $conn->prepare("SELECT id FROM users WHERE username=?");
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();

            if($result->num_rows > 0){
                $error = "Username already exists. Please choose another.";
            } else {
                $hashed = password_hash($password, PASSWORD_DEFAULT);

                $stmt = $conn->prepare("INSERT INTO users (username,password,role) VALUES (?,?,?)");
                $stmt->bind_param("sss",$username,$hashed,$role);
                if($stmt->execute()){
                    $success = "User registered successfully! Redirecting to login...";
                    header("refresh:2; url=login.php");
                } else {
                    $error = "Registration failed. Please try again.";
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - PHIPT Marks Management System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Brand Colors */
        :root {
            --oxford-blue: #002147;
            --vivid-cyan: #00D9FF;
            --golden-yellow: #FFD700;
            --pure-white: #FFFFFF;
            --jet-black: #1a1a1a;
            --light-gray: #f5f5f5;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, var(--oxford-blue) 0%, #003d6b 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            color: var(--jet-black);
        }

        /* ==================== HEADER ==================== */
        header {
            background-color: rgba(0, 33, 71, 0.95);
            color: var(--pure-white);
            padding: 1rem 0;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        }

        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: bold;
            letter-spacing: 2px;
            color: var(--golden-yellow);
            text-decoration: none;
        }

        .header-links a {
            color: var(--pure-white);
            text-decoration: none;
            margin-left: 2rem;
            font-size: 0.95rem;
            transition: color 0.3s ease;
        }

        .header-links a:hover {
            color: var(--vivid-cyan);
        }

        /* ==================== MAIN CONTENT ==================== */
        .register-container {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 2rem;
        }

        .register-wrapper {
            background: var(--pure-white);
            border-radius: 12px;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 500px;
            padding: 3rem;
            animation: slideUp 0.5s ease;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .register-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .register-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.1));
        }

        .register-header h1 {
            color: var(--oxford-blue);
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .register-header p {
            color: #666;
            font-size: 0.95rem;
        }

        /* ==================== FORM ==================== */
        .register-form {
            width: 100%;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--oxford-blue);
            font-weight: 600;
            font-size: 0.95rem;
        }

        .form-group input[type="text"],
        .form-group input[type="email"],
        .form-group input[type="password"],
        .form-group select {
            width: 100%;
            padding: 0.9rem 1rem;
            border: 2px solid #ddd;
            border-radius: 6px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background-color: var(--light-gray);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .form-group input[type="text"]:focus,
        .form-group input[type="email"]:focus,
        .form-group input[type="password"]:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--vivid-cyan);
            background-color: var(--pure-white);
            box-shadow: 0 0 0 3px rgba(0, 217, 255, 0.1);
        }

        .form-group input::placeholder {
            color: #999;
        }

        .form-group select {
            cursor: pointer;
        }

        .password-requirements {
            background-color: #f0f0f0;
            border-left: 4px solid var(--vivid-cyan);
            padding: 1rem;
            border-radius: 4px;
            font-size: 0.85rem;
            color: #666;
            margin-bottom: 1.5rem;
        }

        .password-requirements h4 {
            color: var(--oxford-blue);
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }

        .password-requirements ul {
            list-style: none;
            padding-left: 1rem;
        }

        .password-requirements li {
            margin-bottom: 0.3rem;
        }

        .password-requirements li::before {
            content: '✓ ';
            color: var(--vivid-cyan);
            font-weight: bold;
            margin-right: 0.5rem;
        }

        /* ==================== ERROR & SUCCESS MESSAGES ==================== */
        .alert {
            padding: 1rem;
            border-radius: 6px;
            margin-bottom: 1.5rem;
            font-weight: 500;
            border-left: 4px solid;
        }

        .alert-error {
            background-color: #fee;
            color: #c33;
            border-color: #c33;
        }

        .alert-success {
            background-color: #efe;
            color: #3c3;
            border-color: #3c3;
        }

        /* ==================== BUTTONS ==================== */
        .button-group {
            display: flex;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .register-btn {
            flex: 1;
            padding: 1rem;
            background: linear-gradient(135deg, var(--oxford-blue) 0%, #003d6b 100%);
            color: var(--pure-white);
            border: none;
            border-radius: 6px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .register-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 33, 71, 0.3);
        }

        .register-btn:active {
            transform: translateY(0);
        }

        .reset-btn {
            flex: 1;
            padding: 1rem;
            background-color: #f0f0f0;
            color: var(--oxford-blue);
            border: 2px solid #ddd;
            border-radius: 6px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .reset-btn:hover {
            background-color: #e0e0e0;
            border-color: var(--vivid-cyan);
        }

        /* ==================== LOGIN LINK ==================== */
        .login-section {
            text-align: center;
            color: var(--jet-black);
            font-size: 0.95rem;
            margin-top: 1rem;
        }

        .login-section a {
            color: var(--vivid-cyan);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .login-section a:hover {
            color: var(--oxford-blue);
            text-decoration: underline;
        }

        /* ==================== FOOTER ==================== */
        footer {
            background-color: rgba(0, 33, 71, 0.95);
            color: var(--pure-white);
            padding: 2rem;
            text-align: center;
            font-size: 0.85rem;
            margin-top: auto;
            border-top: 1px solid rgba(0, 217, 255, 0.2);
        }

        footer a {
            color: var(--vivid-cyan);
            text-decoration: none;
        }

        footer a:hover {
            text-decoration: underline;
        }

        footer p {
            opacity: 0.8;
        }

        /* ==================== RESPONSIVE DESIGN ==================== */
        @media (max-width: 600px) {
            .register-wrapper {
                padding: 2rem;
                border-radius: 8px;
            }

            .register-header h1 {
                font-size: 1.5rem;
            }

            .register-icon {
                font-size: 2.5rem;
            }

            .password-requirements {
                font-size: 0.8rem;
                padding: 0.8rem;
            }

            .button-group {
                flex-direction: column;
            }

            .header-links {
                display: none;
            }
        }

        @media (max-width: 400px) {
            .register-container {
                padding: 1rem;
            }

            .register-wrapper {
                padding: 1.5rem;
                max-width: 100%;
            }

            .register-header h1 {
                font-size: 1.3rem;
            }

            .register-header p {
                font-size: 0.85rem;
            }
        }
    </style>
</head>
<body>
    <!-- HEADER -->
    <header>
        <div class="header-content">
            <a href="index.php" class="logo">PHIPT</a>
            <div class="header-links">
                <a href="index.php">Home</a>
                <a href="index.php#about">About</a>
                <a href="index.php#features">Features</a>
            </div>
        </div>
    </header>

    <!-- REGISTER CONTAINER -->
    <div class="register-container">
        <div class="register-wrapper">
            <!-- Register Header -->
            <div class="register-header">
                <div class="register-icon"><img src="image.jpg" alt="logo" ></div>
                <h1>Create Account</h1>
                <p>Register a new user for PHIPT</p>
            </div>

            <!-- Error Message -->
            <?php if($error): ?>
                <div class="alert alert-error">
                    ⚠️ <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if($success): ?>
                <div class="alert alert-success">
                    ✓ <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>

            <!-- Registration Not Allowed Message -->
            <?php if(!$can_register): ?>
                <div class="alert alert-error">
                    ⚠️ Registration is currently closed. Only administrators can create new accounts. Please contact an administrator or <a href="login.php" style="color: inherit; font-weight: bold;">Sign in</a> if you are authorized.
                </div>
            <?php endif; ?>

            <!-- Password Requirements Info -->
            <div class="password-requirements">
                <h4>Password Requirements:</h4>
                <ul>
                    <li>Maximum 8 characters</li>
                    <li>At least one letter (A-Z, a-z)</li>
                    <li>At least one number (0-9)</li>
                    <li>At least one special character (@$!%*#?&)</li>
                </ul>
            </div>

            <!-- Register Form -->
            <form class="register-form" method="POST" action="register.php" <?php if(!$can_register) echo 'style="opacity: 0.6; pointer-events: none;"'; ?>>
                <h2>Register</h2>
                <div class="form-group">
                    <label for="username">Username</label>
                    <input 
                        type="text" 
                        id="username" 
                        name="username" 
                        placeholder="Enter username (min. 3 characters)" 
                        required
                        minlength="3"
                        autofocus
                        <?php if(!$can_register) echo 'disabled'; ?>
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        placeholder="Enter password" 
                        required
                        maxlength="8"
                        pattern="^(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*#?&]).{1,8}$"
                        title="Password must contain a letter, number, and special character (@$!%*#?&), and be max 8 characters"
                        <?php if(!$can_register) echo 'disabled'; ?>
                    >
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <input 
                        type="password" 
                        id="confirm_password" 
                        name="confirm_password" 
                        placeholder="Confirm password" 
                        required
                        maxlength="8"
                        <?php if(!$can_register) echo 'disabled'; ?>
                    >
                </div>

                <div class="form-group">
                    <label for="role">User Role</label>
                    <select id="role" name="role" required <?php if(!$can_register) echo 'disabled'; ?>>
                        <option value="">-- Select Role --</option>
                        <option value="admin">Administrator</option>
                        <option value="lecturer">Lecturer</option>
                    </select>
                </div>

                <div class="button-group">
                    <button type="submit" name="submit" class="register-btn" <?php if(!$can_register) echo 'disabled'; ?>>Register</button>
                    <button type="reset" class="reset-btn" <?php if(!$can_register) echo 'disabled'; ?>>Clear</button>
                </div>
            </form>

            <!-- Login Link -->
            <div class="login-section">
                <p>Already have an account? <a href="login.php">Sign in here</a></p>
            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <footer>
        <p>&copy; 2024 PHIPT School Marks Management System. All rights reserved. | <a href="#">Privacy Policy</a></p>
    </footer>
</body>
</html>