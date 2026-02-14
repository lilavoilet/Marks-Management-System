<?php
include 'config.php';

if(!isset($_SESSION['user']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'lecturer'){
    header("Location: login.php");
    exit();
}

// Get statistics for the lecturer dashboard
$stats = [];

// Total marks entered by this lecturer (we'll count all for now, or filter by lecturer if available)
$res = $conn->query("SELECT COUNT(*) as count FROM marks");
$stats['total_marks'] = $res->fetch_assoc()['count'];

// Unique courses
$res = $conn->query("SELECT COUNT(DISTINCT course) as count FROM marks");
$stats['total_courses'] = $res->fetch_assoc()['count'];

// Total students
$res = $conn->query("SELECT COUNT(DISTINCT student_name) as count FROM marks");
$stats['total_students'] = $res->fetch_assoc()['count'];

// Class average
$res = $conn->query("SELECT AVG(marks) as avg_marks FROM marks");
$avg_marks = $res->fetch_assoc()['avg_marks'];
$stats['avg_marks'] = number_format($avg_marks, 1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lecturer Dashboard - PHIPT Marks Management System</title>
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
            --dark-gray: #333;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f2f5;
            color: var(--jet-black);
        }

        /* ==================== HEADER ==================== */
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

        .header-info {
            display: flex;
            align-items: center;
            gap: 2rem;
        }

        .user-info {
            text-align: right;
        }

        .user-info .username {
            font-weight: 600;
            margin-bottom: 0.2rem;
        }

        .user-info .role {
            font-size: 0.85rem;
            opacity: 0.8;
            color: var(--golden-yellow);
        }

        .logout-btn {
            background-color: transparent;
            border: 2px solid var(--vivid-cyan);
            color: var(--vivid-cyan);
            padding: 0.5rem 1.2rem;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            font-size: 0.9rem;
        }

        .logout-btn:hover {
            background-color: var(--vivid-cyan);
            color: var(--oxford-blue);
        }

        /* ==================== MAIN CONTAINER ==================== */
        .main-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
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

        /* ==================== STATS SECTION ==================== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }

        .stat-card {
            background: var(--pure-white);
            border-radius: 8px;
            padding: 2rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            border-left: 5px solid var(--vivid-cyan);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
        }

        .stat-card.marks {
            border-left-color: var(--golden-yellow);
        }

        .stat-card.courses {
            border-left-color: var(--vivid-cyan);
        }

        .stat-card.students {
            border-left-color: #4CAF50;
        }

        .stat-card.average {
            border-left-color: #FF9800;
        }

        .stat-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .stat-value {
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--oxford-blue);
            margin-bottom: 0.5rem;
        }

        .stat-label {
            color: #666;
            font-size: 0.9rem;
            font-weight: 500;
        }

        /* ==================== ACTIONS SECTION ==================== */
        .actions-section {
            margin-bottom: 3rem;
        }

        .section-title {
            font-size: 1.3rem;
            color: var(--oxford-blue);
            margin-bottom: 1.5rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }

        .section-icon {
            font-size: 1.5rem;
        }

        .action-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }

        .action-card {
            background: var(--pure-white);
            border-radius: 8px;
            padding: 2rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: all 0.3s ease;
            text-decoration: none;
            color: inherit;
            border-top: 4px solid var(--vivid-cyan);
        }

        .action-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            border-top-color: var(--golden-yellow);
        }

        .action-card.marks-action {
            border-top-color: var(--vivid-cyan);
        }

        .action-card.marks-action:hover {
            border-top-color: var(--golden-yellow);
        }

        .action-card.summary-action {
            border-top-color: #4CAF50;
        }

        .action-card.summary-action:hover {
            border-top-color: var(--golden-yellow);
        }

        .action-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .action-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--oxford-blue);
            margin-bottom: 0.5rem;
        }

        .action-description {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 1.5rem;
        }

        .action-btn {
            background: linear-gradient(135deg, var(--oxford-blue) 0%, #003d6b 100%);
            color: var(--pure-white);
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 33, 71, 0.3);
        }

        /* ==================== RECENT MARKS SECTION ==================== */
        .recent-section {
            background: var(--pure-white);
            border-radius: 8px;
            padding: 2rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            margin-top: 3rem;
        }

        .recent-title {
            font-size: 1.2rem;
            color: var(--oxford-blue);
            margin-bottom: 1.5rem;
            font-weight: 700;
        }

        .recent-table {
            width: 100%;
            border-collapse: collapse;
        }

        .recent-table thead {
            background-color: var(--light-gray);
            border-bottom: 2px solid #ddd;
        }

        .recent-table th {
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            color: var(--oxford-blue);
            font-size: 0.9rem;
        }

        .recent-table td {
            padding: 1rem;
            border-bottom: 1px solid #eee;
            font-size: 0.9rem;
        }

        .recent-table tbody tr:hover {
            background-color: var(--light-gray);
        }

        .no-data {
            text-align: center;
            color: #999;
            padding: 2rem;
            font-style: italic;
        }

        .grade-badge {
            padding: 0.3rem 0.7rem;
            border-radius: 4px;
            font-weight: 600;
            font-size: 0.85rem;
            background-color: var(--light-gray);
        }

        .grade-a {
            background-color: #c8e6c9;
            color: #2e7d32;
        }

        .grade-b {
            background-color: #fff9c4;
            color: #f57f17;
        }

        .grade-c {
            background-color: #ffccbc;
            color: #d84315;
        }

        .grade-d {
            background-color: #ffcdd2;
            color: #c62828;
        }

        .grade-f {
            background-color: #f5f5f5;
            color: #666;
        }

        /* ==================== FOOTER ==================== */
        footer {
            background-color: var(--oxford-blue);
            color: var(--pure-white);
            text-align: center;
            padding: 2rem;
            margin-top: 3rem;
            font-size: 0.85rem;
            opacity: 0.8;
        }

        /* ==================== RESPONSIVE DESIGN ==================== */
        @media (max-width: 768px) {
            .header-container {
                flex-direction: column;
                gap: 1rem;
            }

            .header-info {
                width: 100%;
                justify-content: space-between;
            }

            .main-container {
                padding: 1rem;
            }

            .page-title {
                font-size: 1.5rem;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .action-grid {
                grid-template-columns: 1fr;
            }

            .recent-table {
                font-size: 0.85rem;
            }

            .recent-table th,
            .recent-table td {
                padding: 0.7rem;
            }
        }

        @media (max-width: 480px) {
            .header-container {
                padding: 0 1rem;
            }

            .logo {
                font-size: 1.3rem;
            }

            .main-container {
                padding: 1rem 0.5rem;
            }

            .page-title {
                font-size: 1.3rem;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .user-info {
                text-align: center;
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <!-- HEADER -->
    <header>
        <div class="header-container">
            <div class="logo">PHIPT</div>
            <div class="header-info">
                <div class="user-info">
                    <div class="username">👨‍🏫 <?php echo htmlspecialchars($_SESSION['user']); ?></div>
                    <div class="role">Lecturer</div>
                </div>
                <a href="logout.php" class="logout-btn">Logout</a>
            </div>
        </div>
    </header>

    <!-- MAIN CONTAINER -->
    <div class="main-container">
        <!-- Page Title -->
        <div>
            <h1 class="page-title">📚 Lecturer Dashboard</h1>
            <p class="page-subtitle">Manage marks and track student performance</p>
        </div>

        <!-- Statistics Section -->
        <div class="stats-grid">
            <div class="stat-card marks">
                <div class="stat-icon">📝</div>
                <div class="stat-value"><?php echo $stats['total_marks']; ?></div>
                <div class="stat-label">Total Mark Records</div>
            </div>
            <div class="stat-card courses">
                <div class="stat-icon">📖</div>
                <div class="stat-value"><?php echo $stats['total_courses']; ?></div>
                <div class="stat-label">Courses</div>
            </div>
            <div class="stat-card students">
                <div class="stat-icon">👥</div>
                <div class="stat-value"><?php echo $stats['total_students']; ?></div>
                <div class="stat-label">Students</div>
            </div>
            <div class="stat-card average">
                <div class="stat-icon">📊</div>
                <div class="stat-value"><?php echo $stats['avg_marks']; ?></div>
                <div class="stat-label">Class Average</div>
            </div>
        </div>

        <!-- Quick Actions Section -->
        <div class="actions-section">
            <h2 class="section-title">
                <span class="section-icon">⚙️</span>
                Quick Actions
            </h2>

            <div class="action-grid">
                <!-- Manage Marks Card -->
                <a href="manage_marks.php" class="action-card marks-action">
                    <div class="action-icon">✏️</div>
                    <h3 class="action-title">Manage Marks</h3>
                    <p class="action-description">Add, edit, or delete student marks and grades</p>
                    <button class="action-btn">Go to Marks</button>
                </a>

                <!-- Student Summary Card -->
                <a href="student_summary.php" class="action-card summary-action">
                    <div class="action-icon">📈</div>
                    <h3 class="action-title">Student Summary</h3>
                    <p class="action-description">View detailed performance reports and analytics</p>
                    <button class="action-btn">View Summary</button>
                </a>

                <!-- View Students Card -->
                <a href="manage_students.php" class="action-card students-action">
                    <div class="action-icon">👨‍🎓</div>
                    <h3 class="action-title">View Students</h3>
                    <p class="action-description">View all registered student records</p>
                    <button class="action-btn">View Students</button>
                </a>
            </div>
        </div>

        <!-- Recent Marks Section -->
        <div class="recent-section">
            <h2 class="recent-title">📊 Recent Mark Records</h2>
            <table class="recent-table">
                <thead>
                    <tr>
                        <th>Student Name</th>
                        <th>Course</th>
                        <th>Marks</th>
                        <th>Grade</th>
                        <th>GPA</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = $conn->query("SELECT * FROM marks ORDER BY id DESC LIMIT 8");
                    if($result && $result->num_rows > 0):
                        while($row = $result->fetch_assoc()):
                            $grade = htmlspecialchars($row['grade']);
                            $grade_class = 'grade-' . strtolower($grade);
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['student_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['course']); ?></td>
                        <td><?php echo $row['marks']; ?></td>
                        <td><span class="grade-badge <?php echo $grade_class; ?>"><?php echo $grade; ?></span></td>
                        <td><?php echo $row['gpa']; ?></td>
                    </tr>
                    <?php
                        endwhile;
                    else:
                    ?>
                    <tr>
                        <td colspan="5" class="no-data">No mark records found yet</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- FOOTER -->
    <footer>
        <p>&copy; 2024 PHIPT School Marks Management System. All rights reserved. | Designed for Academic Excellence</p>
    </footer>
</body>
</html>
