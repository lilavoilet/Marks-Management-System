<?php
include 'config.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

// Redirect users to role-specific dashboards
if(isset($_SESSION['role'])){
    if($_SESSION['role'] === 'admin'){
        header("Location: admin_dashboard.php");
        exit();
    } elseif($_SESSION['role'] === 'lecturer'){
        header("Location: lecturer_dashboard.php");
        exit();
    }
}
?>

<h2>Welcome <?php echo htmlspecialchars($_SESSION['user']); ?></h2>
<p>Role: <?php echo $_SESSION['role']; ?></p>

<a href="manage_marks.php">Manage Marks</a><br><br> 
<a href="manage_students.php">Manage Students</a><br><br>

<?php if($_SESSION['role']=='admin'){ ?>
<a href="login.php">Register User</a><br><br>
<?php } ?>

 <a href="dashboard">Logout</a>