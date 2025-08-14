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
        AND (day_lif_direct + day_lif_open + day_lif_covered) > 0
        ORDER BY date DESC
    ";
    $result = mysqli_query($conn, $query);
    $entries = mysqli_fetch_all($result, MYSQLI_ASSOC);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Transfer Lifting</title>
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
        .btn-transfer { font-size: 14px; padding: 2px 8px; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row header-bar">
        <div class="col">
            <h4 class="mb-0">Punjab State Civil Supplies Corporation Limited</h4>
        </div>
    </div>
    <div class="row">
        <div class="col-md-2 sidebar">
            <h4 class="text-center mt-3">PUNSUP</h4>
            <a href="punsup_home.php">Dashboard</a>
            <a href="lookup_validation.php">Lookup Mandi</a>
            <a href="mandi_rid_lookup.php">Upload Tool</a>
            <a href="daylif_transfer_tool.php">Transfer Lifting</a>
            <a href="adjust_lifting_tool.php">Purchase & Arrival</a>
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

        <div class="col-md-10 mt-4">
            <h3>Transfer Lifting</h3>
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

            <?php if ($rid && $entries): ?>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Date</th><th>RID</th><th>Total (day_lif)</th>
                        <th>Direct</th><th>Open</th><th>Covered</th><th>Remarks</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($entries as $row): ?>
                    <tr>
                        <td><?php echo $row['date']; ?></td>
                        <td><?php echo $row['rid']; ?></td>
                        <td><?php echo $row['day_lif']; ?></td>
                        <?php foreach (['day_lif_direct', 'day_lif_open', 'day_lif_covered'] as $field): ?>
                        <td>
                            <div class="d-flex align-items-center">
                                <button type="button" class="btn btn-secondary btn-transfer" onclick="adjust('<?php echo $row['id']; ?>','<?php echo $field; ?>',-1)">-</button>
                                <input type="text" readonly class="form-control mx-1 text-center" style="width: 80px;" id="<?php echo $field . '_' . $row['id']; ?>" value="<?php echo $row[$field]; ?>">
                                <button type="button" class="btn btn-secondary btn-transfer" onclick="adjust('<?php echo $row['id']; ?>','<?php echo $field; ?>',1)">+</button>
                                <input type="checkbox" onclick="enableTick('<?php echo $row['id']; ?>','<?php echo $field; ?>')" style="margin-left:5px;">
                            </div>
                        </td>
                        <?php endforeach; ?>
                        <td><input type="text" class="form-control" id="remarks_<?php echo $row['id']; ?>" readonly></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <button class="btn btn-success" onclick="submitChanges()">Apply Transfers</button>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
let changes = {};
let availablePool = {};  // Track how much is available to redistribute per ID

function calculateAvailable(id) {
    const d = parseFloat(document.getElementById('day_lif_direct_' + id).value) || 0;
    const o = parseFloat(document.getElementById('day_lif_open_' + id).value) || 0;
    const c = parseFloat(document.getElementById('day_lif_covered_' + id).value) || 0;
    const total = d + o + c;
    const dayLif = parseFloat(document.querySelector(`td:has(#day_lif_direct_${id})`).previousElementSibling.textContent) || 0;
    availablePool[id] = dayLif - total;
}

function adjust(id, field, delta) {
    const input = document.getElementById(field + '_' + id);
    let currentVal = parseFloat(input.value) || 0;
    const newVal = currentVal + delta;

    if (newVal < 0) return;

    calculateAvailable(id);

    if (delta > 0 && availablePool[id] < delta) return;
    if (delta < 0) availablePool[id] -= delta;

    input.value = newVal.toFixed(2);
    recordChange(id);
}

function toggleWhole(id, targetField) {
    const fields = ['day_lif_direct', 'day_lif_open', 'day_lif_covered'];
    const targetInput = document.getElementById(targetField + '_' + id);

    for (let i = 0; i < fields.length; i++) {
        const sourceField = fields[i];
        if (sourceField !== targetField) {
            const sourceInput = document.getElementById(sourceField + '_' + id);
            const sourceVal = parseFloat(sourceInput.value) || 0;
            const targetVal = parseFloat(targetInput.value) || 0;
            const total = fields.reduce((sum, f) =>
                sum + (f === sourceField ? 0 : parseFloat(document.getElementById(f + '_' + id).value) || 0)
            , 0) + sourceVal;

            const dayLif = parseFloat(document.querySelector(`td:has(#${targetField}_${id})`).previousElementSibling.textContent);
            if (sourceVal > 0 && total <= dayLif) {
                targetInput.value = (targetVal + sourceVal).toFixed(2);
                sourceInput.value = "0.00";
                recordChange(id);
                break;
            }
        }
    }
}


function recordChange(id) {
    const d = parseFloat(document.getElementById('day_lif_direct_' + id).value) || 0;
    const o = parseFloat(document.getElementById('day_lif_open_' + id).value) || 0;
    const c = parseFloat(document.getElementById('day_lif_covered_' + id).value) || 0;
    changes[id] = { direct: d, open: o, covered: c };
    const remark = `Changed to Direct: ${d}, Open: ${o}, Covered: ${c}`;
    document.getElementById('remarks_' + id).value = remark;
}

function submitChanges() {
    const form = document.createElement('form');
    form.method = 'post';
    form.action = 'apply_transfer_changes.php';
    for (const id in changes) {
        ['direct', 'open', 'covered'].forEach(f => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = `${f}[${id}]`;
            input.value = changes[id][f];
            form.appendChild(input);
        });
    }
    document.body.appendChild(form);
    form.submit();
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
