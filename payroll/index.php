<?php
require_once "../config/db.php";
require_once "../includes/auth.php";
include "../includes/header.php";
include "../includes/sidebar.php";

$search = $_GET['search'] ?? '';

$stmt = $conn->prepare("SELECT payroll.*, employees.first_name, employees.last_name
    FROM payroll
    JOIN employees ON payroll.employee_id = employees.id
    WHERE employees.first_name LIKE ?");
$stmt->execute(["%$search%"]);
$payrolls = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="main">
<h2>Payroll Records</h2>

<?php if(isset($_GET['success'])): ?>
<p class="success">Operation completed successfully.</p>
<?php endif; ?>

<form method="GET" class="search-box">
    <input type="text" name="search" placeholder="Search employee..." value="<?= htmlspecialchars($search) ?>">
    <button>Search</button>
</form>

<a href="create.php" class="btn">Add Payroll</a>

<table>
<tr>
<th>Employee</th>
<th>Month</th>
<th>Year</th>
<th>Net Salary</th>
<th>Action</th>
</tr>

<?php foreach($payrolls as $p): ?>
<tr>
<td><?= htmlspecialchars($p['first_name'] . " " . $p['last_name']); ?></td>
<td><?= htmlspecialchars($p['month']); ?></td>
<td><?= htmlspecialchars($p['year']); ?></td>
<td><?= htmlspecialchars($p['net_salary']); ?></td>
<td>
<a href="edit.php?id=<?= $p['id']; ?>" class="btn small">Edit</a>
<a href="delete.php?id=<?= $p['id']; ?>" class="btn small" onclick="return confirm('Delete this payroll record?')">Delete</a>
</td>
</tr>
<?php endforeach; ?>
</table>
</div>
