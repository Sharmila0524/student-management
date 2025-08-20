<?php
require 'db_conn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);
    $name = trim($_POST['name'] ?? '');
    $age = isset($_POST['age']) && $_POST['age'] !== '' ? intval($_POST['age']) : null;
    $email = trim($_POST['email'] ?? '');
    $course = trim($_POST['course'] ?? '');

    $errors = [];
    if ($name === '') $errors[] = 'Name is required.';
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
    if ($course === '') $errors[] = 'Course is required.';

    if (empty($errors)) {
        $stmt = $conn->prepare('UPDATE students SET name = ?, age = ?, email = ?, course = ? WHERE id = ?');
        if ($stmt) {
            $stmt->bind_param('sissi', $name, $age, $email, $course, $id);
            if ($stmt->execute()) {
                header('Location: index.php?msg=updated');
                exit;
            } else {
                echo "Database error: " . $stmt->error;
            }
            $stmt->close();
        } else {
            echo "Prepare failed: " . $conn->error;
        }
    } else {
        // Show validation errors
        foreach ($errors as $err) {
            echo "<p>" . htmlspecialchars($err) . "</p>";
        }
        echo '<p><a href="index.php">Back</a></p>';
    }
}
?>
