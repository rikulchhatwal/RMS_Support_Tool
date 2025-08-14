<!DOCTYPE html>
<html>
<head>
    <title>PUNSUP RMS Dashboard</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <style>
        body { padding: 20px; }
        .header { text-align: center; margin-bottom: 40px; }
        .nav-box { padding: 20px; border: 1px solid #ccc; border-radius: 10px; background: #f9f9f9; margin-bottom: 20px; }
        .nav-box:hover { background: #e9e9e9; cursor: pointer; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Punjab State Civil Supplies Corporation Limited</h1>
        <h2>IT Branch - PUNSUP</h2>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-sm-6">
                <a href="lookup_validation.php">
                    <div class="nav-box">
                        <h4>Mandi Lookup & Edit Purchase Status</h4>
                        <p>Search by district & mandi, then edit purchase status data.</p>
                    </div>
                </a>
            </div>
            <div class="col-sm-6">
                <a href="edit_history_view.php">
                    <div class="nav-box">
                        <h4>View Edit History</h4>
                        <p>See full log of all past changes made to records.</p>
                    </div>
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-sm-6">
                <a href="undo_changes.php?action=last">
                    <div class="nav-box">
                        <h4>Undo Last Change</h4>
                        <p>Revert the most recent edit made.</p>
                    </div>
                </a>
            </div>
            <div class="col-sm-6">
                <a href="undo_changes.php?action=today">
                    <div class="nav-box">
                        <h4>Undo Today’s Changes</h4>
                        <p>Revert all changes made on current date.</p>
                    </div>
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-sm-6">
                <a href="undo_changes.php?action=1hour">
                    <div class="nav-box">
                        <h4>Undo Last 1 Hour Changes</h4>
                        <p>Revert changes made within the past 60 minutes.</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</body>
</html>
