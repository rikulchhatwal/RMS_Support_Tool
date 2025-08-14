<?php
include 'db_connect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PUNSUP Home</title>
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
        .tag-green {
            background-color: #d4edda;
            color: #155724;
            border-radius: 5px;
            padding: 2px 6px;
        }
        .tag-yellow {
            background-color: #fff3cd;
            color: #856404;
            border-radius: 5px;
            padding: 2px 6px;
        }
        .tag-red {
            background-color: #f8d7da;
            color: #721c24;
            border-radius: 5px;
            padding: 2px 6px;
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
                <h2 class="mb-4">Wheat Procurement Snapshot</h2>
                <table class="table table-bordered">
                    <thead class="table-primary">
                        <tr>
                            <th>District</th>
                            <th>Total Qty Procured (MT)</th>
                            <th>No. of Mandis</th>
                            <th>Last Updated</th>
                            <th>Progress</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "
                            SELECT m.dist_name AS district_name,
                                   SUM(p.day_pur) AS total_qty,
                                   COUNT(DISTINCT m.mid) AS mandi_count,
                                   MAX(p.date) AS last_updated
                            FROM purchase_status p
                            JOIN mandi_info m ON p.rid = m.mid
                            WHERE p.enter_by != 'auto'
                            GROUP BY m.dist_name
                            ORDER BY m.dist_name
                        ";
                        $result = mysqli_query($conn, $query);
                        if (!$result) {
                            die("Query Error: " . mysqli_error($conn));
                        }

                        while ($row = mysqli_fetch_assoc($result)) {
                            $percent = ($row['total_qty'] / 150000) * 100; // example target
                            if ($percent >= 80) {
                                $tag = '<span class="tag-green">🟢 ' . round($percent) . '%</span>';
                            } elseif ($percent >= 50) {
                                $tag = '<span class="tag-yellow">🟡 ' . round($percent) . '%</span>';
                            } else {
                                $tag = '<span class="tag-red">🔴 ' . round($percent) . '%</span>';
                            }
                            echo "<tr>
                                <td>{$row['district_name']}</td>
                                <td>{$row['total_qty']}</td>
                                <td>{$row['mandi_count']}</td>
                                <td>{$row['last_updated']}</td>
                                <td>{$tag}</td>
                            </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
