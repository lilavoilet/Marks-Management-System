<?php
include 'config.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

// Only allow admin and lecturer to access this page
if(!isset($_SESSION['role']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'lecturer')){
    header("Location: dashboard.php");
    exit();
}

$success = "";
$error = "";

// Function to calculate grade and GPA
function calculateGrade($marks){
    if($marks >= 80){ return ["A",4.0]; }
    elseif($marks >= 70){ return ["B",3.0]; }
    elseif($marks >= 60){ return ["C",2.0]; }
    elseif($marks >= 50){ return ["D",1.0]; }
    else{ return ["F",0.0]; }
}

// Add Marks (Admin & Lecturer)
if(isset($_POST['add'])){
    $name = trim($_POST['student_name']);
    $course = trim($_POST['course']);
    $marks = (int)$_POST['marks'];

    if($marks < 0 || $marks > 100){
        $error = "Marks must be between 0 and 100.";
    } else {
        list($grade,$gpa) = calculateGrade($marks);
        $stmt = $conn->prepare("INSERT INTO marks (student_name,course,marks,grade,gpa) VALUES (?,?,?,?,?)");
        $stmt->bind_param("ssisd",$name,$course,$marks,$grade,$gpa);
        if($stmt->execute()){
            $success = "Mark added successfully!";
        } else {
            $error = "Error adding mark. Please try again.";
        }
    }
}

