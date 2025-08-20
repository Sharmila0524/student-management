<?php
require 'db_conn.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$name = trim($_POST['name'] ?? '');
$age = isset($_POST['age']) && $_POST['age'] !== '' ? intval($_POST['age']) : null;
$email = trim($_POST['email'] ?? '');
$course = trim($_POST['course'] ?? '');


$errors = [];
if ($name === '') $errors[] = 'Name is required.';
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
if ($course === '') $errors[] = 'Course is required.';


if (empty($errors)) {
$stmt = $conn->prepare("INSERT INTO students (name, age, email, course) VALUES (?, ?, ?, ?)");
if ($stmt) {
// bind_param types: s = string, i = integer
$stmt->bind_param('siss', $name, $age, $email, $course);
if ($stmt->execute()) {
header('Location: index.php?msg=added');
exit;
} else {
$errors[] = 'Database error: ' . $stmt->error;
}
$stmt->close();
} else {
$errors[] = 'Prepare failed: ' . $conn->error;
}
}
}


// If there are errors, you can show them or redirect back with error messages.
if (!empty($errors)) {
// Simple display for now
foreach ($errors as $err) echo '<p>' . htmlspecialchars($err) . '</p>';
echo '<p><a href="add_student.php">Go back</a></p>';
}