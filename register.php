
<?php
session_start();
include 'db.php';

$message = "";

if(isset($_POST['register']))
{
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $check = mysqli_query($conn,
            "SELECT * FROM students WHERE email='$email'");

    if(mysqli_num_rows($check) > 0)
    {
        $row = mysqli_fetch_assoc($check);

     
        if($row['password'] == $password)
        {
            $_SESSION['email'] = $email;

            header("Location: add_course.php");
            exit();
        }
        else
        {
            $message = "Incorrect Password! or Invalid Mail Id ";
        }
    }
    else
    {
        
        $sql = "INSERT INTO students(name,email,password)
                VALUES('$name','$email','$password')";

        if(mysqli_query($conn,$sql))
        {
            $_SESSION['email'] = $email;

            header("Location: add_course.php");
            exit();
        }
        else
        {
            $message = "Registration Failed!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Registration</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#667eea,#764ba2);
}

.container{
    width:400px;
    background:#fff;
    padding:30px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
}

h2{
    text-align:center;
    margin-bottom:25px;
    color:#333;
}

.input-group{
    margin-bottom:15px;
}

.input-group label{
    display:block;
    margin-bottom:5px;
    font-weight:600;
}

.input-group input{
    width:100%;
    padding:12px;
    border:1px solid #ccc;
    border-radius:8px;
    outline:none;
}

.input-group input:focus{
    border-color:#667eea;
}

.show-pass{
    display:flex;
    align-items:center;
    gap:8px;
    margin-bottom:15px;
}

.show-pass input{
    width:auto;
}

.btn{
    width:100%;
    padding:12px;
    background:#667eea;
    color:#fff;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-size:16px;
}

.btn:hover{
    background:#5563d6;
}
.error{
    color:red;
    text-align:center;
    margin-bottom:10px;
}
.success{
    background:#d4edda;
    color:#155724;
    padding:10px;
    border-radius:8px;
    text-align:center;
    margin-bottom:15px;
    border:1px solid #c3e6cb;
}
</style>

</head>
<body>

<div class="container">

<h2>Registration </h2>
<?php
if(!empty($message))
{
    echo "<p class='error'>$message</p>";
}
?>


<form method="post" onsubmit="return validatePassword()">

<div class="input-group">
<label>Full Name</label>
<input type="text" name="name" required>
</div>

<div class="input-group">
<label>Email Address</label>
<input type="email" name="email" required>
</div>

<div class="input-group">
<label>Password</label>
<input type="password" id="password" name="password" required>
</div>

<div class="show-pass">
<input type="checkbox" onclick="togglePassword()">
<label>Show Password</label>
</div>

<p id="error" class="error"></p>

<button type="submit" name="register" class="btn">
Register
</button>

</form>
</div>

<script>
   


function togglePassword()
{
    let p1 = document.getElementById("password");

    p1.type = (p1.type === "password") ? "text" : "password";
}


function togglePassword()
{
    let p1 = document.getElementById("password");


    p1.type = (p1.type === "password") ? "text" : "password";
    p2.type = (p2.type === "password") ? "text" : "password";
}


</script>

</body>
</html>