// Search
$search = "";
if(isset($_GET['search'])){
    $search = trim($_GET['search']);
    $stmt = $conn->prepare("SELECT * FROM marks WHERE student_name LIKE ? OR course LIKE ? ORDER BY id DESC");
    $like = "%$search%";
    $stmt->bind_param("ss",$like,$like);
    $stmt->execute();
    $result = $stmt->get_result();
}else{
    $result = $conn->query("SELECT * FROM marks ORDER BY id DESC");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Marks - PHIPT</title>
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

        .user-section {
            display: flex;
            align-items: center;
            gap: 2rem;
        }

        .back-link {
            color: var(--vivid-cyan);
            margin-right: 1rem;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .back-link:hover {
            color: var(--golden-yellow);
        }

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

        .form-section {
            background: var(--pure-white);
            border-radius: 8px;
            padding: 2rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }

        .form-title {
            font-size: 1.3rem;
            color: var(--oxford-blue);
            margin-bottom: 1.5rem;
            font-weight: 700;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 1rem;
        }

        .form-group {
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

        .form-buttons {
            display: flex;
            gap: 1rem;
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

        .search-section {
            background: var(--pure-white);
            border-radius: 8px;
            padding: 1.5rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
            display: flex;
            gap: 1rem;
        }

        .search-input {
            flex: 1;
            padding: 0.8rem;
            border: 2px solid #ddd;
            border-radius: 6px;
            font-size: 1rem;
        }

        .search-input:focus {
            outline: none;
            border-color: var(--vivid-cyan);
        }

        .table-section {
            background: var(--pure-white);
            border-radius: 8px;
            padding: 2rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            overflow-x: auto;
        }

        .table-title {
            font-size: 1.2rem;
            color: var(--oxford-blue);
            margin-bottom: 1.5rem;
            font-weight: 700;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background-color: var(--light-gray);
            border-bottom: 2px solid #ddd;
        }

        th {
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            color: var(--oxford-blue);
            font-size: 0.9rem;
        }

        td {
            padding: 1rem;
            border-bottom: 1px solid #eee;
            font-size: 0.9rem;
        }

        tbody tr:hover {
            background-color: var(--light-gray);
        }

        .grade-badge {
            padding: 0.3rem 0.7rem;
            border-radius: 4px;
            font-weight: 600;
            font-size: 0.85rem;
            background-color: var(--light-gray);
        }

        .grade-a { background-color: #c8e6c9; color: #2e7d32; }
        .grade-b { background-color: #fff9c4; color: #f57f17; }
        .grade-c { background-color: #ffccbc; color: #d84315; }
        .grade-d { background-color: #ffcdd2; color: #c62828; }
        .grade-f { background-color: #f5f5f5; color: #666; }

        .action-links {
            display: flex;
            gap: 1rem;
        }

        .action-links a {
            padding: 0.4rem 0.8rem;
            border-radius: 4px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.85rem;
            transition: all 0.3s ease;
        }

        .edit-link {
            background-color: var(--vivid-cyan);
            color: var(--oxford-blue);
        }

        .edit-link:hover {
            background-color: var(--golden-yellow);
        }

        .delete-link {
            background-color: var(--danger);
            color: var(--pure-white);
        }

        .delete-link:hover {
            opacity: 0.8;
        }

        .no-data {
            text-align: center;
            color: #999;
            padding: 2rem;
            font-style: italic;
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

        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-buttons {
                flex-direction: column;
            }

            .search-section {
                flex-direction: column;
            }

            table {
                font-size: 0.8rem;
            }

            th, td {
                padding: 0.7rem;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="header-container">
            <div class="logo">PHIPT</div>
            <div class="user-section">
                <a href="<?php echo $_SESSION['role'] === 'admin' ? 'admin_dashboard.php' : 'lecturer_dashboard.php'; ?>" class="back-link">← Back to Dashboard</a>
                <span><?php echo htmlspecialchars($_SESSION['user']); ?></span>
                <a href="logout.php" style="color: var(--vivid-cyan); text-decoration: none; font-weight: 600;">Logout</a>
            </div>
        </div>
    </header>

    <div class="main-container">
        <h1 class="page-title"><img src="image.jpg" alt="logo"> Manage Marks</h1>
        <p class="page-subtitle">Add, edit, and manage student marks</p>

        <?php if($success): ?>
            <div class="alert alert-success show">✓ <?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        <?php if($error): ?>
            <div class="alert alert-error show">⚠️ <?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <!-- Add Marks Form -->
        <div class="form-section">
            <h2 class="form-title">Add New Mark Record</h2>
            <form method="POST">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Student Name</label>
                        <input type="text" name="student_name" placeholder="Enter student name" required>
                    </div>
                    <div class="form-group">
                        <label>Course</label>
                        <input type="text" name="course" placeholder="Enter course name" required>
                    </div>
                    <div class="form-group">
                        <label>Marks (0-100)</label>
                        <input type="number" name="marks" min="0" max="100" placeholder="Enter marks" required>
                    </div>
                </div>
                <div class="form-buttons">
                    <button type="submit" name="add" class="btn btn-primary">Add Mark</button>
                    <button type="reset" class="btn btn-secondary">Clear</button>
                </div>
            </form>
        </div>

        <!-- Search Section -->
        <div class="search-section">
            <form method="GET" style="display: flex; gap: 1rem; flex: 1;">
                <input type="text" name="search" class="search-input" placeholder="Search by student name or course..." value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit" class="btn btn-primary">Search</button>
                <?php if($search): ?>
                    <a href="manage_marks.php" class="btn btn-secondary">Clear</a>
                <?php endif; ?>
            </form>
        </div>

        <!-- Marks Table -->
        <div class="table-section">
            <h2 class="table-title">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSd6S6382uc1hbIV3M1D-i7FYZI1YxBwDUi1x480CGkVcBQzFku0w&s&ec=121528417" alt="icon"> Mark Records <?php if($search): ?><span style="color: #666;">(Results for "<?php echo htmlspecialchars($search); ?>")</span><?php endif; ?>
            </h2>
            <table>
                <thead>
                    <tr>
                        <th>Student Name</th>
                        <th>Course</th>
                        <th>Marks</th>
                        <th>Grade</th>
                        <th>GPA</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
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
                        <td>
                            <div class="action-links">
                                <a href="edit_marks.php?id=<?php echo $row['id']; ?>" class="edit-link">Edit</a>
                                <a href="delete_marks.php?id=<?php echo $row['id']; ?>" class="delete-link" onclick="return confirm('Are you sure?')">Delete</a>
                            </div>
                        </td>
                    </tr>
                    <?php
                        endwhile;
                    else:
                    ?>
                    <tr>
                        <td colspan="6" class="no-data">No mark records found</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <footer>
        <p>&copy; 2024 PHIPT School Marks Management System. All rights reserved.</p>
    </footer>
</body>
</html>