<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
}
?>

<h1>Teacher Dashboard</h1>
<p>Welcome <?php echo $_SESSION['user']['name']; ?></p>

<a href="logout.php">Logout</a>
<form method="POST">
    <input name="title" placeholder="Title"><br>
    <textarea name="desc"></textarea><br>
    <button>Add</button>
</form>

<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $desc = $_POST['desc'];

    $conn->query("INSERT INTO assignments (title, description)
    VALUES ('$title', '$desc')");

    echo "Assignment added";
}
?>