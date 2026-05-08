<?php
include "db.php";

$id = $_GET['id'];
$data = $conn->query("SELECT * FROM assignments WHERE id=$id")->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $title = $_POST['title'];
  $desc = $_POST['desc'];

  $conn->query("UPDATE assignments SET title='$title', description='$desc' WHERE id=$id");

  header("Location: dashboard.php");
}
?>

<form method="POST">
  <input name="title" value="<?php echo $data['title']; ?>"><br>
  <textarea name="desc"><?php echo $data['description']; ?></textarea><br>
  <button>Update</button>
</form>