<?php
include 'config.php';
$error = "";
$success = "";

// Determine whether registration should be allowed (initial setup)
$allow_registration = false;
$res = $conn->query("SELECT COUNT(*) as c FROM users");
if($res){
    $count = (int)$res->fetch_assoc()['c'];
    if($count === 0) $allow_registration = true;
}

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows == 1){
        $user = $result->fetch_assoc();

        if(password_verify($password, $user['password'])){
            $_SESSION['user'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            // Redirect users based on their role
            $role = isset($user['role']) ? $user['role'] : '';
            if($role === 'admin'){
                header("Location: admin_dashboard.php");
                exit();
            } elseif($role === 'lecturer'){
                header("Location: lecturer_dashboard.php");
                exit();
            } else {
                // Fallback for any other roles
                header("Location: dashboard.php");
                exit();
            }
        } else {
            $error = "Invalid password. Please try again.";
        }
    } else {
        $error = "Username not found. Please check and try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PHIPT Marks Management System</title>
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
            --light-blue: #e8f0f7;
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
        .login-container {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 2rem;
        }

        .login-wrapper {
            background: var(--pure-white);
            border-radius: 12px;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 450px;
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

        .login-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .login-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.1));
        }

        .login-header h1 {
            color: var(--oxford-blue);
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .login-header p {
            color: #666;
            font-size: 0.95rem;
        }

        /* ==================== FORM ==================== */
        .login-form {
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
        .form-group input[type="password"] {
            width: 100%;
            padding: 0.9rem 1rem;
            border: 2px solid #ddd;
            border-radius: 6px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background-color: var(--light-gray);
        }

        .form-group input[type="text"]:focus,
        .form-group input[type="password"]:focus {
            outline: none;
            border-color: var(--vivid-cyan);
            background-color: var(--pure-white);
            box-shadow: 0 0 0 3px rgba(0, 217, 255, 0.1);
        }

        .form-group input::placeholder {
            color: #999;
        }

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            font-size: 0.9rem;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .remember-me input[type="checkbox"] {
            cursor: pointer;
            width: 18px;
            height: 18px;
            accent-color: var(--vivid-cyan);
        }

        .remember-me label {
            margin: 0;
            cursor: pointer;
            color: var(--jet-black);
            font-weight: normal;
        }

        .forgot-password {
            color: var(--oxford-blue);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .forgot-password:hover {
            color: var(--vivid-cyan);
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
        .login-btn {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, var(--oxford-blue) 0%, #003d6b 100%);
            color: var(--pure-white);
            border: none;
            border-radius: 6px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 1rem;
        }

        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 33, 71, 0.3);
        }

        .login-btn:active {
            transform: translateY(0);
        }

        /* ==================== DIVIDER ==================== */
        .form-divider {
            display: flex;
            align-items: center;
            margin: 1.5rem 0;
            color: #ccc;
        }

        .form-divider::before,
        .form-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background-color: #ddd;
        }

        .form-divider span {
            padding: 0 1rem;
            color: #999;
            font-size: 0.9rem;
        }

        /* ==================== SIGNUP LINK ==================== */
        .signup-section {
            text-align: center;
            color: var(--jet-black);
            font-size: 0.95rem;
        }

        .signup-section a {
            color: var(--vivid-cyan);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .signup-section a:hover {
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

        footer p {
            opacity: 0.8;
        }

        /* ==================== RESPONSIVE DESIGN ==================== */
        @media (max-width: 600px) {
            .login-wrapper {
                padding: 2rem;
                border-radius: 8px;
            }

            .login-header h1 {
                font-size: 1.5rem;
            }

            .login-icon {
                font-size: 2.5rem;
            }

            .form-options {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.8rem;
            }

            .header-links {
                display: none;
            }
        }

        @media (max-width: 400px) {
            .login-container {
                padding: 1rem;
            }

            .login-wrapper {
                padding: 1.5rem;
                max-width: 100%;
            }

            .login-header h1 {
                font-size: 1.3rem;
            }

            .login-header p {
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

    <!-- LOGIN CONTAINER -->
    <div class="login-container">
        <div class="login-wrapper">
            <!-- Login Header -->
            <div class="login-header">
                <div class="login-icon"><img src="image.jpg" alt="PHIPT Logo"></div>
                <h1>Welcome Back</h1>
                <p>Log in to your PHIPT account</p>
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

            <!-- Login Form -->
            <form class="login-form" method="POST" action="login.php">
                <div class="form-group">
                    <label for="username">Username / Email</label>
                    <input 
                        type="text" 
                        id="username" 
                        name="username" 
                        placeholder="Enter your username or email" 
                        required
                        autofocus
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        placeholder="Enter your password" 
                        required
                    >
                </div>

                <div class="form-options">
                    <div class="remember-me">
                        <input type="checkbox" id="remember" name="remember">
                        <label for="remember">Remember me</label>
                    </div>
                    <a href="#" class="forgot-password">Forgot password?</a>
                </div>

                <button type="submit" class="login-btn">Sign In</button>
            </form>

            <!-- Divider -->
            <div class="form-divider">
                <span>Don't have an account?</span>
            </div>

            <!-- Signup Link -->
            <div class="signup-section">
                <?php if($allow_registration): ?>
                    <p>Don't have an account? <a href="register.php">Register here</a><br>
                       or <a href="index.php">Return to Home</a>
                    </p>
                <?php else: ?>
                    <p>Registration is closed. Please contact an administrator to create an account.<br>
                       <a href="register.php">Register</a>
                    </p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <footer>
        <p>&copy; 2024 PHIPT School Marks Management System. All rights reserved. | <a href="#" style="color: var(--vivid-cyan); text-decoration: none;">Privacy Policy</a></p>
    </footer>
</body>
</html>