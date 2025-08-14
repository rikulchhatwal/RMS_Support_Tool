<?php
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

    $q = mysqli_query($conn, "SELECT day_lif, day_lif_direct, day_lif_open, day_lif_covered FROM purchase_status WHERE id = $id");
    if ($q && mysqli_num_rows($q) > 0) {
        $row = mysqli_fetch_assoc($q);
        $day_lif = floatval($row['day_lif']);
        $old_vals = array(
            'direct' => floatval($row['day_lif_direct']),
            'open' => floatval($row['day_lif_open']),
            'covered' => floatval($row['day_lif_covered'])
        );
        $new_vals = array('direct' => $direct, 'open' => $open, 'covered' => $covered);

        $total_new = $direct + $open + $covered;
        if ($total_new <= $day_lif) {
            $changes = array();
            foreach ($old_vals as $type => $old_val) {
                if ($new_vals[$type] != $old_val) {
                    $from = '';
                    foreach ($old_vals as $src => $val) {
                        if ($src != $type && $val > 0 && $new_vals[$src] < $val) {
                            $from = $src;
                            break;
                        }
                    }
                    if ($from != '') {
                        $changes[] = $old_vals[$from] . " from " . ucfirst($from) . " changed to " . $new_vals[$type] . " in " . ucfirst($type);
                    } else {
                        $changes[] = ucfirst($type) . " changed from $old_val to " . $new_vals[$type];
                    }
                }
            }
            if (!empty($changes)) {
                $remarkLine = implode(", ", $changes) . " at " . date('Y-m-d H:i:s');
                $remarkLine = mysqli_real_escape_string($conn, "\n" . $remarkLine);
                $update = "
                    UPDATE purchase_status 
                    SET 
                        day_lif_direct = $direct,
                        day_lif_open = $open,
                        day_lif_covered = $covered,
                        remarks = CONCAT(IFNULL(remarks, ''), '$remarkLine')
                    WHERE id = $id
                ";
                mysqli_query($conn, $update);
            }
        }
    }
}
echo "<script>alert('Transfers applied successfully.'); window.location.href = 'daylif_transfer_tool.php';</script>";
?>
