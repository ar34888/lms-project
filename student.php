<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
}
?>

<h1>Student Dashboard</h1>
<p>Welcome <?php echo $_SESSION['user']['name']; ?></p>

<a href="logout.php">Logout</a>

<?php
include "db.php";

$result = $conn->query("SELECT * FROM assignments");

while ($row = $result->fetch_assoc()) {
    echo "<h3>".$row['title']."</h3>";
    echo "<p>".$row['description']."</p><hr>";
}
?>