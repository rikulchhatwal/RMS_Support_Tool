<?php
// Page: apply_transfer_changes.php
include('db_connect.php');
date_default_timezone_set("Asia/Kolkata");

$directs = isset($_POST['direct']) ? $_POST['direct'] : [];
$opens = isset($_POST['open']) ? $_POST['open'] : [];
$covereds = isset($_POST['covered']) ? $_POST['covered'] : [];

foreach ($directs as $id => $direct) {
    $id = intval($id);
    $direct = floatval($direct);
    $open = isset($opens[$id]) ? floatval($opens[$id]) : 0;
    $covered = isset($covereds[$id]) ? floatval($covereds[$id]) : 0;

    // Fetch original values
    $query = "SELECT day_lif, day_lif_direct, day_lif_open, day_lif_covered FROM purchase_status WHERE id = $id LIMIT 1";
    $result = mysqli_query($conn, $query);
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $day_lif = floatval($row['day_lif']);
        $original_total = floatval($row['day_lif_direct']) + floatval($row['day_lif_open']) + floatval($row['day_lif_covered']);
        $new_total = $direct + $open + $covered;

        if ($new_total <= $day_lif) {
            $remarks = "Manual Transfer on " . date('Y-m-d H:i:s') . ":";
            if ($row['day_lif_direct'] != $direct) $remarks .= " Direct: {$row['day_lif_direct']}→$direct;";
            if ($row['day_lif_open'] != $open) $remarks .= " Open: {$row['day_lif_open']}→$open;";
            if ($row['day_lif_covered'] != $covered) $remarks .= " Covered: {$row['day_lif_covered']}→$covered;";

            $update = "
                UPDATE purchase_status 
                SET 
                    day_lif_direct = $direct,
                    day_lif_open = $open,
                    day_lif_covered = $covered,
                    remarks = CONCAT(IFNULL(remarks, ''), '\n$remarks')
                WHERE id = $id
            ";
            mysqli_query($conn, $update);
        }
    }
}

echo "<script>alert('Transfers applied successfully.'); window.location.href = 'daylif_transfer_tool.php';</script>";
?>
