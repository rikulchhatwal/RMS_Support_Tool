<?php
include('db_connect.php');
error_reporting(E_ALL);
ini_set('display_errors', 1);
date_default_timezone_set("Asia/Kolkata");
$current_year = date('Y');

$rid = isset($_POST['rid']) ? intval($_POST['rid']) : 0;
$adjust1 = isset($_POST['adjust1']) ? floatval($_POST['adjust1']) : 0;
$adjust2 = isset($_POST['adjust2']) ? floatval($_POST['adjust2']) : 0;
$manual_day_lif = isset($_POST['manual_day_lif']);

if (!$rid || !$adjust1 || !$adjust2) {
    die("Invalid input parameters.");
}

$query = "SELECT * FROM purchase_status WHERE rid = $rid AND YEAR(date) = '$current_year' AND enter_by != 'auto' ORDER BY date DESC LIMIT 100";
$result = mysqli_query($conn, $query);
if (!$result) die("Query failed: " . mysqli_error($conn));

$data = mysqli_fetch_all($result, MYSQLI_ASSOC);

$adjustments = [];
$remaining1 = abs($adjust1);
$remaining2 = abs($adjust2);

foreach ($data as $row) {
    if ($remaining1 <= 0 || $remaining2 <= 0) break;

    if ($row['day_lif'] == $row['day_lif_covered'] && $row['day_lif_covered'] > 1) {
        $change = min($row['day_lif_covered'] - 1, $remaining1, $remaining2);

        $adjustments[] = [
            'id' => $row['id'],
            'date' => $row['date'],
            'old_covered' => $row['day_lif_covered'],
            'old_day_lif' => $row['day_lif'],
            'new_covered' => $row['day_lif_covered'] - $change,
            'new_day_lif' => $row['day_lif'] - $change
        ];

        $remaining1 -= $change;
        $remaining2 -= $change;
    }
}

if (isset($_POST['confirm']) && $_POST['confirm'] == 'yes') {
    foreach ($adjustments as $adj) {
        $remarks = "Auto Adjusted day_lif_covered from {$adj['old_covered']} to {$adj['new_covered']}, day_lif from {$adj['old_day_lif']} to {$adj['new_day_lif']} on " . date('Y-m-d H:i:s');
        mysqli_query($conn, "UPDATE purchase_status SET day_lif_covered = {$adj['new_covered']}, day_lif = {$adj['new_day_lif']}, remarks = CONCAT(IFNULL(remarks,''), '\n$remarks') WHERE id = {$adj['id']}");
    }
    echo "<div class='alert alert-success'>Adjustments applied successfully.</div>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Covered Adjustment</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h4>Covered Adjustments for RID: <?php echo $rid; ?></h4>
    <?php if (!empty($adjustments)): ?>
        <form method="post">
            <input type="hidden" name="rid" value="<?php echo $rid; ?>">
            <input type="hidden" name="adjust1" value="<?php echo $adjust1; ?>">
            <input type="hidden" name="adjust2" value="<?php echo $adjust2; ?>">
            <input type="hidden" name="confirm" value="yes">
            <table class="table table-bordered">
                <thead><tr><th>Date</th><th>Old Covered</th><th>Old day_lif</th><th>New Covered</th><th>New day_lif</th></tr></thead>
                <tbody>
                <?php foreach ($adjustments as $adj): ?>
                    <tr>
                        <td><?php echo $adj['date']; ?></td>
                        <td><?php echo $adj['old_covered']; ?></td>
                        <td><?php echo $adj['old_day_lif']; ?></td>
                        <td><?php echo $adj['new_covered']; ?></td>
                        <td><?php echo $adj['new_day_lif']; ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <button class="btn btn-success" type="submit">Confirm Adjustments</button>
        </form>
    <?php else: ?>
        <div class="alert alert-warning">No valid entries found for adjustment.</div>
    <?php endif; ?>
</div>
</body>
</html>
