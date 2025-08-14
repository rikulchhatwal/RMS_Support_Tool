<?php
include('db_connect.php');
date_default_timezone_set("Asia/Kolkata");
$current_year = date('Y');

$rid = isset($_POST['rid']) ? intval($_POST['rid']) : 0;
$entries = [];

if ($rid > 0) {
    $query = "
        SELECT id, date, rid, day_lif, day_lif_direct, day_lif_open, day_lif_covered
        FROM purchase_status
        WHERE enter_by != 'auto' AND YEAR(date) = '$current_year' AND rid = $rid
        ORDER BY date DESC
        LIMIT 50
    ";
    $result = mysqli_query($conn, $query);
    $entries = mysqli_fetch_all($result, MYSQLI_ASSOC);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Adjust Lifting Tool</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar { background-color: #0d6efd; height: 100vh; color: white; }
        .sidebar a, .sidebar .dropdown-toggle { color: white; display: block; padding: 10px; text-decoration: none; }
        .sidebar a:hover, .sidebar .dropdown-menu a:hover { background-color: #0b5ed7; }
        .dropdown-menu { background-color: #0d6efd; }
        .dropdown-menu a { color: white; }
        .dropdown-menu a:hover { background-color: #0b5ed7; }
        .header-bar { background-color: #0056b3; color: white; padding: 15px; text-align: center; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row header-bar">
        <div class="col"><h4 class="mb-0">Punjab State Civil Supplies Corporation Limited</h4></div>
    </div>
    <div class="row">
        <div class="col-md-2 sidebar">
            <h4 class="text-center mt-3">PUNSUP</h4>
            <a href="punsup_home.php">Dashboard</a>
            <a href="lookup_validation.php">Lookup Mandi</a>
            <a href="mandi_rid_lookup.php">Upload Tool</a>
            <div class="dropdown">
                <a class="dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Undo</a>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="undo_changes.php?action=last">Undo Last Change</a></li>
                    <li><a class="dropdown-item" href="undo_changes.php?action=today">Undo Today's Changes</a></li>
                    <li><a class="dropdown-item" href="undo_changes.php?action=1hour">Undo Last Hour</a></li>
                </ul>
            </div>
            <a href="edit_history_view.php">History</a>
        </div>

        <div class="col-md-10 mt-4">
            <h3>Adjust Lifting Figures (Preview)</h3>

            <form method="post">
                <div class="mb-3 row">
                    <label class="col-sm-2 col-form-label">Enter RID:</label>
                    <div class="col-sm-4">
                        <input type="number" class="form-control" name="rid" required>
                    </div>
                    <div class="col-sm-2">
                        <button type="submit" class="btn btn-primary">Fetch</button>
                    </div>
                </div>
            </form>

            <form method="post" id="adjustForm">
                <input type="hidden" name="rid" value="<?php echo $rid; ?>">
                <div class="row mb-3">
                    <div class="col-md-5">
                        <label>Field 1 to Adjust:</label>
                        <select class="form-control" name="field1" id="field1" onchange="autoSelectField2()">
                            <option value="">--Select--</option>
                            <option value="day_lif">day_lif</option>
                            <option value="day_lif_direct">day_lif_direct</option>
                            <option value="day_lif_open">day_lif_open</option>
                            <option value="day_lif_covered">day_lif_covered</option>
                            <option value="day_pur">day_pur</option>
                            <option value="day_arrival">day_arrival</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label>Adjustment:</label>
                        <input type="number" step="0.01" class="form-control" name="adjust1" id="adjust1" oninput="syncAdjustments()">
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="manual_day_lif" id="manual_day_lif">
                            <label class="form-check-label" for="manual_day_lif">I will manually adjust day_lif</label>
                        </div>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-5">
                        <label>Field 2 to Adjust:</label>
                        <select class="form-control" name="field2" id="field2">
                            <option value="">--Select--</option>
                            <option value="day_lif">day_lif</option>
                            <option value="day_lif_direct">day_lif_direct</option>
                            <option value="day_lif_open">day_lif_open</option>
                            <option value="day_lif_covered">day_lif_covered</option>
                            <option value="day_pur">day_pur</option>
                            <option value="day_arrival">day_arrival</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label>Adjustment:</label>
                        <input type="number" step="0.01" class="form-control" name="adjust2" id="adjust2">
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-success mt-4">Suggest Adjustments</button>
                    </div>
                </div>
            </form>

            <?php if ($rid && $entries): ?>
            <h5>Latest Entries Preview</h5>
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>RID</th>
                        <th>day_lif</th>
                        <th>direct</th>
                        <th>open</th>
                        <th>covered</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($entries as $row): ?>
                    <tr>
                        <td><?php echo $row['date']; ?></td>
                        <td><?php echo $row['rid']; ?></td>
                        <td><?php echo $row['day_lif']; ?></td>
                        <td><?php echo $row['day_lif_direct']; ?></td>
                        <td><?php echo $row['day_lif_open']; ?></td>
                        <td><?php echo $row['day_lif_covered']; ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>
    </div>
</div>
<script>
function autoSelectField2() {
    const field1 = document.getElementById('field1').value;
    const field2 = document.getElementById('field2');
    if (['day_lif_direct', 'day_lif_open', 'day_lif_covered'].includes(field1)) {
        field2.value = 'day_lif';
    } else if (field1 === 'day_pur') {
        field2.value = 'day_arrival';
    }
    syncAdjustments();
}

function syncAdjustments() {
    const f1 = document.getElementById('field1').value;
    const f2 = document.getElementById('field2').value;
    if ((f1 === 'day_pur' && f2 === 'day_arrival') || (f1 === 'day_arrival' && f2 === 'day_pur')) {
        document.getElementById('adjust2').value = document.getElementById('adjust1').value;
    }
}

document.getElementById('adjustForm').addEventListener('submit', function(e) {
    const f1 = document.getElementById('field1').value;
    const f2 = document.getElementById('field2').value;
    if ((f1 === 'day_lif_open' && f2 === 'day_lif') || (f1 === 'day_lif' && f2 === 'day_lif_open')) {
        this.action = 'suggest_adjust_open.php';
    } else if ((f1 === 'day_lif_direct' && f2 === 'day_lif') || (f1 === 'day_lif' && f2 === 'day_lif_direct')) {
        this.action = 'suggest_adjust_direct.php';
    } else if ((f1 === 'day_lif_covered' && f2 === 'day_lif') || (f1 === 'day_lif' && f2 === 'day_lif_covered')) {
        this.action = 'suggest_adjust_covered.php';
    } else {
        this.action = 'suggest_layout.php';
    }
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
