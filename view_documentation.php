<?php

session_start();

// Check login

if (!isset($_SESSION['user'])) {

header("Location: login.php");

exit();

}

include 'db_conn.php';

// Check Admin


$isAdmin = (

isset($_SESSION['role']) &&

strtolower(trim($_SESSION['role'])) == 'admin'

);

// Get event documentation with club name

$sql = "SELECT d.*, c.club_name

FROM event_documentation d

INNER JOIN club c

ON d.club_id = c.club_id

ORDER BY d.documentation_id DESC";

$result = $conn->query($sql);

?>

<!DOCTYPE html>

<html>

<head>

<title>Event Documentation</title>

</head>

<body>

<h2>Event Documentation</h2>

<?php if (strtolower(trim($_SESSION['role'])) === 'admin') { ?>

<a href="/ewu_club_management/add_documentation.php">

Add New Documentation

</a>

<?php } ?>



<hr>

<?php

if ($result && $result->num_rows > 0) {

while ($row = $result->fetch_assoc()) {

echo "<h3>" .

htmlspecialchars($row['event_title']) .

"</h3>";

echo "<p><b>Organized By:</b> " .

htmlspecialchars($row['club_name']) .

"</p>";

echo "<p><b>Event Date:</b> " .

htmlspecialchars($row['event_date']) .

"</p>";

if ($isAdmin) {

echo "<a href='/ewu_club_management/edit_documentation.php?id=" .

(int)$row['documentation_id'] .

"'>Edit</a>";

}

if ($isAdmin) {

echo " | <a href='/ewu_club_management/delete_documentation.php?id=" .

(int)$row['documentation_id'] .

"' onclick=\"return confirm('Are you sure you want to delete this documentation?')\">Delete</a>";

}

echo "<h4>Event Photos</h4>";

$photos = json_decode($row['event_photos'], true);

if (is_array($photos) && count($photos) > 0) {

foreach ($photos as $photo) {

$imagePath = "/ewu_club_management/" . ltrim($photo, "/");

echo "<img src='" .

htmlspecialchars($imagePath, ENT_QUOTES, 'UTF-8') .

"' width='200' height='150'

style='object-fit:cover; margin:10px;'>";

}

} else {

echo "<p>No Photos Available</p>";

}

echo "<hr>";

}

} else {

echo "<p>No Event Documentation Found.</p>";

}

?>

<br>

<a href="dashboard.php">Back to Dashboard</a>

<br><br>

<a href="logout.php">Logout</a>

</body>

</html>