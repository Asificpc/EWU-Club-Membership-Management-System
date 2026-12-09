<?php

session_start();

// Only Admin can delete documentation

if (!isset($_SESSION['user']) || strtolower(trim($_SESSION['role'])) != 'admin') {

header("Location: login.php");

exit();

}

include 'db_conn.php';

$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {

die("Invalid Documentation ID!");

}

// Get existing photos

$stmt = $conn->prepare(

"SELECT event_photos FROM event_documentation

WHERE documentation_id = ?"

);

$stmt->bind_param("i", $id);

$stmt->execute();

$result = $stmt->get_result();

$data = $result->fetch_assoc();

if (!$data) {

die("Documentation not found!");

}

// Delete database record

$delete = $conn->prepare(

"DELETE FROM event_documentation

WHERE documentation_id = ?"

);

$delete->bind_param("i", $id);

if ($delete->execute()) {

// Delete associated photo files

$photos = json_decode($data['event_photos'], true) ?: [];

foreach ($photos as $photo) {

if (is_file($photo)) {

unlink($photo);

}

}

header("Location: view_documentation.php");

exit();

} else {

echo "Delete failed!";

}

$stmt->close();

$delete->close();

$conn->close();

?>