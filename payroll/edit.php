<?php
require_once "../config/db.php";
require_once "../includes/auth.php";
include "../includes/header.php";
include "../includes/sidebar.php";

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM payroll WHERE id=?");
$stmt->execute([$id]);
$record = $stmt->fetch(PDO::FETCH_ASSOC);

$employees = $conn->query("SELECT * FROM employees")->fetchAll(PDO::FETCH_ASSOC);

if(isset($_POST['update'])){
    $employee_id = $_POST['employee_id'];
    $month = $_POST['month'];
    $year = $_POST['year'];
    $allowances = $_POST['allowances'];
    $deductions = $_POST['deductions'];

    $stmt = $conn->prepare("SELECT basic_salary FROM employees WHERE id=?");
    $stmt->execute([$employee_id]);
    $basic = $stmt->fetchColumn();

    $net_salary = ($basic + $allowances) - $deductions;

    $stmt = $conn->prepare("UPDATE payroll SET employee_id=?, month=?, year=?, allowances=?, deductions=?, net_salary=? WHERE id=?");
    $stmt->execute([$employee_id,$month,$year,$allowances,$deductions,$net_salary,$id]);

    header("Location: index.php?success=1");
    exit();
}
?>

<div class="main">
<h2>Edit Payroll</h2>

<form method="POST" class="form-box">
    <select name="employee_id" required>
        <?php foreach($employees as $emp): ?>
            <option value="<?= $emp['id']; ?>" <?= ($emp['id']==$record['employee_id'])?'selected':''; ?>>
            <?= $emp['first_name']." ".$emp['last_name']; ?>
            </option>
        <?php endforeach; ?>
    </select>

    <select name="month" required>
        <?php foreach($months as $m): ?>
            <option <?= ($m==$record['month'])?'selected':''; ?>><?= $m ?></option>
        <?php endforeach; ?>
    </select>

    <input type="number" name="year" value="<?= $record['year']; ?>" required>
    <input type="number" step="0.01" name="allowances" value="<?= $record['allowances']; ?>" required>
    <input type="number" step="0.01" name="deductions" value="<?= $record['deductions']; ?>" required>
    <input type="number" step="0.01" name="net_salary" value="<?= $record['net_salary']; ?>" readonly>

    <button name="update">Update</button>
</form>
</div>
