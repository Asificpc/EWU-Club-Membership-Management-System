<?php

session_start();

// Check Admin Login

if (!isset($_SESSION['user']) || $_SESSION['role'] != 'Admin') {

header("Location: login.php");

exit();

}

include 'db_conn.php';

// Get all clubs

$sql = "SELECT club_id, club_name FROM club";

$result = $conn->query($sql);

?>

<!DOCTYPE html>

<html>

<head>

<title>Add Event Documentation</title>

</head>

<body>

<h2>Add Event Documentation</h2>

<form action="save_documentation.php"

method="POST"

enctype="multipart/form-data">

<label>Event Title:</label><br>

<input type="text" name="event_title" required>

<br><br>

<label>Club Name:</label><br>

<select name="club_id" required>

<option value="">Select Club</option>

<?php

while ($row = $result->fetch_assoc()) {

echo "<option value='" . $row['club_id'] . "'>"

. htmlspecialchars($row['club_name'])

. "</option>";

}

?>

</select>

<br><br>

<label>Event Date:</label><br>

<input type="date" name="event_date" required>

<br><br>

<label>Event Photos:</label><br>

<input type="file"

name="event_photos[]"

accept="image/jpeg,image/png,image/webp"

multiple

required>

<br><br>

<button type="submit">Save Documentation</button>

</form>

<br>

<a href="view_documentation.php">View Documentation</a>

<br><br>

<a href="dashboard.php">Back to Dashboard</a>

</body>

</html>