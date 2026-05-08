<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>LMS Dashboard</title>
<style>
.sidebar {
  width: 220px;
  height: 100vh;
  background: #020617;
  position: fixed;
  padding-top: 20px;
}

.sidebar h2 {
  text-align: center;
  color: #06b6d4;
}

.sidebar a {
  display: block;
  color: white;
  padding: 15px;
  text-decoration: none;
  transition: 0.3s;
}

.sidebar a:hover {
  background: #06b6d4;
}

.main-content {
  margin-left: 240px;
  padding: 20px;
}  
body {
  font-family: Arial, sans-serif;
  background: #0f172a;
  color: #fff;
  margin: 0;
}
header {
  background: linear-gradient(90deg,#06b6d4,#9333ea);
  padding: 15px;
  text-align: center;
}
.container {
  padding: 20px;
}
.card {
  background: #1e293b;
  padding: 20px;
  margin: 10px 0;
  border-radius: 10px;
  box-shadow: 0 0 10px rgba(0,0,0,0.5);
}
input, textarea {
  width: 100%;
  padding: 10px;
  margin: 8px 0;
  border-radius: 5px;
  border: none;
}
button {
  padding: 10px 15px;
  background: #06b6d4;
  border: none;
  color: white;
  border-radius: 5px;
  cursor: pointer;
}
button:hover {
  background: #9333ea;
}
.card {
  background: #1e293b;
  padding: 20px;
  border-radius: 10px;
  margin-bottom: 20px;
  box-shadow: 0 0 10px rgba(0,0,0,0.5);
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
<script>
document.getElementById("search").addEventListener("keyup", function() {

  let value = this.value.toLowerCase();
  let cards = document.querySelectorAll(".assignment-card");

  cards.forEach(card => {
    card.style.display =
      card.innerText.toLowerCase().includes(value)
      ? "block"
      : "none";
  });

});
</script>
<body>

<header>
  <h1>AL-Rehman School LMS System</h1>
</header>

<div class="sidebar">
  <h2>AL-Rehman School</h2>

  <a href="#">Dashboard</a>
  <a href="#">Assignments</a>
  <a href="#">Students</a>
  <a href="logout.php">Logout</a>
  <img src="logo.png" width="200" style="display:block;margin:auto;">
</div>

<div class="main-content">

<div class="container">

<input type="text" id="search" placeholder="Search Assignment">

<?php
session_start();
include "db.php";

if (!isset($_SESSION['user'])) {
  header("Location: index.php");
}

$user = $_SESSION['user'];

echo "<h2>Welcome " . $user['name'] . " (".$user['role'].")</h2>";

// TEACHER PANEL
if ($user['role'] == 'teacher') {
?>

<div class="card">
<h3>Add Assignment</h3>
<form method="POST" enctype="multipart/form-data">
<input name="title" placeholder="Title" required>
<textarea name="desc" placeholder="Description" required></textarea>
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
<input type="file" name="file">
<button>Add Assignment</button>
</form>
</div>

<?php
echo "<div class='card assignment-card'>";
$count = $conn->query("SELECT * FROM assignments")->num_rows;
?>

<div class="card">
  <h2>Total Assignments</h2>
  <p><?php echo $count; ?></p>
</div>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $title = $_POST['title'];
  $desc = $_POST['desc'];
  $fileName = time() . "_" .  $_FILES['file']['name'];
  $tempName = $_FILES['file']['tmp_name'];
  $folder = "uploads/" . $fileName;
  move_uploaded_file($tempName, $folder);

  $conn->query("INSERT INTO assignments (title, description, file)
  VALUES ('$title', '$desc', '$fileName')");

  echo "<p>Assignment Added</p>";
}

// echo "<p>".$row['description']."</p>";





if (isset($_GET['delete']))
  {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM assignments WHERE id=$id");
    header("Location: dashboard.php");
  }





}

// SHOW ASSIGNMENTS FOR BOTH
$result = $conn->query("SELECT * FROM assignments ORDER BY id DESC");

while ($row = $result->fetch_assoc()) 
{
  echo "<div class='card assignment-card'>";
  echo "<h3>".$row['title']."</h3>";
  echo "<p>".$row['description']."</p>";

  if ($row['file']) 
  {
   echo "<a href='uploads/".$row['file']."' target='_blank'>View File</a>";
  }
  if ($user['role'] == 'teacher') {

    echo "<div style='margin-top:10px;'>
<a href='update.php?id=".$row['id']."'><button style='margin-right:10px;background:#06b6d4;'>Edit</button></a>
<a href='?delete=".$row['id']."'><button style='background:red;'>Delete</button></a>  
</div>";
}
if ($user['role'] == 'student') {

    echo "<div style='margin-top:10px;'>

    <a href='submit.php?id=".$row['id']."'>
    <button style='background:green;'>Submit Assignment</button>
    </a>

    </div>";

}
} 
?>

<br>
<a href="logout.php"><button>Logout</button></a>

</div>

</body>
</html>
