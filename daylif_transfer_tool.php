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
        #previewModal .modal-dialog { max-width: 800px; }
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
            <a href="mandi_rid_lookup.php">Upload RID</a>
            <a href="daylif_transfer_tool.php">Transfer Lifting</a>
            <a href="adjust_lifting_tool.php">Purchase & Arrival</a>
            <a href="suggest_lifting_tool.php">Total Purchase & Lifting</a>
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
            <h3>Transfer Lifting</h3>
            <form method="post">
                <div class="mb-3 row">
                    <label class="col-sm-2 col-form-label">Enter RID:</label>
                    <div class="col-sm-4"><input type="number" class="form-control" name="rid" value="<?php echo $rid; ?>" required></div>
                    <div class="col-sm-2"><button type="submit" class="btn btn-primary">Fetch</button></div>
                </div>
            </form>

            <?php if ($rid && $entries): ?>
            <form method="post" action="apply_transfer_changes.php" onsubmit="return confirmPreview();">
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
                        <?php foreach (['direct','open','covered'] as $type): 
                            $field = 'day_lif_' . $type;
                        ?>
                        <td>
                            <div class="d-flex align-items-center">
                                <button type="button" class="btn btn-secondary btn-transfer" onclick="adjust('<?php echo $row['id']; ?>','<?php echo $type; ?>',-1)">-</button>
                                <input type="text" readonly class="form-control mx-1 text-center" style="width: 80px;" name="<?php echo $type; ?>[<?php echo $row['id']; ?>]" id="<?php echo $type . '_' . $row['id']; ?>" value="<?php echo $row[$field]; ?>">
                                <button type="button" class="btn btn-secondary btn-transfer" onclick="adjust('<?php echo $row['id']; ?>','<?php echo $type; ?>',1)">+</button>
                                <button type="button" class="btn btn-warning btn-transfer" onclick="moveFull('<?php echo $row['id']; ?>','<?php echo $type; ?>')">⇆</button>
                            </div>
                        </td>
                        <?php endforeach; ?>
                        <td><input type="text" class="form-control" name="remarks[<?php echo $row['id']; ?>]" id="remarks_<?php echo $row['id']; ?>" readonly></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <button type="button" class="btn btn-info" onclick="previewChanges()">Preview Changes</button>
            <button type="submit" class="btn btn-success">Apply Transfers</button>
            </form>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Preview Modal -->
<div class="modal fade" id="previewModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Preview Changes</h5></div>
      <div class="modal-body" id="previewBody"></div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary" onclick="document.forms[1].submit();">Confirm & Apply</button>
      </div>
    </div>
  </div>
</div>

<script>
function adjust(id, target, delta) {
    let total = 0;
    const max = parseFloat(document.querySelector(`#${target}_${id}`).closest('tr').children[2].textContent);
    ['direct','open','covered'].forEach(type => {
        let v = parseFloat(document.getElementById(type + '_' + id).value) || 0;
        if (type === target) v += delta;
        total += v;
    });
    if (total > max || parseFloat(document.getElementById(target + '_' + id).value) + delta < 0) return;
    const input = document.getElementById(target + '_' + id);
    input.value = (parseFloat(input.value) + delta).toFixed(2);
    updateRemarks(id);
}

function moveFull(id, target) {
    const totalField = parseFloat(document.querySelector(`#${target}_${id}`).closest('tr').children[2].textContent);
    let otherSum = 0;
    ['direct','open','covered'].forEach(type => {
        if (type !== target) {
            otherSum += parseFloat(document.getElementById(type + '_' + id).value) || 0;
        }
    });
    const remaining = totalField - otherSum;
    if (remaining < 0) return;
    ['direct','open','covered'].forEach(type => {
        document.getElementById(type + '_' + id).value = (type === target ? remaining.toFixed(2) : '0.00');
    });
    updateRemarks(id);
}

function updateRemarks(id) {
    const d = document.getElementById('direct_' + id).value;
    const o = document.getElementById('open_' + id).value;
    const c = document.getElementById('covered_' + id).value;
    document.getElementById('remarks_' + id).value = "Changed to Direct: " + d + ", Open: " + o + ", Covered: " + c;
}

function previewChanges() {
    var msg = "<ul>";
    document.querySelectorAll("input[id^=remarks_]").forEach(function(input) {
        if (input.value.trim()) {
            var id = input.id.split("_")[1];
            msg += "<li>ID " + id + ": " + input.value + "</li>";
        }
    });
    msg += "</ul>";
    document.getElementById("previewBody").innerHTML = msg;
    var modal = new bootstrap.Modal(document.getElementById('previewModal'));
    modal.show();
}

function confirmPreview() {
    return confirm('You are about to apply the transfers. Proceed?');
}
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
