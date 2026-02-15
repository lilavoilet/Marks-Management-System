<?php
include 'config.php';

if(!isset($_SESSION['user']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
    header("Location: login.php");
    exit();
}

// Get statistics for the dashboard
$stats = [];

try {
    // Total users
    $users = $db->select('users');
    $stats['total_users'] = count($users);

    // Total marks records and get all marks
    $marks = $db->select('marks');
    $stats['total_marks'] = count($marks);

    // Total students (unique student names)
    $unique_students = array_unique(array_column($marks, 'student_name'));
    $stats['total_students'] = count($unique_students);

    // Average GPA
    if (!empty($marks)) {
        $gpas = array_filter(array_column($marks, 'gpa'), function($gpa) {
            return !empty($gpa);
        });
        $stats['avg_gpa'] = !empty($gpas) ? number_format(array_sum($gpas) / count($gpas), 2) : '0.00';
    } else {
        $stats['avg_gpa'] = '0.00';
    }
} catch (Exception $e) {
    // Default values if database error occurs
    $stats['total_users'] = 0;
    $stats['total_marks'] = 0;
    $stats['total_students'] = 0;
    $stats['avg_gpa'] = '0.00';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - PHIPT Marks Management System</title>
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

        .stat-card.users {
            border-left-color: var(--vivid-cyan);
        }

        .stat-card.marks {
            border-left-color: var(--golden-yellow);
        }

        .stat-card.students {
            border-left-color: #4CAF50;
        }

        .stat-card.gpa {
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

        .action-card.manage-marks {
            border-top-color: var(--vivid-cyan);
        }

        .action-card.manage-marks:hover {
            border-top-color: var(--golden-yellow);
        }

        .action-card.manage-students {
            border-top-color: #4CAF50;
        }

        .action-card.manage-students:hover {
            border-top-color: var(--golden-yellow);
        }

        .action-card.register-user {
            border-top-color: #FF9800;
        }

        .action-card.register-user:hover {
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

        /* ==================== RECENTLY ADDED SECTION ==================== */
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
                    <div class="username"><img src="data:image/jpeg;base64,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" alt="icon"> <?php echo htmlspecialchars($_SESSION['user']); ?></div>
                    <div class="role">Administrator</div>
                </div>
                <a href="logout.php" class="logout-btn">Logout</a>
            </div>
        </div>
    </header>

    <!-- MAIN CONTAINER -->
    <div class="main-container">
        <!-- Page Title -->
        <div>
            <h1 class="page-title"img>Admin Dashboard</h1>
            <p class="page-subtitle">Manage marks, students, and system users</p>
        </div>

        <!-- Statistics Section -->
        <div class="stats-grid">
            <div class="stat-card users">
                <div class="stat-icon">👥</div>
                <div class="stat-value"><?php echo $stats['total_users']; ?></div>
                <div class="stat-label">Total Users</div>
            </div>
            <div class="stat-card marks">
                <div class="stat-icon"><img src="image.jpg" alt=""></div>
                <div class="stat-value"><?php echo $stats['total_marks']; ?></div>
                <div class="stat-label">Total Mark Records</div>
            </div>
            <div class="stat-card students">
                <div class="stat-icon">🎓</div>
                <div class="stat-value"><?php echo $stats['total_students']; ?></div>
                <div class="stat-label">Total Students</div>
            </div>
            <div class="stat-card gpa">
                <div class="stat-icon">⭐</div>
                <div class="stat-value"><?php echo $stats['avg_gpa']; ?></div>
                <div class="stat-label">Average GPA</div>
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
                <a href="manage_marks.php" class="action-card manage-marks">
                    <div class="action-icon"></div>
                    <h3 class="action-title">Manage Marks</h3>
                    <p class="action-description">Add, edit, or delete student marks and grades</p>
                    <button class="action-btn">Go to Marks</button>
                </a>

                <!-- Manage Students Card -->
                <a href="manage_students.php" class="action-card manage-students">
                    <div class="action-icon"><img src="https://img.icons8.com/?size=64&id=46520&format=png" alt="icon"></div>
                    <h3 class="action-title">Manage Students</h3>
                    <p class="action-description">View and manage all student records</p>
                    <button class="action-btn">Go to Students</button>
                </a>

                <!-- Register User Card -->
                <a href="register.php" class="action-card register-user">
                    <div class="action-icon">➕</div>
                    <h3 class="action-title">Register User</h3>
                    <p class="action-description">Create new admin or lecturer accounts</p>
                    <button class="action-btn">Register New User</button>
                </a>
            </div>
        </div>

        <!-- Recent Marks Section -->
        <div class="recent-section">
            <h2 class="recent-title"><img src="https://icons8.com/icon/oll4QCHbYU3S/contact-management-system" alt="icon"> Recent Mark Records</h2>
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
                    // Get recent marks (last 5)
                    try {
                        $allMarks = $db->select('marks');
                        // Reverse to get newest first and limit to 5
                        $recentMarks = array_slice(array_reverse($allMarks), 0, 5);
                        
                        if (!empty($recentMarks)):
                            foreach ($recentMarks as $row):
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['student_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['course']); ?></td>
                        <td><?php echo $row['marks']; ?></td>
                        <td><strong><?php echo htmlspecialchars($row['grade']); ?></strong></td>
                        <td><?php echo $row['gpa']; ?></td>
                    </tr>
                    <?php
                            endforeach;
                        else:
                    ?>
                    <tr>
                        <td colspan="5" class="no-data">No mark records found yet</td>
                    </tr>
                    <?php 
                        endif;
                    } catch (Exception $e) {
                    ?>
                    <tr>
                        <td colspan="5" class="no-data">Error loading marks</td>
                    </tr>
                    <?php } ?>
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
