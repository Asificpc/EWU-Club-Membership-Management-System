<?php

session_start();

if (!isset($_SESSION['user'])) {

header("Location: login.php");

exit();

}

$isAdmin = (

isset($_SESSION['role']) &&

strtolower($_SESSION['role']) === 'admin'

);

if (!$isAdmin) {

die("Access Denied! Admin only.");

}

include 'db_conn.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

header("Location: add_documentation.php");

exit();

}

$event_title = trim($_POST['event_title'] ?? '');

$club_id = (int)($_POST['club_id'] ?? 0);

$event_date = $_POST['event_date'] ?? '';

if ($event_title === '' || $club_id <= 0 || $event_date === '') {

die("Please fill in all required fields.");

}

// Check selected club

$check = $conn->prepare(

"SELECT club_id FROM club WHERE club_id = ?"

);

$check->bind_param("i", $club_id);

$check->execute();

if ($check->get_result()->num_rows === 0) {

die("Invalid club selected.");

}

// Create upload folder if it does not exist

$uploadDir = "uploads/event_photos/";

if (!is_dir($uploadDir)) {

mkdir($uploadDir, 0755, true);

}

$allowedTypes = [

'image/jpeg' => 'jpg',

'image/png' => 'png',

'image/webp' => 'webp'

];

$maxSize = 5 * 1024 * 1024; // 5 MB per photo

$photos = [];

$movedFiles = [];

if (

!isset($_FILES['event_photos']) ||

!is_array($_FILES['event_photos']['name']) ||

count($_FILES['event_photos']['name']) === 0 ||

count($_FILES['event_photos']['name']) > 10

) {

die("Please select 1 to 10 photos.");

}

$finfo = new finfo(FILEINFO_MIME_TYPE);

foreach ($_FILES['event_photos']['name'] as $i => $originalName) {

if ($_FILES['event_photos']['error'][$i] !== UPLOAD_ERR_OK) {

die("Photo upload failed.");

}

$tmpName = $_FILES['event_photos']['tmp_name'][$i];

$fileSize = $_FILES['event_photos']['size'][$i];

if ($fileSize > $maxSize) {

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

die("Could not save uploaded photo.");

}

$photos[] = $destination;

$movedFiles[] = $destination;

}

// Store all photo paths as JSON

$photoPaths = json_encode($photos);

$stmt = $conn->prepare(

"INSERT INTO event_documentation

(event_title, club_id, event_date, event_photos)

VALUES (?, ?, ?, ?)"

);

$stmt->bind_param(

"siss",

$event_title,

$club_id,

$event_date,

$photoPaths

);

if ($stmt->execute()) {

echo "<h2>Documentation Added Successfully!</h2>";

echo "<a href='add_documentation.php'>Add Another Documentation</a>";

} else {

// Remove uploaded files if database saving fails

foreach ($movedFiles as $file) {

if (file_exists($file)) {

unlink($file);

}

}

echo "Database Error: " . htmlspecialchars($stmt->error);

}

$stmt->close();

$conn->close();

?>