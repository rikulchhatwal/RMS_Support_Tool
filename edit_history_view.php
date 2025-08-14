<?php
// Page: edit_history_view.php
include('db_connect.php');

$query = "SELECT * FROM edit_log ORDER BY edited_at DESC LIMIT 100";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit History Log</title>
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

        <div class="col-md-10">
            <div class="container mt-4">
                <h3>Edit History - Last 100 Changes</h3>
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>RID</th>
                            <th>Column</th>
                            <th>Old Value</th>
                            <th>New Value</th>
                            <th>Editor</th>
                            <th>Timestamp</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo $row['date']; ?></td>
                            <td><?php echo $row['rid']; ?></td>
                            <td><?php echo $row['column_name']; ?></td>
                            <td><?php echo $row['old_value']; ?></td>
                            <td><?php echo $row['new_value']; ?></td>
                            <td><?php echo $row['edited_by']; ?></td>
                            <td><?php echo $row['edited_at']; ?></td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
