<?php
session_start();
include "db.php";

$assignment_id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fileName = $_FILES['file']['name'];
    $tempName = $_FILES['file']['tmp_name'];

    $newName = time() . "_" . $fileName;

    move_uploaded_file($tempName, "uploads/".$newName);

    echo "Assignment Submitted";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Submit Assignment</title>

<style>

body{
    font-family:Arial;
    background:#0f172a;
    color:white;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.box{
    background:#1e293b;
    padding:40px;
    border-radius:15px;
    width:300px;
}

input, button{
    width:100%;
    padding:10px;
    margin:10px 0;
}

button{
    background:green;
    color:white;
    border:none;
}

</style>

</head>

<body>

<div class="box">

<h2>Submit Assignment</h2>

<form method="POST" enctype="multipart/form-data">

<input type="file" name="file" required>

<button type="submit">
Submit
</button>

</form>

</div>

</body>
</html>