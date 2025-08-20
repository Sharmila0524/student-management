<?php
require 'db_conn.php';


$msg = $_GET['msg'] ?? '';
$sql = "SELECT * FROM students ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Students</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script>
function confirmDelete(id) {
if (confirm('Are you sure you want to delete this student?')) {
window.location = 'delete_student.php?id=' + id;
}
}
</script>
</head>
<body class="p-4">
<div class="container">
<h2>Student List</h2>
<?php if ($msg): ?>
<div class="alert alert-success"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>
<p><a href="add_student.php" class="btn btn-success">Add New Student</a></p>


<table class="table table-bordered">
<thead>
<tr>
<th>#</th>
<th>Name</th>
<th>Age</th>
<th>Email</th>
<th>Course</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php if ($result && $result->num_rows > 0):
$i = 1;
while ($row = $result->fetch_assoc()): ?>
<tr>
<td><?= $i++ ?></td>
<td><?= htmlspecialchars($row['name']) ?></td>
<td><?= htmlspecialchars($row['age']) ?></td>
<td><?= htmlspecialchars($row['email']) ?></td>
<td><?= htmlspecialchars($row['course']) ?></td>
<td>
<a class="btn btn-primary btn-sm" href="edit_student.php?id=<?= $row['id'] ?>">Edit</a>
<button class="btn btn-danger btn-sm" onclick="confirmDelete(<?= $row['id'] ?>)">Delete</button>
</td>
</tr>
<?php endwhile;
else: ?>
<tr><td colspan="6">No students found.</td></tr>
<?php endif; ?>
</tbody>
</table>
</div>
</body>
</html>