<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $class = $_POST['class'];

    $sql = "INSERT INTO users (name, email, password, role, class)
            VALUES ('$name', '$email', '$password', 'student', '$class')";

    if ($conn->query($sql) === TRUE) {
        $success = "Student Registered Successfully";
    } else {
        $error = "Error!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Registration</title>

<style>

body{
    margin:0;
    font-family:Arial;
    background:#0f172a;
    color:white;
}

.container{
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.box{
    background:#1e293b;
    padding:40px;
    border-radius:15px;
    width:320px;
    box-shadow:0 0 20px #06b6d4;
}

h2{
    text-align:center;
    margin-bottom:20px;
}

input{
    width:100%;
    padding:10px;
    margin:10px 0;
    border:none;
    border-radius:8px;
}

button{
    width:100%;
    padding:10px;
    border:none;
    border-radius:8px;
    background:#06b6d4;
    color:white;
    cursor:pointer;
}

button:hover{
    background:#9333ea;
}

.success{
    color:lightgreen;
    text-align:center;
}

.error{
    color:red;
    text-align:center;
}

a{
    color:#06b6d4;
    text-decoration:none;
}
select{
    width:100%;
    padding:10px;
    margin:10px 0;
    border:none;
    border-radius:8px;
}

</style>

</head>

<body>

<div class="container">

<div class="box">

<h2>Student Registration</h2>

<form method="POST">

<input type="text" name="name" placeholder="Full Name" required>

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Password" required>

<select name="class" required>

<option value="">Select Class</option>

<option value="Class 1">Class 1</option>
<option value="Class 2">Class 2</option>
<option value="Class 3">Class 3</option>
<option value="Class 4">Class 4</option>
<option value="Class 5">Class 5</option>
<option value="Class 6">Class 6</option>
<option value="Class 7">Class 7</option>
<option value="Class 8">Class 8</option>
<option value="Class 9">Class 9</option>
<option value="Class 10">Class 10</option>

</select>

<button type="submit">Register</button>

</form>

<?php
if(isset($success)){
    echo "<p class='success'>$success</p>";
}

if(isset($error)){
    echo "<p class='error'>$error</p>";
}
?>

<p style="text-align:center;margin-top:15px;">
<a href="index.php">Back to Login</a>
</p>

</div>

</div>

</body>
</html>