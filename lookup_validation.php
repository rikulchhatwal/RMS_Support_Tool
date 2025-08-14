<?php
include('db_connect.php');

// Get district list for dropdown
$districts = [];
$result = mysqli_query($conn, "SELECT DISTINCT dist_name FROM mandi_info ORDER BY dist_name ASC");
while ($row = mysqli_fetch_assoc($result)) {
    $districts[] = $row['dist_name'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Mandi Lookup</title>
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

        <div class="col-md-10 mt-4">
            <h3>Lookup Mandi by District and Name</h3>
            <form id="lookup-form">
                <div class="form-group">
                    <label for="district">District:</label>
                    <select class="form-control" id="district" name="district">
                        <option value="">Select District</option>
                        <?php foreach ($districts as $district): ?>
                            <option value="<?php echo $district; ?>"><?php echo $district; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="mandi_search">Mandi Name (min 4 letters):</label>
                    <input type="text" class="form-control" id="mandi_search" name="mandi_search">
                    <div id="mandi_results" class="list-group"></div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#mandi_search').on('input', function() {
        var district = $('#district').val();
        var mandi = $(this).val();

        if (mandi.length >= 4 && district !== '') {
            $.ajax({
                url: 'fetch_mandis.php',
                type: 'POST',
                data: {district: district, mandi: mandi},
                success: function(data) {
                    $('#mandi_results').html(data);
                }
            });
        } else {
            $('#mandi_results').empty();
        }
    });
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
