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
$confirm = isset($_POST['confirm']) ? (int)$_POST['confirm'] : 0;

// Fetch the mark record
$stmt = $conn->prepare("SELECT * FROM marks WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if(!$row){
    header("Location: manage_marks.php");
    exit();
}

// If confirmation is received, delete the record
if($confirm === 1 && isset($_POST['confirm_delete'])){
    $stmt = $conn->prepare("DELETE FROM marks WHERE id=?");
    $stmt->bind_param("i", $id);
    if($stmt->execute()){
        header("Location: manage_marks.php?success=deleted");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Mark - PHIPT Marks Management System</title>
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
            --danger: #dc3545;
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
            max-width: 600px;
            margin: 3rem auto;
            padding: 2rem;
        }

        .confirmation-card {
            background: var(--pure-white);
            border-radius: 12px;
            padding: 3rem;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
            border-top: 4px solid var(--danger);
        }

        .confirmation-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .warning-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: var(--danger);
        }

        .confirmation-title {
            font-size: 1.5rem;
            color: var(--danger);
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .confirmation-subtitle {
            color: #666;
            font-size: 0.95rem;
        }

        .warning-box {
            background-color: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 1.5rem;
            border-radius: 6px;
            margin-bottom: 2rem;
            color: #856404;
        }

        .warning-box strong {
            display: block;
            margin-bottom: 0.5rem;
        }

        .record-details {
            background-color: var(--light-gray);
            border-left: 4px solid var(--oxford-blue);
            padding: 1.5rem;
            border-radius: 6px;
            margin-bottom: 2rem;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.8rem;
            font-size: 0.95rem;
        }

        .detail-label {
            font-weight: 600;
            color: var(--oxford-blue);
        }

        .detail-value {
            color: var(--jet-black);
        }

        .action-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        .btn {
            flex: 1;
            padding: 1rem;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-danger {
            background-color: var(--danger);
            color: var(--pure-white);
        }

        .btn-danger:hover {
            background-color: #c82333;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
        }

        .btn-cancel {
            background-color: var(--light-gray);
            color: var(--jet-black);
            border: 1px solid #ddd;
        }

        .btn-cancel:hover {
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
                margin: 1rem;
                padding: 1rem;
            }

            .confirmation-card {
                padding: 1.5rem;
            }

            .action-buttons {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="header-container">
            <div class="logo">PHIPT</div>
            <a href="manage_marks.php" class="back-link">← Back to Marks</a>
        </div>
    </header>

    <div class="main-container">
        <div class="confirmation-card">
            <div class="confirmation-header">
                <div class="warning-icon">⚠️</div>
                <h1 class="confirmation-title">Confirm Deletion</h1>
                <p class="confirmation-subtitle">This action cannot be undone</p>
            </div>

            <div class="warning-box">
                <strong>Warning!</strong>
                You are about to permanently delete this mark record. This action is irreversible.
            </div>

            <div class="record-details">
                <h3 style="color: var(--oxford-blue); margin-bottom: 1rem; font-size: 1rem;">Record Details:</h3>
                <div class="detail-row">
                    <span class="detail-label">Student Name:</span>
                    <span class="detail-value"><?php echo htmlspecialchars($row['student_name']); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Course:</span>
                    <span class="detail-value"><?php echo htmlspecialchars($row['course']); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Marks:</span>
                    <span class="detail-value"><?php echo $row['marks']; ?>/100</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Grade:</span>
                    <span class="detail-value"><strong><?php echo htmlspecialchars($row['grade']); ?></strong> (GPA: <?php echo $row['gpa']; ?>)</span>
                </div>
            </div>

            <form method="POST">
                <input type="hidden" name="confirm" value="1">
                <div class="action-buttons">
                    <button type="submit" name="confirm_delete" class="btn btn-danger">Yes, Delete This Record</button>
                    <a href="manage_marks.php" class="btn btn-cancel">No, Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <footer>
        <p>&copy; 2024 PHIPT School Marks Management System. All rights reserved.</p>
    </footer>
</body>
</html>