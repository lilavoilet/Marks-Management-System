<?php
/*
|--------------------------------------------------------------------------
| STUDENT GPA SUMMARY PAGE
|--------------------------------------------------------------------------
| Shows:
| - Total courses
| - Total marks
| - Average GPA
| - Final classification
|--------------------------------------------------------------------------
*/

include 'config.php';

// Restrict access
if(!isset($_SESSION['user'])){
    header("Location: login.html");
    exit();
}

/*
---------------------------------------------------
GET DISTINCT STUDENTS
---------------------------------------------------
*/
$students = $conn->query("SELECT DISTINCT student_name FROM marks");

?>

<h2 align="center">Student GPA Summary</h2>

<table border="1" align="center">
<tr>
    <th>Student Name</th>
    <th>Total Courses</th>
    <th>Total Marks</th>
    <th>Average GPA</th>
    <th>Classification</th>
</tr>

<?php
while($student = $students->fetch_assoc()){

    $name = $student['student_name'];

    /*
    ---------------------------------------------------
    CALCULATE:
    - COUNT courses
    - SUM marks
    - AVG GPA
    ---------------------------------------------------
    */
    $stmt = $conn->prepare("
        SELECT COUNT(*) as total_courses,
               SUM(marks) as total_marks,
               AVG(gpa) as avg_gpa
        FROM marks
        WHERE student_name = ?
    ");

    $stmt->bind_param("s",$name);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();

    $total_courses = $result['total_courses'];
    $total_marks = $result['total_marks'];
    $avg_gpa = round($result['avg_gpa'],2);

    /*
    ---------------------------------------------------
    DETERMINE FINAL CLASSIFICATION
    ---------------------------------------------------
    */
    if($avg_gpa >= 3.5){
        $classification = "First Class";
    }
    elseif($avg_gpa >= 3.0){
        $classification = "Second Class Upper";
    }
    elseif($avg_gpa >= 2.0){
        $classification = "Second Class Lower";
    }
    elseif($avg_gpa >= 1.0){
        $classification = "Pass";
    }
    else{
        $classification = "Fail";
    }
?>

<tr>
    <td><?php echo htmlspecialchars($name); ?></td>
    <td><?php echo $total_courses; ?></td>
    <td><?php echo $total_marks; ?></td>
    <td><?php echo $avg_gpa; ?></td>
    <td><?php echo $classification; ?></td>
</tr>

<?php } ?>

</table>

<br>
<center><a href="dashboard.php">Back to Dashboard</a></center>


