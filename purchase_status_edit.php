<?php
// include db_connect.php
include('db_connect.php');

$rid = isset($_GET['rid']) ? intval($_GET['rid']) : 0;
if (!$rid) {
    echo "<p>Invalid RID</p>";
    exit;
}

$query = "SELECT id, rid, date, day_pur, day_arrival, day_lif, day_lif_direct, day_lif_open, day_lif_covered, remarks FROM purchase_status WHERE rid = $rid ORDER BY date DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Purchase Status</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .sidebar {
            background-color: #0d6efd;
            height: 100vh;
            color: white;
        }
        .sidebar a, .sidebar .dropdown-toggle {
            color: white;
            display: block;
            padding: 10px;
            text-decoration: none;
        }
        .sidebar a:hover, .sidebar .dropdown-menu a:hover {
            background-color: #0b5ed7;
        }
        .dropdown-menu {
            background-color: #0d6efd;
        }
        .dropdown-menu a {
            color: white;
        }
        .dropdown-menu a:hover {
            background-color: #0b5ed7;
        }
        .header-bar {
            background-color: #0056b3;
            color: white;
            padding: 15px;
            text-align: center;
        }
        .warning { color: red; font-weight: bold; }
        .editable { background-color: #f9f9f9; }
    </style>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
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
            <h3>Purchase Status Editing for RID: <?php echo $rid; ?></h3>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Day Purchase</th>
                        <th>Day Arrival</th>
                        <th>Day Lifting</th>
                        <th>Lif. Direct</th>
                        <th>Lif. Open</th>
                        <th>Lif. Covered</th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr data-id="<?php echo $row['id']; ?>">
                        <td><?php echo $row['date']; ?></td>
                        <td contenteditable class="editable" data-field="day_pur"><?php echo $row['day_pur']; ?></td>
                        <td class="day_arrival"><?php echo $row['day_arrival']; ?></td>
                        <td class="day_lif"><?php echo $row['day_lif']; ?></td>
                        <td contenteditable class="editable" data-field="day_lif_direct"><?php echo $row['day_lif_direct']; ?></td>
                        <td contenteditable class="editable" data-field="day_lif_open"><?php echo $row['day_lif_open']; ?></td>
                        <td contenteditable class="editable" data-field="day_lif_covered"><?php echo $row['day_lif_covered']; ?></td>
                        <td class="remarks"><?php echo $row['remarks']; ?></td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    let previous = {};

    $('.editable').focus(function() {
        let value = $(this).text().trim();
        let field = $(this).data('field');
        let row = $(this).closest('tr');
        let id = row.data('id');
        if (!previous[id]) previous[id] = {};
        previous[id][field] = value;
    });

    $('.editable').blur(function() {
        let field = $(this).data('field');
        let row = $(this).closest('tr');
        let id = row.data('id');
        let newValue = parseFloat($(this).text().trim()) || 0;
        let oldValue = parseFloat(previous[id][field]) || 0;

        if (newValue < 0) {
            alert('Negative values not allowed.');
            $(this).text(oldValue);
            return;
        }

        let remarksCell = row.find('.remarks');
        let date = row.find('td:first').text();
        let dayArrivalCell = row.find('.day_arrival');
        let lifDirect = parseFloat(row.find('[data-field="day_lif_direct"]').text()) || 0;
        let lifOpen = parseFloat(row.find('[data-field="day_lif_open"]').text()) || 0;
        let lifCovered = parseFloat(row.find('[data-field="day_lif_covered"]').text()) || 0;
        let newLifTotal = lifDirect + lifOpen + lifCovered;

        if (field === 'day_pur') {
            let dayArrivalVal = parseFloat(dayArrivalCell.text()) || 0;
            let diff = newValue - oldValue;
            let updatedArrival = dayArrivalVal + diff;
            if (updatedArrival < 0) {
                alert('Resulting day_arrival would be negative. Undoing change.');
                $(this).text(oldValue);
                return;
            }
            dayArrivalCell.text(updatedArrival);
            remarksCell.append("\nChanged day_pur from " + oldValue + " to " + newValue + " on " + date);
        }

        if (["day_lif_direct", "day_lif_open", "day_lif_covered"].includes(field)) {
            if (newLifTotal < 0) {
                alert('day_lif total cannot be negative.');
                $(this).text(oldValue);
                return;
            }
            row.find('.day_lif').text(newLifTotal);
            if (newLifTotal > 1000) alert('Warning: day_lif exceeds threshold (1000)');
            remarksCell.append("\nUpdated " + field + " from " + oldValue + " to " + newValue + " on " + date);
        }
    });
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
