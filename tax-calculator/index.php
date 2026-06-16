<?php
$name = "";
$grossIncome = "";
$deductions = "";
$errors = array();
$showResults = false;

$standardDeduction = 15000;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $grossIncome = $_POST["gross_income"];
    $deductions = $_POST["deductions"];

    // Validate income
    if (!is_numeric($grossIncome)) {
        $errors[] = "Gross income must be a numeric value.";
    }

    // Validate deductions
    if (!is_numeric($deductions)) {
        $errors[] = "Total deductions must be a numeric value.";
    }

    if (count($errors) == 0) {
        $showResults = true;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tax Calculator</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .error { color: red; }
        table { border-collapse: collapse; margin-top: 20px; }
        td, th { border: 1px solid black; padding: 8px 16px; }
        th { background-color: #lightgray; }
    </style>
</head>
<body>

<h1>Federal Income Tax Calculator</h1>
<p><em>For educational purposes only - do not use for actual tax filing!</em></p>

<!-- Input Form -->
<form method="POST" action="">
    <p>
        <label>Your Name: </label><br>
        <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>">
    </p>
    <p>
        <label>Gross Income ($): </label><br>
        <input type="text" name="gross_income" value="<?php echo htmlspecialchars($grossIncome); ?>">
    </p>
    <p>
        <label>Total Deductions ($): </label><br>
        <input type="text" name="deductions" value="<?php echo htmlspecialchars($deductions); ?>">
    </p>
    <input type="submit" value="Calculate Taxes">
</form>

<!-- Show errors if any -->
<?php if (count($errors) > 0) { ?>
    <ul class="error">
        <?php foreach ($errors as $error) { ?>
            <li><?php echo $error; ?></li>
        <?php } ?>
    </ul>
<?php } ?>

<!-- Show results -->
<?php if ($showResults) {
    $grossIncome = (float)$grossIncome;
    $deductions = (float)$deductions;

    // Use standard deduction if user deductions are less
    if ($deductions < $standardDeduction) {
        $appliedDeduction = $standardDeduction;
    } else {
        $appliedDeduction = $deductions;
    }

    // Calculate adjusted gross income
    $agi = $grossIncome - $appliedDeduction;
    if ($agi < 0) {
        $agi = 0;
    }

    // 2025 tax brackets
    $bracket10 = 0;
    $bracket12 = 0;
    $bracket22 = 0;
    $bracket24 = 0;
    $bracket32 = 0;
    $bracket35 = 0;
    $bracket37 = 0;

    // 10% bracket: $0 - $11,600
    if ($agi > 0) {
        $taxable = min($agi, 11600) - 0;
        $bracket10 = $taxable * 0.10;
    }

    // 12% bracket: $11,600 - $47,150
    if ($agi > 11600) {
        $taxable = min($agi, 47150) - 11600;
        $bracket12 = $taxable * 0.12;
    }

    // 22% bracket: $47,150 - $100,525
    if ($agi > 47150) {
        $taxable = min($agi, 100525) - 47150;
        $bracket22 = $taxable * 0.22;
    }

    // 24% bracket: $100,525 - $191,950
    if ($agi > 100525) {
        $taxable = min($agi, 191950) - 100525;
        $bracket24 = $taxable * 0.24;
    }

    // 32% bracket: $191,950 - $243,725
    if ($agi > 191950) {
        $taxable = min($agi, 243725) - 191950;
        $bracket32 = $taxable * 0.32;
    }

    // 35% bracket: $243,725 - $609,350
    if ($agi > 243725) {
        $taxable = min($agi, 609350) - 243725;
        $bracket35 = $taxable * 0.35;
    }

    // 37% bracket: over $609,350
    if ($agi > 609350) {
        $taxable = $agi - 609350;
        $bracket37 = $taxable * 0.37;
    }

    $totalTax = $bracket10 + $bracket12 + $bracket22 + $bracket24 + $bracket32 + $bracket35 + $bracket37;

    $pctOfGross = ($grossIncome > 0) ? ($totalTax / $grossIncome) * 100 : 0;
    $pctOfAgi = ($agi > 0) ? ($totalTax / $agi) * 100 : 0;
?>

<h2>Tax Calculator Results for <?php echo htmlspecialchars($name); ?></h2>

<p>Gross Income: $<?php echo number_format($grossIncome, 2); ?></p>
<p>Total Deductions: $<?php echo number_format($appliedDeduction, 2); ?>
    <?php if ($deductions < $standardDeduction) { ?>
        <em>(standard deduction applied)</em>
    <?php } ?>
</p>
<p>Adjusted Gross Income: $<?php echo number_format($agi, 2); ?></p>

<table>
    <tr>
        <th>Bracket</th>
        <th>Taxes Owed</th>
    </tr>
    <tr><td>10%</td><td>$<?php echo number_format($bracket10, 2); ?></td></tr>
    <tr><td>12%</td><td>$<?php echo number_format($bracket12, 2); ?></td></tr>
    <tr><td>22%</td><td>$<?php echo number_format($bracket22, 2); ?></td></tr>
    <tr><td>24%</td><td>$<?php echo number_format($bracket24, 2); ?></td></tr>
    <tr><td>32%</td><td>$<?php echo number_format($bracket32, 2); ?></td></tr>
    <tr><td>35%</td><td>$<?php echo number_format($bracket35, 2); ?></td></tr>
    <tr><td>37%</td><td>$<?php echo number_format($bracket37, 2); ?></td></tr>
    <tr><td><strong>Total Taxes Owed</strong></td><td><strong>$<?php echo number_format($totalTax, 2); ?></strong></td></tr>
</table>

<p>Taxes as percentage of gross income: <?php echo number_format($pctOfGross, 2); ?>%</p>
<p>Taxes as percentage of adjusted gross income: <?php echo number_format($pctOfAgi, 2); ?>%</p>

<?php } ?>

</body>
</html>