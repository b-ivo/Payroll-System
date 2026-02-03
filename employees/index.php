<?php
require_once "../config/db.php";
require_once "../includes/auth.php";
require_once "../includes/header.php";
include "../includes/header.php";
include "../includes/sidebar.php";

$search = $_GET['search'] ?? '';

$stmt = $conn->prepare("SELECT * FROM employees 
                        WHERE first_name LIKE ? OR last_name LIKE ?");
$stmt->execute(["%$search%", "%$search%"]);
$employees = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="main">
<h2>Employees</h2>

<?php if(isset($_GET['success'])): ?>
<p class="success">Operation completed successfully.</p>
<?php endif; ?>

<form method="GET" class="search-box">
    <input type="text" name="search" placeholder="Search employee..." value="<?= htmlspecialchars($search) ?>">
    <button>Search</button>
</form>

<a href="create.php" class="btn">Add Employee</a>

<table>
<tr>
<th>Name</th>
<th>Email</th>
<th>Position</th>
<th>Salary</th>
<th>Action</th>
</tr>

<?php foreach($employees as $e): ?>
<tr>
<td><?= htmlspecialchars($e['first_name'] . " " . $e['last_name']); ?></td>
<td><?= htmlspecialchars($e['email']); ?></td>
<td><?= htmlspecialchars($e['position']); ?></td>
<td><?= htmlspecialchars($e['basic_salary']); ?></td>
<td>
<a href="edit.php?id=<?= $e['id']; ?>" class="btn small">Edit</a>
<a href="delete.php?id=<?= $e['id']; ?>" class="btn small" onclick="return confirm('Delete this employee?')">Delete</a>
</td>
</tr>
<?php endforeach; ?>
</table>
</div>

<?php include "../includes/footer.php"; ?>
