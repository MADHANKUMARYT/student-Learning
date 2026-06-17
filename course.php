<?php
session_start();

if(!isset($_SESSION['email']))
{
    header("Location: register.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>error</title>
</head>
<style>
    body{
        padding:0px;
        margin:0px;
        align-text:center;
    }
</style>
<body>
    <h1>Some one was Error</h1>
</body>
</html>