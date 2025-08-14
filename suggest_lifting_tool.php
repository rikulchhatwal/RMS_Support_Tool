<?php
include('db_connect.php');
date_default_timezone_set("Asia/Kolkata");
$current_year = date('Y');

$rid = isset($_POST['rid']) ? intval($_POST['rid']) : 0;
$target_field = isset($_POST['target_field']) ? $_POST['target_field'] : '';
$target_value = isset($_POST['target_value']) ? floatval($_POST['target_value']) : 0;

$totals = ['day_pur' => 0, 'day_lif' => 0];
$suggestions = [];

if ($rid) {
    $res = mysqli_query($conn, "SELECT * FROM purchase_status WHERE rid = $rid AND YEAR(date) = $current_year ORDER BY date DESC");
    while ($row = mysqli_fetch_assoc($res)) {
        $totals['day_pur'] += floatval($row['day_pur']);
        $totals['day_lif'] += floatval($row['day_lif']);
    }
}

if ($rid && $target_field && $target_value > 0 && in_array($target_field, ['day_pur', 'day_lif_open', 'day_lif_direct', 'day_lif_covered'])) {
    $res = mysqli_query($conn, "SELECT * FROM purchase_status WHERE rid = $rid AND YEAR(date) = $current_year ORDER BY date DESC");

    $current_total = $target_field === 'day_pur' ? $totals['day_pur'] : $totals['day_lif'];
    $diff = round($target_value - $current_total, 2);
    $adjustment = abs($diff);
    $direction = ($diff > 0) ? 'increase' : 'reduce';

    while ($row = mysqli_fetch_assoc($res)) {
        if ($adjustment <= 0) break;

        if ($target_field === 'day_pur' && floatval($row['day_pur']) == floatval($row['day_arrival']) && floatval($row['day_pur']) > 0) {
            $old = floatval($row['day_pur']);
            $change = min($adjustment, $old - 1);
            if ($change > 0) {
                $suggestions[] = [
                    'date' => $row['date'],
                    'rid' => $row['rid'],
                    'field' => 'day_pur',
                    'old' => $old,
                    'change' => ($direction == 'reduce' ? -$change : $change),
                    'new' => ($direction == 'reduce' ? $old - $change : $old + $change),
                    'remark' => $direction
                ];
                $adjustment -= $change;
            }
        }

        if (in_array($target_field, ['day_lif_open', 'day_lif_direct', 'day_lif_covered'])) {
            $field_val = floatval($row[$target_field]);
            $day_lif = floatval($row['day_lif']);
            $other_fields = [];

            $sum_fields = 0;
            foreach (['day_lif_open', 'day_lif_direct', 'day_lif_covered'] as $field) {
                if ($field != $target_field) {
                    $other_val = floatval($row[$field]);
                    if ($other_val > 0) {
                        $other_fields[] = "$field: $other_val";
                        $sum_fields += $other_val;
                    }
                }
            }

            if (($field_val + $sum_fields) == $day_lif && $field_val > 0) {
                $change = min($adjustment, $field_val - 1);
                if ($change > 0) {
                    $suggestions[] = [
                        'date' => $row['date'],
                        'rid' => $row['rid'],
                        'field' => $target_field,
                        'old' => $field_val,
                        'change' => ($direction == 'reduce' ? -$change : $change),
                        'new' => ($direction == 'reduce' ? $field_val - $change : $field_val + $change),
                        'remark' => $direction,
                        'others' => implode(', ', $other_fields)
                    ];
                    $adjustment -= $change;
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Suggestion Tool</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .sidebar {
            background-color: #007bff;
            min-height: 100vh;
            padding-top: 20px;
        }
        .sidebar a, .dropdown-toggle {
            color: white;
            display: block;
            padding: 10px;
            text-decoration: none;
        }
        .sidebar a:hover, .dropdown-menu a:hover {
            background-color: #0056b3;
            color: white;
        }
        .dropdown-menu {
            background-color: #007bff;
        }
        .dropdown-menu .dropdown-item {
            color: white;
        }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row header-bar bg-primary text-white p-3">
        <div class="col">
            <h4 class="mb-0 text-center">Punjab State Civil Supplies Corporation Limited</h4>
        </div>
    </div>
    <div class="row">
        <div class="col-md-2 sidebar">
            <h4 class="text-center text-white">PUNSUP</h4>
            <a href="punsup_home.php">Dashboard</a>
            <a href="lookup_validation.php">Lookup Mandi</a>
            <a href="mandi_rid_lookup.php">Upload RID</a>
            <a href="daylif_transfer_tool.php">Transfer Lifting</a>
            <a href="adjust_lifting_tool.php">Purchase & Arrival</a>
            <a href="suggest_lifting_tool.php">Total Purchase & Lifting</a>
            <div class="dropdown">
                <a class="dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Undo</a>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="undo_changes.php?action=last">Undo Last Change</a></li>
                    <li><a class="dropdown-item" href="undo_changes.php?action=today">Undo Today's Changes</a></li>
                    <li><a class="dropdown-item" href="undo_changes.php?action=1hour">Undo Last Hour</a></li>
                </ul>
            </div>
            <a href="edit_history_view.php">History</a>
        </div>
        <div class="col-md-10 p-4">
            

            <h3 class="text-center">Suggestion Tool</h3>
            <form method="post" class="row g-3">
                <div class="col-md-2">
                    <label class="form-label">Enter RID:</label>
                    <input type="number" name="rid" value="<?php echo $rid; ?>" class="form-control" required>
                </div>
                <div class="col-md-2 mt-4">
                    <button type="submit" class="btn btn-primary">Check</button>
                </div>

                <?php if ($rid): ?>
                    <div class="col-md-12 mt-3">
                        <p><strong>Total Purchase:</strong> <?php echo number_format($totals['day_pur'], 2); ?> &nbsp;&nbsp;
                           <strong>Total Lifting:</strong> <?php echo number_format($totals['day_lif'], 2); ?></p>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Target Field:</label>
                        <select name="target_field" class="form-select" required>
                            <option value="">Select</option>
                            <option value="day_pur" <?php if ($target_field == 'day_pur') echo 'selected'; ?>>day_pur</option>
                            <option value="day_lif_open" <?php if ($target_field == 'day_lif_open') echo 'selected'; ?>>day_lif_open</option>
                            <option value="day_lif_direct" <?php if ($target_field == 'day_lif_direct') echo 'selected'; ?>>day_lif_direct</option>
                            <option value="day_lif_covered" <?php if ($target_field == 'day_lif_covered') echo 'selected'; ?>>day_lif_covered</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Target Value:</label>
                        <input type="text" name="target_value" value="<?php echo $target_value; ?>" class="form-control" required>
                    </div>
                    <div class="col-md-2 mt-4">
                        <button type="submit" class="btn btn-success">Suggest</button>
                    </div>
                <?php endif; ?>
            </form>

            <?php if (!empty($suggestions)): ?>
                <form action="export_suggestions_excel.php" method="post">
                    <input type="hidden" name="rid" value="<?php echo $rid; ?>">
                    <input type="hidden" name="target_field" value="<?php echo $target_field; ?>">
                    <input type="hidden" name="target_value" value="<?php echo $target_value; ?>">
                    <button type="submit" class="btn btn-outline-success mt-4">Download as Excel</button>
                </form>
                <table class="table table-bordered mt-3">
                    <thead>
                        <tr>
                            <th>Date</th><th>RID</th><th>Field</th><th>Old</th><th>Change</th><th>New</th><th>Other Fields</th><th>Remark</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($suggestions as $s): ?>
                        <tr class="<?php echo $s['remark'] == 'increase' ? 'table-success' : 'table-danger'; ?>">
                            <td><?php echo $s['date']; ?></td>
                            <td><?php echo $s['rid']; ?></td>
                            <td><?php echo $s['field']; ?></td>
                            <td><?php echo $s['old']; ?></td>
                            <td><?php echo $s['change']; ?></td>
                            <td><?php echo $s['new']; ?></td>
                            <td><?php echo isset($s['others']) ? $s['others'] : ''; ?></td>
                            <td><?php echo ucfirst($s['remark']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
