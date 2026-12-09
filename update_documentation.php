<?php

session_start();

if (!isset($_SESSION['user']) || $_SESSION['role'] != 'Admin') {

header("Location: login.php");

exit();

}

include 'db_conn.php';

if ($_SERVER["REQUEST_METHOD"] != "POST") {

header("Location: view_documentation.php");

exit();

}

$id = (int)($_POST['documentation_id'] ?? 0);

$event_title = trim($_POST['event_title'] ?? '');

$club_id = (int)($_POST['club_id'] ?? 0);

$event_date = $_POST['event_date'] ?? '';

if ($id <= 0 || $event_title == '' || $club_id <= 0 || $event_date == '') {

die("Please fill in all required fields.");

}

// Get existing documentation

$stmt = $conn->prepare(

"SELECT event_photos FROM event_documentation

WHERE documentation_id = ?"

);

$stmt->bind_param("i", $id);

$stmt->execute();

$result = $stmt->get_result();

$oldData = $result->fetch_assoc();

if (!$oldData) {

die("Documentation not found!");

}

$oldPhotos = json_decode($oldData['event_photos'], true) ?: [];

$newPhotos = $oldPhotos;

$movedFiles = [];

// Check whether new photos were selected

$hasNewPhotos = (

isset($_FILES['event_photos']) &&

isset($_FILES['event_photos']['name'][0]) &&

$_FILES['event_photos']['error'][0] != UPLOAD_ERR_NO_FILE

);

if ($hasNewPhotos) {

$uploadDir = "uploads/event_photos/";

if (!is_dir($uploadDir)) {

mkdir($uploadDir, 0755, true);

}

$allowedTypes = [

'image/jpeg' => 'jpg',

'image/png' => 'png',

'image/webp' => 'webp'

];

$total = count($_FILES['event_photos']['name']);

if ($total > 10) {

die("Maximum 10 photos allowed.");

}

$finfo = new finfo(FILEINFO_MIME_TYPE);

$newPhotos = [];

foreach ($_FILES['event_photos']['name'] as $i => $name) {

if ($_FILES['event_photos']['error'][$i] != UPLOAD_ERR_OK) {

die("Photo upload failed.");

}

$tmpName = $_FILES['event_photos']['tmp_name'][$i];

if ($_FILES['event_photos']['size'][$i] > 5 * 1024 * 1024) {

die("Each photo must be under 5 MB.");

}

$mime = $finfo->file($tmpName);

if (!isset($allowedTypes[$mime])) {

die("Only JPG, PNG and WEBP photos are allowed.");

}

$extension = $allowedTypes[$mime];

$newName = bin2hex(random_bytes(16)) . "." . $extension;

$destination = $uploadDir . $newName;

if (!move_uploaded_file($tmpName, $destination)) {

die("Could not upload photo.");

}

$newPhotos[] = $destination;

$movedFiles[] = $destination;

}

}

// Update database

$photoPaths = json_encode($newPhotos);

$update = $conn->prepare(

"UPDATE event_documentation

SET event_title = ?, club_id = ?,

event_date = ?, event_photos = ?

WHERE documentation_id = ?"

);

$update->bind_param(

"sissi",

$event_title,

$club_id,

$event_date,

$photoPaths,

$id

);

if ($update->execute()) {

// Delete old photos only after successful update

if ($hasNewPhotos) {

foreach ($oldPhotos as $oldPhoto) {

if (is_file($oldPhoto)) {

unlink($oldPhoto);

}

}

}

echo "<h2>Documentation Updated Successfully!</h2>";

echo "<a href='view_documentation.php'>View Documentation</a>";

} else {

// Remove newly uploaded files if update fails

foreach ($movedFiles as $file) {

if (is_file($file)) {

unlink($file);

}

}

echo "Update failed: " . htmlspecialchars($update->error);

}

$update->close();

$stmt->close();

$conn->close();

?>