<?php

session_start();

if (!isset($_SESSION['user']) || $_SESSION['role'] != 'Admin') {

header("Location: login.php");

exit();

}

include 'db_conn.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $conn->prepare(

"SELECT * FROM event_documentation WHERE documentation_id = ?"

);

$stmt->bind_param("i", $id);

$stmt->execute();

$result = $stmt->get_result();

$data = $result->fetch_assoc();

if (!$data) {

die("Documentation not found!");

}

$clubs = $conn->query("SELECT * FROM club");

$photos = json_decode($data['event_photos'], true) ?: [];

?>

<!DOCTYPE html>

<html>

<head>

<title>Edit Documentation</title>

</head>

<body>

<h2>Edit Event Documentation</h2>

<form action="update_documentation.php" method="POST"

enctype="multipart/form-data">

<input type="hidden" name="documentation_id"

value="<?php echo $data['documentation_id']; ?>">

<label>Event Title:</label><br>

<input type="text" name="event_title"

value="<?php echo htmlspecialchars($data['event_title']); ?>"

required>

<br><br>

<label>Club Name:</label><br>

<select name="club_id" required>

<?php while ($club = $clubs->fetch_assoc()) { ?>

<option value="<?php echo $club['club_id']; ?>"

<?php if ($club['club_id'] == $data['club_id']) echo 'selected'; ?>>

<?php echo htmlspecialchars($club['club_name']); ?>

</option>

<?php } ?>

</select>

<br><br>

<label>Event Date:</label><br>

<input type="date" name="event_date"

value="<?php echo htmlspecialchars($data['event_date']); ?>"

required>

<br><br>

<label>Current Photos:</label><br>

<?php foreach ($photos as $photo) { ?>

<img src="<?php echo htmlspecialchars($photo); ?>"

width="120" height="100"

style="object-fit:cover; margin:5px;">

<?php } ?>

<br><br>

<label>Upload New Photos (Optional):</label><br>

<input type="file" name="event_photos[]"

accept="image/jpeg,image/png,image/webp"

multiple>

<p>If you select new photos, they will replace the current photos.</p>

<button type="submit">Update Documentation</button>

</form>

<br>

<a href="view_documentation.php">Back to Documentation</a>

</body>

</html>