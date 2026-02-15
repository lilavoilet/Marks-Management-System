<?php
include 'config.php';

// Allow both admin and lecturer to view; admin can add/delete
if(!isset($_SESSION['user']) || !isset($_SESSION['role']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'lecturer')){
    header("Location: login.php");
    exit();
}

$is_admin = $_SESSION['role'] === 'admin';
$error = '';
$success = '';

// Handle add student (admin only)
if(isset($_POST['add_student'])){
    if(!$is_admin){
        $error = 'Only administrators can add students.';
    } else {
        $name = trim($_POST['student_name']);
        $reg = trim($_POST['reg_no']);
        $class = trim($_POST['class']);

        if($name === ''){
            $error = 'Student name is required.';
        } else {
            try {
                $newStudent = [
                    'student_name' => $name,
                    'reg_no' => $reg,
                    'class' => $class
                ];
                $db->insert('students', $newStudent);
                $success = 'Student added successfully.';
            } catch (Exception $e) {
                $error = 'Failed to add student: ' . $e->getMessage();
            }
        }
    }
}

// Handle delete (admin only)
if(isset($_GET['delete']) && is_numeric($_GET['delete'])){
    if(!$is_admin){
        $error = 'Only administrators can delete students.';
    } else {
        $id = (int)$_GET['delete'];
        try {
            $db->delete('students', ['id' => $id]);
            header('Location: manage_students.php');
            exit();
        } catch (Exception $e) {
            $error = 'Failed to delete student: ' . $e->getMessage();
        }
    }
}

// Fetch students
try {
    $students = $db->select('students');
    $students = array_reverse($students); // Show newest first
} catch (Exception $e) {
    $error = "Error fetching students: " . $e->getMessage();
    $students = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Students - PHIPT Marks Management System</title>
    <style>
        body{font-family:Segoe UI, Tahoma, Geneva, Verdana, sans-serif; background:#f7f9fb; color:#111}
        header{background:#002147;color:#fff;padding:1rem}
        .container{max-width:1100px;margin:2rem auto;padding:1rem}
        .card{background:#fff;padding:1rem;border-radius:8px;box-shadow:0 4px 12px rgba(0,0,0,0.06);margin-bottom:1rem}
        .flex{display:flex;gap:1rem;align-items:center}
        input,select{padding:0.6rem;border:1px solid #ddd;border-radius:6px;width:100%}
        .btn{background:#002147;color:#fff;padding:0.6rem 1rem;border:none;border-radius:6px;cursor:pointer}
        table{width:100%;border-collapse:collapse;margin-top:1rem}
        th,td{padding:0.75rem;border-bottom:1px solid #eee;text-align:left}
        .small{font-size:0.9rem;color:#666}
        .danger{background:#e74c3c}
        .success{background:#27ae60}
        .actions a{margin-right:0.5rem;text-decoration:none}
    </style>
</head>
<body>
    <header>
        <div style="max-width:1100px;margin:0 auto;display:flex;justify-content:space-between;align-items:center">
            <div style="font-weight:700">PHIPT</div>
            <div>
                <span style="margin-right:1rem">👤 <?php echo htmlspecialchars($_SESSION['user']); ?> (<?php echo ucfirst($_SESSION['role']); ?>)</span>
                <a href="logout.php" style="color:#fff;text-decoration:none">Logout</a>
            </div>
        </div>
    </header>

    <div class="container">
        <h2>Manage Students</h2>
        <p class="small"><?php echo $is_admin ? 'Add, view, and remove student records.' : 'View all registered student records.'; ?></p>

        <?php if($error): ?>
            <div class="card" style="border-left:4px solid #e74c3c; color:#c0392b"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if($success): ?>
            <div class="card" style="border-left:4px solid #27ae60; color:#145a32"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <?php if($is_admin): ?>
        <div class="card">
            <form method="POST" action="manage_students.php">
                <div style="display:grid;grid-template-columns:2fr 1fr 1fr;gap:1rem">
                    <div>
                        <label>Student Name</label>
                        <input type="text" name="student_name" placeholder="Enter full name" required>
                    </div>
                    <div>
                        <label>Reg. No.</label>
                        <input type="text" name="reg_no" placeholder="Registration number">
                    </div>
                    <div>
                        <label>Class</label>
                        <input type="text" name="class" placeholder="Class / Year">
                    </div>
                </div>
                <div style="margin-top:1rem;text-align:right">
                    <button class="btn" name="add_student">Add Student</button>
                </div>
            </form>
        </div>
        <?php endif; ?>

        <div class="card">
            <h3>All Students</h3>
            <?php if(!empty($students)): ?>
                <table>
                    <thead>
                        <tr><th>Name</th><th>Reg. No.</th><th>Class</th><th>Added</th><?php if($is_admin) echo '<th>Actions</th>'; ?></tr>
                    </thead>
                    <tbody>
                        <?php foreach($students as $row): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['student_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['reg_no'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($row['class'] ?? ''); ?></td>
                                <td><?php echo isset($row['created_at']) ? substr($row['created_at'], 0, 10) : 'N/A'; ?></td>
                                <?php if($is_admin): ?>
                                <td class="actions"><a href="manage_students.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this student?')">Delete</a></td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="small">No students found yet.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
