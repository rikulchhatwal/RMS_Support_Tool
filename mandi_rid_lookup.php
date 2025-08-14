<?php
// Page: mandi_rid_lookup.php
include('db_connect.php');

// Handle upload and parse Excel using SimpleXLSX (compatible with PHP 5.6)
require_once('SimpleXLSX.php');
use Shuchkin\SimpleXLSX;

$results = [];
$error = '';

if (isset($_POST['upload']) && isset($_FILES['mandi_file']['tmp_name'])) {
    if ($xlsx = SimpleXLSX::parse($_FILES['mandi_file']['tmp_name'])) {
        foreach ($xlsx->rows() as $index => $row) {
            if ($index === 0) continue; // Skip header
            $mandi_name = trim($row[0]);
            if ($mandi_name === '') continue;

            $safe_mandi = mysqli_real_escape_string($conn, $mandi_name);
            $query = "SELECT mid, dist_name FROM mandi_info WHERE mandi_name LIKE '%$safe_mandi%' LIMIT 1";
            $res = mysqli_query($conn, $query);
            if ($match = mysqli_fetch_assoc($res)) {
                $results[] = [
                    'mandi_name' => $mandi_name,
                    'mid' => $match['mid'],
                    'district' => $match['dist_name']
                ];
            } else {
                $results[] = [
                    'mandi_name' => $mandi_name,
                    'mid' => 'Not Found',
                    'district' => 'Unknown'
                ];
            }
        }
    } else {
        $error = SimpleXLSX::parseError();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Mandi RID Lookup</title>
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

        <div class="col-md-10">
            <div class="container mt-4">
                <h3>Upload Mandi List (.xlsx) to Get RIDs</h3>
                <p><strong>Upload Format:</strong> First column must be <code>mandi_name</code>, with a header row.</p>

                <form method="post" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="mandi_file">Select .xlsx File:</label>
                        <input type="file" name="mandi_file" class="form-control" required>
                    </div>
                    <button type="submit" name="upload" class="btn btn-primary">Upload & Match</button>
                </form>

                <?php if ($error): ?>
                    <div class="alert alert-danger">Error: <?php echo $error; ?></div>
                <?php endif; ?>

                <?php if ($results): ?>
                    <h4>Matched Results</h4>
                    <table class="table table-bordered">
                        <thead><tr><th>Mandi Name</th><th>RID (mid)</th><th>District</th></tr></thead>
                        <tbody>
                        <?php foreach ($results as $row): ?>
                            <tr>
                                <td><?php echo $row['mandi_name']; ?></td>
                                <td><?php echo $row['mid']; ?></td>
                                <td><?php echo $row['district']; ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>

                    <form method="post" action="export_xlsx.php">
                        <input type="hidden" name="data" value='<?php echo json_encode($results); ?>'>
                        <button type="submit" class="btn btn-success">Download .xlsx</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
