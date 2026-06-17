<?php
session_start();

if(!isset($_SESSION['email']))
{
    header("Location: register.php");
    exit();
}

include 'db.php';

$result = mysqli_query($conn,"SELECT * FROM courses");

$total_courses = mysqli_num_rows($result);
?>

<!DOCTYPE html>

<html>
<head>
    <title>Dashboard</title>


<style>
    *{
        margin:0;
        padding:0;
        box-sizing:border-box;
        font-family:Arial,sans-serif;
    }

    body{
        background:#f4f6f9;
    }

    .navbar{
        background:#007bff;
        color:white;
        padding:15px 30px;
        display:flex;
        justify-content:space-between;
        align-items:center;
    }

    .navbar h2{
        font-size:24px;
    }

    .navbar a{
        color:white;
        text-decoration:none;
        margin-left:15px;
        font-weight:bold;
    }

    .container{
        width:90%;
        margin:30px auto;
    }

    .card{
        width:250px;
        background:white;
        padding:20px;
        border-radius:10px;
        box-shadow:0 2px 10px rgba(0,0,0,0.1);
        text-align:center;
        margin-bottom:20px;
    }

    .card h1{
        color:#007bff;
    }

    .btn{
        display:inline-block;
        padding:10px 15px;
        background:#28a745;
        color:white;
        text-decoration:none;
        border-radius:5px;
        margin-bottom:20px;
    }

    .btn:hover{
        background:#218838;
    }

    table{
        width:100%;
        border-collapse:collapse;
        background:white;
        box-shadow:0 2px 10px rgba(0,0,0,0.1);
    }

    th{
        background:#007bff;
        color:white;
        padding:12px;
    }

    td{
        padding:12px;
        text-align:center;
        border-bottom:1px solid #ddd;
    }

    tr:hover{
        background:#f1f1f1;
    }
</style>


</head>

<body>

<div class="navbar">
    <h2>Course Management System</h2>

<div>
    <a href="add_course.php">Add Course</a>
    <a href="logout.php">Logout</a>
</div>

</div>

<div class="container">

<div class="card">
    <h3>Total Courses</h3>
    <h1><?php echo $total_courses; ?></h1>
</div>

<a href="add_course.php" class="btn">
    + Add New Course
</a>

<table>

    <tr>
        <th>ID</th>
        <th>Course Name</th>
        <th>Duration</th>
        <th>Fee</th>
    </tr>

    <?php
    mysqli_data_seek($result,0);

    while($row=mysqli_fetch_assoc($result))
    {
    ?>

    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['course_name']; ?></td>
        <td><?php echo $row['duration']; ?></td>
        <td>₹<?php echo $row['fee']; ?></td>
    </tr>

    <?php } ?>

</table>

</div>

</body>
</html>
