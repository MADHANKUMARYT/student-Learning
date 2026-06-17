<?php
include 'db.php';

if(isset($_POST['add']))
{
    session_start();

    $email = $_SESSION['email'];

    $course = $_POST['course'];
    $duration = $_POST['duration'];
    $fee = $_POST['fee'];

    $sql = "INSERT INTO courses
            (course_name,duration,fee,student_email)
            VALUES
            ('$course','$duration','$fee','$email')";


    if(mysqli_query($conn,$sql))
    {
        echo "<script>
                alert('Course Added Successfully');
                window.location='add_course.php';
              </script>";
    }
}

if(isset($_GET['delete']))
{
    $id = $_GET['delete'];

    $sql = "DELETE FROM courses WHERE id='$id'";

    if(mysqli_query($conn,$sql))
    {
        echo "<script>
                alert('Course Deleted Successfully');
                window.location='add_course.php';
              </script>";
    }
}

if(isset($_POST['update']))
{
    $id = $_POST['id'];
    $course = $_POST['course'];
    $duration = $_POST['duration'];
    $fee = $_POST['fee'];

    $sql = "UPDATE courses
            SET course_name='$course',
                duration='$duration',
                fee='$fee'
            WHERE id='$id'";

    if(mysqli_query($conn,$sql))
{
    echo "<script>
         alert('Course Updated Successfully');
            window.location='add_course.php';
          </script>";
}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Course Management</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, sans-serif;
}

body{
    background:#f4f6f9;
    padding:30px;
}

h2{
    text-align:center;
    color:#333;
    margin-bottom:25px;
}

.add-form{
    width:90%;
    max-width:900px;
    margin:auto;
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 4px 15px rgba(0,0,0,0.1);

    display:flex;
    gap:10px;
    flex-wrap:wrap;
}

.add-form input{
    flex:1;
    min-width:180px;
    padding:10px;
    border:1px solid #ccc;
    border-radius:6px;
}

.add-btn{
    background:#28a745;
    color:white;
    border:none;
    padding:10px 20px;
    border-radius:6px;
    cursor:pointer;
}

.add-btn:hover{
    background:#218838;
}

.table-container{
    width:90%;
    margin:30px auto;
    overflow-x:auto;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
    box-shadow:0 4px 15px rgba(0,0,0,0.1);
}

th{
    background:#007bff;
    color:white;
    padding:12px;
}

td{
    padding:10px;
    text-align:center;
    border-bottom:1px solid #ddd;
}

td input{
    width:100%;
    padding:8px;
    border:1px solid #ccc;
    border-radius:5px;
}

.update-btn{
    background:#ffc107;
    border:none;
    padding:8px 12px;
    border-radius:5px;
    cursor:pointer;
    margin-right:5px;
    color:white;
}

.update-btn:hover{
    background:#e0a800;
}

.delete-btn{
    background:#dc3545;
    color:white;
    border:none;
    padding:8px 12px;
    border-radius:5px;
    cursor:pointer;
}

.delete-btn:hover{
    background:#c82333;
}

</style>
</head>

<body>

<h2>Course Management System</h2>

<div style="text-align:right; margin-bottom:20px;">
    <a href="logout.php"
       style="
       background:#dc3545;
       color:white;
       padding:10px 15px;
       text-decoration:none;
       border-radius:5px;">
       Logout
    </a>
</div>

<form method="post" class="add-form">

    <input type="text"
           list="courses"
           name="course"
           placeholder="Course Name"
           required>
           <datalist id="courses">
            <option value="Java"></option>
            <option value="Python "></option>
            <option value="UI/UX"> </option>
            <option value="Data analyst"></option>
            <option value="Full Stack developement">  </option>
            <option value="AI Engineer"> </option> 

           </datalist>

<input type="text"
       id="duration"
       name="duration"
       list="months"
       placeholder="Duration"
       required>

<datalist id="months">
    <option value="2 Months">
    <option value="4 Months">
    <option value="6 Months">
</datalist>

<input type="number"
       id="fee"
       name="fee"
       placeholder="Fee"
       readonly
       required>


    <button type="submit"
            name="add"
            class="add-btn">
        Add Course
    </button>

</form>

<div class="table-container">

<table>

<tr>
    <th>ID</th>
    <th>Course Name</th>    
    <th>Duration</th>
    <th>Fee</th>
    <th>Action</th>
</tr>

<?php

session_start();

$email = $_SESSION['email'];

$result = mysqli_query(
    $conn,
    "SELECT * FROM courses
     WHERE student_email='$email'"
);


while($row = mysqli_fetch_assoc($result))
{
?>

<tr>
<form method="post">

<td>
    <?php echo $row['id']; ?>

    <input type="hidden"
           name="id"
           value="<?php echo $row['id']; ?>">
</td>

<td>
    <input type="text"
           name="course"
           value="<?php echo $row['course_name']; ?>">
</td>

<td>
    <input type="text"
           name="duration"
           value="<?php echo $row['duration']; ?>">
</td>

<td>
    <input type="number"
           name="fee"
           value="<?php echo $row['fee']; ?>">
</td>

<td>

   <button type="submit"
        name="update"
        class="update-btn">
    Select
</button>

    <button type="button"
            class="delete-btn"
            onclick="if(confirm('Delete this course?'))
            window.location='?delete=<?php echo $row['id']; ?>'">
        Delete
    </button>

</td>

</form>
</tr>

<?php
}
?>

</table>

</div>


</body>
<script>
document.getElementById("duration").addEventListener("input", function() {

    let duration = this.value;

    if(duration === "2 Months")
    {
        document.getElementById("fee").value = 2000;
    }
    else if(duration === "4 Months")
    {
        document.getElementById("fee").value = 4000;
    }
    else if(duration === "6 Months")
    {
        document.getElementById("fee").value = 6000;
    }
    else
    {
        document.getElementById("fee").value = "";
    }
});
</script>

</html>