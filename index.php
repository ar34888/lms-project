<?php
session_start();
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") 
    {
     $email = $_POST['email'];
     $password = $_POST['password'];

     $sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
     $result = $conn->query($sql);

     if ($result->num_rows > 0) 
        {
         $user = $result->fetch_assoc();

         $_SESSION['user'] = $user;
         header("Location: dashboard.php");
        //  if ($user['role'] == 'teacher') 
        //     {
        //      header("Location: dashboard.php");
        //     }
        //  else
        //     {
        //       header("Location: dashboard.php");
        //     }
        } 
      else 
            {
             echo "Invalid login";
            }
    }
?>
<!-- <form method="POST">
    <input name="email" placeholder="Email"><br>
    <input name="password" placeholder="Password"><br>
    <button>Login</button>
</form> -->

<!DOCTYPE html>
<html>
<head>
<title>AL-Rehman School LMS</title>

<style>
body {
  margin: 0;
  font-family: Arial;
  background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)),
              url('logo.png');
  background-size: cover;
  color: white;
}

.container {
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
}

.login-box {
  background: rgba(15, 23, 42, 0.9);
  padding: 40px;
  border-radius: 15px;
  width: 300px;
  text-align: center;
  box-shadow: 0 0 20px #06b6d4;
}

.login-box h2 {
  margin-bottom: 10px;
}

.school-name {
  font-size: 18px;
  color: #06b6d4;
  margin-bottom: 20px;
}

input {
  width: 100%;
  padding: 10px;
  margin: 10px 0;
  border-radius: 8px;
  border: none;
}

button {
  width: 100%;
  padding: 10px;
  background: #06b6d4;
  border: none;
  color: white;
  border-radius: 8px;
  cursor: pointer;
  transition: 0.3s;
}

button:hover {
  background: #9333ea;
}

.error {
  color: red;
  margin-top: 10px;
}
</style>

</head>

<body>

<div class="container">
  <div class="login-box">

    <h2>Login</h2>
    <div class="school-name">AL-Rehman School</div>

    <form method="POST">
      <input type="email" name="email" placeholder="Enter Email" required>
      <input type="password" name="password" placeholder="Enter Password" required>
      <button type="submit">Login</button>
    </form>

<p style="text-align:center;">
<a href="register.php" style="color:#06b6d4;">Create Student Account</a>
</p>

    <?php if(isset($error)) { echo "<div class='error'>$error</div>"; } ?>

  </div>
</div>

</body>
</html>