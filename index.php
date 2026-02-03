<?php
require_once "config/db.php";
require_once "includes/auth.php";
include "includes/header.php";
include "includes/sidebar.php";

$totalEmployees = $conn->query("SELECT COUNT(*) FROM employees")->fetchColumn();
$totalPayroll = $conn->query("SELECT COUNT(*) FROM payroll")->fetchColumn();
?>

<div class="main">
<h2>Dashboard</h2>

<div class="cards">
    <div class="card">
        <h3>Total Employees</h3>
        <p><?= $totalEmployees ?></p>
    </div>
    <div class="card">
        <h3>Total Payroll Records</h3>
        <p><?= $totalPayroll ?></p>
    </div>
</div>
</div>

<?php include "includes/footer.php"; ?>
