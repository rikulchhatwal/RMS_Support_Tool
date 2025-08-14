<?php
include('db_connect.php');
date_default_timezone_set("Asia/Kolkata");
$current_year = date('Y');

$rid = isset($_POST['rid']) ? intval($_POST['rid']) : 0;
$field1 = isset($_POST['field1']) ? $_POST['field1'] : '';
$adjust1 = isset($_POST['adjust1']) ? floatval($_POST['adjust1']) : 0;
$field2 = isset($_POST['field2']) ? $_POST['field2'] : '';
$adjust2 = isset($_POST['adjust2']) ? floatval($_POST['adjust2']) : 0;
$manual_day_lif = false;

$adjustments = array();

if ($rid && ($adjust1 != 0 || $adjust2 != 0)) {
    $query = "
        SELECT id, date, rid, day_lif, day_lif_direct, day_lif_open, day_lif_covered, day_pur, day_arrival
        FROM purchase_status
        WHERE rid = $rid AND enter_by != 'auto' AND YEAR(date) = '$current_year'
        ORDER BY date DESC
        LIMIT 100
    ";
    $result = mysqli_query($conn, $query);
    if (!$result) {
        die("Query Failed: " . mysqli_error($conn));
    }
    $entries = mysqli_fetch_all($result, MYSQLI_ASSOC);

    function distribute_adjustment($entries, $field, $amount, $respect_daylif) {
        $adj = array();
        $remaining = $amount;
        $dates_used = array();

        foreach ($entries as $row) {
            if ($remaining == 0) break;

            if (in_array($field, array('day_lif_direct', 'day_lif_open', 'day_lif_covered'))) {
                if ($row['day_lif'] == $row[$field] && $row[$field] > 0 && !in_array($row['date'], $dates_used)) {
                    $change = min($remaining, $row[$field] - 1);
                    if ($change > 0) {
                        $adj[] = array(
                            'id' => $row['id'],
                            'date' => $row['date'],
                            'rid' => $row['rid'],
                            'day_lif' => $row['day_lif'],
                            'field' => $field,
                            'old' => $row[$field],
                            'change' => -$change,
                            'new' => $row[$field] - $change,
                            'pair' => true,
                            'old_day_lif' => $row['day_lif'],
                            'new_day_lif' => $row['day_lif'] - $change
                        );
                        $remaining -= $change;
                        $dates_used[] = $row['date'];
                    }
                }
            } elseif ($field == 'day_lif') {
                foreach (array('day_lif_direct', 'day_lif_open', 'day_lif_covered') as $subfield) {
                    if ($row['day_lif'] == $row[$subfield] && $row['day_lif'] > 0 && !in_array($row['date'], $dates_used)) {
                        $change = min($remaining, $row['day_lif'] - 1);
                        if ($change > 0) {
                            $adj[] = array(
                                'id' => $row['id'],
                                'date' => $row['date'],
                                'rid' => $row['rid'],
                                'day_lif' => $row['day_lif'],
                                'field' => $field,
                                'old' => $row['day_lif'],
                                'change' => -$change,
                                'new' => $row['day_lif'] - $change,
                                'pair' => true,
                                'paired_field' => $subfield,
                                'old_paired' => $row[$subfield],
                                'new_paired' => $row[$subfield] - $change
                            );
                            $remaining -= $change;
                            $dates_used[] = $row['date'];
                            break;
                        }
                    }
                }
            } elseif (in_array($field, array('day_pur', 'day_arrival'))) {
                if ($row['day_pur'] == $row['day_arrival'] && $row[$field] > 0 && !in_array($row['date'], $dates_used)) {
                    $change = min($remaining, $row[$field] - 1);
                    if ($change > 0) {
                        $adj[] = array(
                            'id' => $row['id'],
                            'date' => $row['date'],
                            'rid' => $row['rid'],
                            'day_lif' => $row['day_lif'],
                            'field' => $field,
                            'old' => $row[$field],
                            'change' => -$change,
                            'new' => $row[$field] - $change
                        );
                        $remaining -= $change;
                        $dates_used[] = $row['date'];
                    }
                }
            }
        }
        return $adj;
    }

    if ($adjust1 != 0 && $field1) {
        $adjustments[$field1] = distribute_adjustment($entries, $field1, abs($adjust1), !$manual_day_lif);
        if ($adjust1 > 0) {
            foreach ($adjustments[$field1] as &$a) {
                $a['change'] = abs($a['change']);
                $a['new'] = $a['old'] + $a['change'];
                if (isset($a['new_day_lif'])) {
                    $a['new_day_lif'] = $a['old_day_lif'] + $a['change'];
                }
                if (isset($a['new_paired'])) {
                    $a['new_paired'] = $a['old_paired'] + $a['change'];
                }
            }
        }
    }

    if ($adjust2 != 0 && $field2) {
        $adjustments[$field2] = distribute_adjustment($entries, $field2, abs($adjust2), !$manual_day_lif);
        if ($adjust2 > 0) {
            foreach ($adjustments[$field2] as &$a) {
                $a['change'] = abs($a['change']);
                $a['new'] = $a['old'] + $a['change'];
                if (isset($a['new_day_lif'])) {
                    $a['new_day_lif'] = $a['old_day_lif'] + $a['change'];
                }
                if (isset($a['new_paired'])) {
                    $a['new_paired'] = $a['old_paired'] + $a['change'];
                }
            }
        }
    }
}
?>
<!-- HTML output remains same -->

