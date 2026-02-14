<?php
include 'config.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

if(!isset($_SESSION['role']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'lecturer')){
    header("Location: dashboard.php");
    exit();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $conn->prepare("SELECT * FROM marks WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if(!$row) {
    header("Location: manage_marks.php");
    exit();
}

$success = "";
$error = "";

function calculateGrade($marks){
    if($marks >= 80){ return ["A",4.0]; }
    elseif($marks >= 70){ return ["B",3.0]; }
    elseif($marks >= 60){ return ["C",2.0]; }
    elseif($marks >= 50){ return ["D",1.0]; }
    else{ return ["F",0.0]; }
}

if(isset($_POST['update'])){
    $marks = (int)$_POST['marks'];
    
    if($marks < 0 || $marks > 100){
        $error = "Marks must be between 0 and 100.";
    } else {
        list($grade,$gpa) = calculateGrade($marks);

        $stmt = $conn->prepare("UPDATE marks SET marks=?, grade=?, gpa=? WHERE id=?");
        $stmt->bind_param("isdi", $marks, $grade, $gpa, $id);
        if($stmt->execute()){
            $success = "Mark updated successfully!";
            // Refresh the data
            $stmt = $conn->prepare("SELECT * FROM marks WHERE id=?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
        } else {
            $error = "Error updating mark. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mark - PHIPT Marks Management System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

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
            background-color: #f0f2f5;
            color: var(--jet-black);
        }

        header {
            background: linear-gradient(135deg, var(--oxford-blue) 0%, #003d6b 100%);
            color: var(--pure-white);
            padding: 1rem 0;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.6rem;
            font-weight: bold;
            letter-spacing: 2px;
            color: var(--golden-yellow);
        }

        .user-section {
            display: flex;
            align-items: center;
            gap: 2rem;
        }

        .back-link {
            color: var(--vivid-cyan);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .back-link:hover {
            color: var(--golden-yellow);
        }

        .main-container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 0 2rem;
        }

        .page-title {
            font-size: 2rem;
            color: var(--oxford-blue);
            margin-bottom: 0.5rem;
            font-weight: 700;
        }

        .page-subtitle {
            color: #666;
            margin-bottom: 2rem;
            font-size: 0.95rem;
        }

        .alert {
            padding: 1rem;
            border-radius: 6px;
            margin-bottom: 1.5rem;
            font-weight: 500;
            border-left: 4px solid;
            display: none;
        }

        .alert.show {
            display: block;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border-color: #28a745;
        }

        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border-color: #f5c6cb;
        }

        .form-card {
            background: var(--pure-white);
            border-radius: 8px;
            padding: 2rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .form-title {
            font-size: 1.3rem;
            color: var(--oxford-blue);
            margin-bottom: 1.5rem;
            font-weight: 700;
        }

        .form-group {
            margin-bottom: 1.5rem;
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: var(--oxford-blue);
            font-size: 0.9rem;
        }

        .form-group input,
        .form-group textarea {
            padding: 0.8rem;
            border: 2px solid #ddd;
            border-radius: 6px;
            font-size: 1rem;
            font-family: inherit;
            transition: all 0.3s ease;
            background-color: var(--light-gray);
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--vivid-cyan);
            background-color: var(--pure-white);
            box-shadow: 0 0 0 3px rgba(0, 217, 255, 0.1);
        }

        .form-group input:disabled {
            background-color: #e8e8e8;
            cursor: not-allowed;
            opacity: 0.7;
        }

        .info-box {
            background-color: var(--light-gray);
            border-left: 4px solid var(--golden-yellow);
            padding: 1rem;
            margin-bottom: 1.5rem;
            border-radius: 4px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5rem;
        }

        .info-label {
            font-weight: 600;
            color: var(--oxford-blue);
        }

        .info-value {
            color: #666;
        }

        .form-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        .btn {
            padding: 0.8rem 1.5rem;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            flex: 1;
            text-align: center;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--oxford-blue) 0%, #003d6b 100%);
            color: var(--pure-white);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 33, 71, 0.3);
        }

        .btn-secondary {
            background-color: var(--light-gray);
            color: var(--jet-black);
            border: 1px solid #ddd;
        }

        .btn-secondary:hover {
            background-color: #e0e0e0;
        }

        footer {
            background-color: var(--oxford-blue);
            color: var(--pure-white);
            text-align: center;
            padding: 2rem;
            margin-top: 3rem;
            font-size: 0.85rem;
            opacity: 0.8;
        }

        @media (max-width: 600px) {
            .main-container {
                padding: 0 1rem;
            }

            .form-buttons {
                flex-direction: column;
            }

            .page-title {
                font-size: 1.5rem;
            }

            .info-row {
                flex-direction: column;
                gap: 0.3rem;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="header-container">
            <div class="logo">PHIPT</div>
            <div class="user-section">
                <a href="manage_marks.php" class="back-link">← Back to Marks</a>
                <span><?php echo htmlspecialchars($_SESSION['user']); ?></span>
                <a href="logout.php" style="color: var(--vivid-cyan); text-decoration: none; font-weight: 600;">Logout</a>
            </div>
        </div>
    </header>

    <div class="main-container">
        <h1 class="page-title">✏️ Edit Mark Record</h1>
        <p class="page-subtitle">Update student mark and grade information</p>

        <?php if($success): ?>
            <div class="alert alert-success show">✓ <?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        <?php if($error): ?>
            <div class="alert alert-error show">⚠️ <?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <div class="form-card">
            <!-- Current Record Info -->
            <div class="info-box">
                <h3 style="margin-bottom: 1rem; color: var(--oxford-blue);">Current Record Information</h3>
                <div class="info-row">
                    <span class="info-label">Student Name:</span>
                    <span class="info-value"><?php echo htmlspecialchars($row['student_name']); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Course:</span>
                    <span class="info-value"><?php echo htmlspecialchars($row['course']); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Current Grade:</span>
                    <span class="info-value" style="font-weight: 600; color: var(--golden-yellow);"><?php echo htmlspecialchars($row['grade']); ?> (GPA: <?php echo $row['gpa']; ?>)</span>
                </div>
            </div>

            <!-- Edit Form -->
            <form method="POST">
                <h2 class="form-title">Update Marks</h2>

                <div class="form-group">
                    <label>Student Name (Read-only)</label>
                    <input type="text" value="<?php echo htmlspecialchars($row['student_name']); ?>" disabled>
                </div>

                <div class="form-group">
                    <label>Course (Read-only)</label>
                    <input type="text" value="<?php echo htmlspecialchars($row['course']); ?>" disabled>
                </div>

                <div class="form-group">
                    <label>Marks (0-100)</label>
                    <input type="number" name="marks" min="0" max="100" value="<?php echo $row['marks']; ?>" required autofocus>
                </div>

                <div class="form-buttons">
                    <button type="submit" name="update" class="btn btn-primary">Update Mark</button>
                    <a href="manage_marks.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <footer>
        <p>&copy; 2024 PHIPT School Marks Management System. All rights reserved.</p>
    </footer>
</body>
</html>