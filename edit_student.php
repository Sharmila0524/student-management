<?php
require 'db_conn.php';


$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$stmt = $conn->prepare('SELECT * FROM students WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();
$stmt->close();


if (!$student) {
echo 'Student not found.'; exit;
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Edit Student</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
<h2>Edit Student</h2>
<form action="update_student.php" method="post">
<input type="hidden" name="id" value="<?= $student['id'] ?>">
<div class="mb-3">
<label class="form-label">Name</label>
<input type="text" name="name" value="<?= htmlspecialchars($student['name']) ?>" class="form-control" required>
</div>
<div class="mb-3">
<label class="form-label">Age</label>
<input type="number" name="age" value="<?= htmlspecialchars($student['age']) ?>" class="form-control">
</div>
<div class="mb-3">
<label class="form-label">Email</label>
<input type="email" name="email" value="<?= htmlspecialchars($student['email']) ?>" class="form-control" required>
</div>
<div class="mb-3">
<label class="form-label">Course</label>
<input type="text" name="course" value="<?= htmlspecialchars($student['course']) ?>" class="form-control" required>
</div>
<button type="submit" class="btn btn-primary">Update</button>
<a href="index.php" class="btn btn-secondary">Cancel</a>
</form>
</div>
</body>
</html>