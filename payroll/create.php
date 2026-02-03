<?php
require_once "../config/db.php";
require_once "../includes/auth.php";
include "../includes/header.php";
include "../includes/sidebar.php";

$employees = $conn->query("SELECT * FROM employees")->fetchAll(PDO::FETCH_ASSOC);

if(isset($_POST['submit'])){
    $employee_id = $_POST['employee_id'];
    $month = $_POST['month'];
    $year = $_POST['year'];
    $allowances = $_POST['allowances'];
    $deductions = $_POST['deductions'];

    $stmt = $conn->prepare("SELECT basic_salary FROM employees WHERE id=?");
    $stmt->execute([$employee_id]);
    $basic = $stmt->fetchColumn();

    $net_salary = ($basic + $allowances) - $deductions;

    $stmt = $conn->prepare("INSERT INTO payroll (employee_id, month, year, allowances, deductions, net_salary) VALUES (?,?,?,?,?,?)");
    $stmt->execute([$employee_id,$month,$year,$allowances,$deductions,$net_salary]);

    header("Location: index.php?success=1");
    exit();
}
?>

<div class="main">
<h2>Add Payroll</h2>

<form method="POST" class="form-box">
    <select name="employee_id" id="employee" required>
        <option value="">Select Employee</option>
        <?php foreach($employees as $emp): ?>
            <option value="<?= $emp['id']; ?>"><?= htmlspecialchars($emp['first_name']." ".$emp['last_name']); ?></option>
        <?php endforeach; ?>
    </select>

    <select name="month" required>
        <option value="">Select Month</option>
        <?php 
        $months = ["January","February","March","April","May","June","July","August","September","October","November","December"];
        foreach($months as $m) echo "<option>$m</option>";
        ?>
    </select>

    <input type="number" name="year" placeholder="Year" required>
    <input type="number" step="0.01" id="allowances" name="allowances" placeholder="Allowances" required>
    <input type="number" step="0.01" id="deductions" name="deductions" placeholder="Deductions" required>
    <input type="number" step="0.01" id="net_salary" name="net_salary" placeholder="Net Salary" readonly>

    <button name="submit">Save</button>
</form>
</div>

<script>
// Net Salary Preview
const allowances = document.getElementById('allowances');
const deductions = document.getElementById('deductions');
const net = document.getElementById('net_salary');
const employeeSelect = document.getElementById('employee');

employeeSelect.addEventListener('change', calculateSalary);
allowances.addEventListener('input', calculateSalary);
deductions.addEventListener('input', calculateSalary);

function calculateSalary(){
    const empId = employeeSelect.value;
    if(!empId) return;

    fetch('/payroll-system/employees/salary.php?id='+empId)
    .then(res => res.json())
    .then(data => {
        let netSalary = (parseFloat(data.basic_salary) || 0) + (parseFloat(allowances.value) || 0) - (parseFloat(deductions.value) || 0);
        net.value = netSalary.toFixed(2);
    });
}
</script>
