<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Adjustment Suggestions</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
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
            function render_table($title, $rows) {
                $total_old = 0; $total_change = 0; $total_new = 0;
                echo "<h5 class='text-center'>" . strtoupper($title) . " Adjustments</h5>";
                echo "<table class='table table-bordered'>";
                echo "<thead><tr><th>Date</th><th>RID</th><th>Old</th><th>Change</th><th>New</th></tr></thead><tbody>";
                foreach ($rows as $r) {
                    $total_old += $r['old'];
                    $total_change += $r['change'];
                    $total_new += $r['new'];
                    echo "<tr>";
                    echo "<td>{$r['date']}</td>";
                    echo "<td>{$r['rid']}</td>";
                    echo "<td>{$r['old']}</td>";
                    echo "<td>{$r['change']}</td>";
                    echo "<td>{$r['new']}</td>";
                    echo "</tr>";
                }
                echo "<tr class='table-secondary fw-bold'>";
                echo "<td colspan='2'>Total</td>";
                echo "<td>" . round($total_old, 2) . "</td>";
                echo "<td>" . round($total_change, 2) . "</td>";
                echo "<td>" . round($total_new, 2) . "</td>";
                echo "</tr>";
                echo "</tbody></table>";
            }

            if (!empty($open_rows)) render_table('day_lif_open', $open_rows);
            if (!empty($covered_rows)) render_table('day_lif_covered', $covered_rows);
            if (!empty($direct_rows)) render_table('day_lif_direct', $direct_rows);
            if (!empty($day_lif_rows)) render_table('day_lif', $day_lif_rows);
            ?>

            <button class="btn btn-primary" onclick="alert('Confirm action to be implemented')">Confirm & Apply Adjustments</button>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
