<?php
include('db_connect.php');
date_default_timezone_set("Asia/Kolkata");
$current_year = date('Y');

// Totals
$purchase_q = mysqli_query($conn, "SELECT SUM(day_pur) as total_pur FROM purchase_status WHERE YEAR(date) = '$current_year'");
$purchase_r = mysqli_fetch_assoc($purchase_q);
$total_purchase = round($purchase_r['total_pur'], 2);

$lifting_q = mysqli_query($conn, "SELECT SUM(day_lif) as total_lif FROM purchase_status WHERE YEAR(date) = '$current_year'");
$lifting_r = mysqli_fetch_assoc($lifting_q);
$total_lifting = round($lifting_r['total_lif'], 2);

// Incomplete lifting mandis
$mandi_rows = [];

$mandi_q = mysqli_query($conn, "
    SELECT ps.rid, 
           SUM(ps.day_pur) AS total_purchase, 
           SUM(ps.day_lif) AS total_lifting,
           ROUND((SUM(ps.day_lif)/SUM(ps.day_pur))*100,2) as percent,
           mi.mandi_name,
           mi.dist_name
    FROM purchase_status ps
    LEFT JOIN mandi_info mi ON ps.rid = mi.mid
    WHERE YEAR(ps.date) = '$current_year'
    GROUP BY ps.rid
    HAVING total_lifting < total_purchase
    ORDER BY percent ASC
");

if ($mandi_q) {
    while ($r = mysqli_fetch_assoc($mandi_q)) {
        $mandi_rows[] = $r;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>PUNSUP RMS 2025-26 Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container-fluid">
    <div class="row header-bar bg-primary text-white p-3">
        <div class="col text-center">
            <h4 class="mb-0">Punjab State Civil Supplies Corporation Limited</h4>
        </div>
    </div>
    <div class="row">
        <div class="col-md-2 sidebar bg-primary text-white">
            <h4 class="text-center mt-3">PUNSUP</h4>
            <a href="punsup_home2.php" class="text-white d-block p-2">Dashboard</a>
            <a href="lookup_validation.php" class="text-white d-block p-2">Lookup Mandi</a>
            <a href="mandi_rid_lookup.php" class="text-white d-block p-2">Upload Tool</a>
            <a href="daylif_transfer_tool.php" class="text-white d-block p-2">Transfer Lifting</a>
            <a href="adjust_lifting_tool.php" class="text-white d-block p-2">Purchase & Arrival</a>
            <a href="suggest_lifting_tool.php" class="text-white d-block p-2">Total Purchase & Lifting</a>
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

        <div class="col-md-10 p-4">
            <h3 class="text-center mb-4">RMS 2025-26 Dashboard</h3>

            <div class="row text-center mb-4">
                <div class="col-md-3">
                    <div class="card text-bg-success">
                        <div class="card-body">
                            <h5>Total Purchase</h5>
                            <h4><?php echo number_format($total_purchase, 2); ?> Qtl</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-bg-info">
                        <div class="card-body">
                            <h5>Total Lifting</h5>
                            <h4><?php echo number_format($total_lifting, 2); ?> Qtl</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-bg-warning">
                        <div class="card-body">
                            <h5>Total Districts</h5>
                            <h4>23</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-bg-danger">
                        <div class="card-body">
                            <h5>Incomplete Liftings</h5>
                            <h4><?php echo count($mandi_rows); ?> Mandis</h4>
                        </div>
                    </div>
                </div>
            </div>

            <?php if (!empty($mandi_rows)): ?>
                <h5 class="text-center">Mandis Where Lifting is Not Yet 100%</h5>
                <table class="table table-bordered table-striped mt-3">
                    <thead>
                        <tr>
                            <th>District</th>
                            <th>Mandi</th>
                            <th>Total Purchase</th>
                            <th>Total Lifting</th>
                            <th>% Completed</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($mandi_rows as $r): 
                            $percent = floatval($r['percent']);
                            $class = $percent >= 90 ? 'table-success' : ($percent >= 60 ? 'table-warning' : 'table-danger');
                        ?>
                        <tr class="<?php echo $class; ?>">
                            <td><?php echo !empty($r['dist_name']) ? $r['dist_name'] : 'Unknown'; ?></td>
                            <td><?php echo !empty($r['mandi_name']) ? $r['mandi_name'] : 'RID ' . $r['rid']; ?></td>
                            <td><?php echo number_format($r['total_purchase'], 2); ?></td>
                            <td><?php echo number_format($r['total_lifting'], 2); ?></td>
                            <td><?php echo number_format($percent, 2); ?>%</td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
