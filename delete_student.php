<?php
require 'db_conn.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // sanitize input

    // prepare delete statement
    $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            // success
            header("Location: index.php?msg=deleted");
            exit;
        } else {
            echo "Error deleting record: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "Prepare failed: " . $conn->error;
    }
} else {
    echo "No ID provided.";
}
?>
