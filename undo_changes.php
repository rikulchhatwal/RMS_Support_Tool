<?php
// Page: undo_changes.php
include('db_connect.php');

date_default_timezone_set("Asia/Kolkata");
$action = isset($_GET['action']) ? $_GET['action'] : '';
$now = date('Y-m-d H:i:s');
$today = date('Y-m-d');

$where = '';
switch ($action) {
    case 'last':
        $log = mysqli_query($conn, "SELECT * FROM edit_log ORDER BY edited_at DESC LIMIT 1");
        break;
    case 'today':
        $log = mysqli_query($conn, "SELECT * FROM edit_log WHERE DATE(edited_at) = '$today'");
        break;
    case '1hour':
        $one_hour_ago = date('Y-m-d H:i:s', strtotime('-1 hour'));
        $log = mysqli_query($conn, "SELECT * FROM edit_log WHERE edited_at >= '$one_hour_ago'");
        break;
    default:
        echo "<p>Invalid undo action.</p>";
        exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Undo Changes</title>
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
            <?php
            if (mysqli_num_rows($log) == 0) {
                echo "<p>No changes have been made.</p>";
            } else {
                $undoCount = 0;
                while ($entry = mysqli_fetch_assoc($log)) {
                    $id = (int)$entry['record_id'];
                    $column = $entry['column_name'];
                    $old_value = mysqli_real_escape_string($conn, $entry['old_value']);
                    $rid = (int)$entry['rid'];
                    $date = $entry['date'];

                    $sql = "UPDATE purchase_status SET $column = '$old_value' WHERE id = $id AND rid = $rid AND date = '$date'";
                    if (mysqli_query($conn, $sql)) {
                        $undoCount++;
                    }
                }
                echo "<p><strong>$undoCount</strong> changes reverted for action: $action</p>";
            }
            ?>

            <a href="edit_history_view.php">Back to Edit History</a>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