<!-- HTML output remains same (not shown here to conserve space) -->


<!DOCTYPE html>
<html>
<head>
    <title>Adjustment Suggestions</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script>
    function confirmAdjustments() {
        if (confirm("Are you sure you want to apply these adjustments?")) {
            var form = document.createElement('form');
            form.method = 'POST';
            form.action = '';
            <?php
            foreach (['rid','field1','adjust1','field2','adjust2'] as $var) {
                echo "var input = document.createElement('input');\n";
                echo "input.type = 'hidden';\n";
                echo "input.name = '$var';\n";
                echo "input.value = '" . (isset($_POST[$var]) ? $_POST[$var] : '') . "';\n";
                echo "form.appendChild(input);\n";
            }
            ?>
            var conf = document.createElement('input');
            conf.type = 'hidden';
            conf.name = 'confirm';
            conf.value = 'yes';
            form.appendChild(conf);
            document.body.appendChild(form);
            form.submit();
        }

        document.addEventListener('DOMContentLoaded', function () {
            var field1 = "<?php echo $field1; ?>";
            var field2 = "<?php echo $field2; ?>";
            var input1 = document.querySelector('input[name="adjust1"]');
            var input2 = document.querySelector('input[name="adjust2"]');
            if ((field1 === 'day_pur' && field2 === 'day_arrival') || (field1 === 'day_arrival' && field2 === 'day_pur')) {
                input1.addEventListener('input', function () {
                    input2.value = input1.value;
                });
            }
        });
    </script>
</head>
<body>
<div class="container-fluid">
    <div class="row header-bar bg-primary text-white p-3">
        <div class="col">
            <h4 class="mb-0 text-center">Punjab State Civil Supplies Corporation Limited</h4>
        </div>
    </div>
    <div class="row">
        <div class="col-md-2 sidebar bg-primary text-white">
            <h4 class="text-center mt-3">PUNSUP</h4>
            <a href="punsup_home.php" class="text-white d-block p-2">Dashboard</a>
            <a href="lookup_validation.php" class="text-white d-block p-2">Lookup Mandi</a>
            <a href="mandi_rid_lookup.php" class="text-white d-block p-2">Upload Tool</a>
            <div class="dropdown">
                <a class="dropdown-toggle text-white d-block p-2" href="#" role="button" data-bs-toggle="dropdown">Undo</a>
                <ul class="dropdown-menu bg-primary">
                    <li><a class="dropdown-item text-white" href="undo_changes.php?action=last">Undo Last Change</a></li>
                    <li><a class="dropdown-item text-white" href="undo_changes.php?action=today">Undo Today's Changes</a></li>
                    <li><a class="dropdown-item text-white" href="undo_changes.php?action=1hour">Undo Last Hour</a></li>
                </ul>
            </div>
            <a href="edit_history_view.php" class="text-white d-block p-2">History</a>
        </div>

        <div class="col-md-10 mt-4">
            <h3 class="text-center">Adjustment Suggestions</h3>
            <?php
            foreach ($adjustments as $field => $adjust_rows):
				$totals = ['old' => 0, 'change' => 0, 'new' => 0];
				foreach ($adjust_rows as $adj):
					$totals['old'] += $adj['old'];
					$totals['change'] += $adj['change'];
					$totals['new'] += $adj['new'];
				endforeach;

            ?>
                <h5 class="text-center"><?php echo strtoupper($field); ?> Adjustments</h5>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Date</th><th>RID</th><th>Old</th><th>Change</th><th>New</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($adjust_rows as $adj): ?>
                        <tr>
                            <td><?php echo $adj['date']; ?></td>
                            <td><?php echo $adj['rid']; ?></td>
                            <td><?php echo $adj['old']; ?></td>
                            <td><?php echo $adj['change']; ?></td>
                            <td><?php echo $adj['new']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <tr class="table-secondary fw-bold">
                        <td colspan="2">Total</td>
                        <td><?php echo $totals['old']; ?></td>
                        <td><?php echo $totals['change']; ?></td>
                        <td><?php echo $totals['new']; ?></td>
                    </tr>
                    </tbody>
                </table>
            <?php endforeach; ?>

            <?php if (!empty($adjustments)): ?>
                <button class="btn btn-primary" onclick="confirmAdjustments()">Confirm & Apply Adjustments</button>
            <?php endif; ?>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
