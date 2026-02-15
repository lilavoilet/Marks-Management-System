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
    header("Location: login.php");
    exit();
}

// Get all marks from the database
try {
    $all_marks = $db->select('marks');
} catch (Exception $e) {
    $all_marks = [];
}

// Get unique student names
$unique_students = array_unique(array_column($all_marks, 'student_name'));
sort($unique_students);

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
foreach($unique_students as $name){

    // Get all marks for this student
    $student_marks = array_filter($all_marks, function($mark) use ($name) {
        return $mark['student_name'] === $name;
    });

    $total_courses = count($student_marks);
    
    // Calculate totals
    $total_marks = array_sum(array_column($student_marks, 'marks'));
    
    // Calculate average GPA
    $gpas = array_filter(array_column($student_marks, 'gpa'), function($gpa) {
        return !empty($gpa);
    });
    $avg_gpa = !empty($gpas) ? round(array_sum($gpas) / count($gpas), 2) : 0;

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
<center><a href="index.php">Back to Dashboard</a></center>


