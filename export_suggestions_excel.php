<?php
include('db_connect.php');
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=suggestions_export.xls");

$rid = isset($_POST['rid']) ? intval($_POST['rid']) : 0;
$target_field = isset($_POST['target_field']) ? $_POST['target_field'] : '';
$target_value = isset($_POST['target_value']) ? floatval($_POST['target_value']) : 0;

$current_year = date('Y');
$output = '';

if ($rid && $target_field && $target_value > 0) {
    $query = "
        SELECT id, date, rid, day_lif, day_lif_open, day_lif_direct, day_lif_covered, day_pur, day_arrival
        FROM purchase_status
        WHERE rid = $rid
        AND YEAR(date) = '$current_year'
        ORDER BY date DESC
    ";
    $result = mysqli_query($conn, $query);
    $entries = mysqli_fetch_all($result, MYSQLI_ASSOC);

    $running_total = 0;
    $output .= "<table border='1'>";
    $output .= "<tr><th>Date</th><th>RID</th><th>day_lif</th><th>Open</th><th>Direct</th><th>Covered</th><th>day_pur</th><th>day_arrival</th><th>Change</th><th>New</th><th>Remark</th></tr>";

    foreach ($entries as $row) {
        $row_total = $row[$target_field];
        $day_lif = $row['day_lif'];
        $related = ['day_lif_direct', 'day_lif_open', 'day_lif_covered'];

        if (in_array($target_field, $related) && $day_lif == $row[$target_field] && $row_total > 1) {
            $left = $target_value - $running_total;
            $reduce = min($row_total - 1, $left);
            if ($reduce <= 0) continue;

            $running_total += $reduce;
            $new_value = $row_total - $reduce;
            $remark = ($target_value < $row_total) ? 'Reduce' : 'Increase';

            $output .= "<tr>
                <td>{$row['date']}</td>
                <td>{$row['rid']}</td>
                <td>{$row['day_lif']}</td>
                <td>{$row['day_lif_open']}</td>
                <td>{$row['day_lif_direct']}</td>
                <td>{$row['day_lif_covered']}</td>
                <td>{$row['day_pur']}</td>
                <td>{$row['day_arrival']}</td>
                <td>-$reduce</td>
                <td>$new_value</td>
                <td>$remark</td>
            </tr>";

            if ($running_total >= $target_value) break;
        }
    }
    $output .= "</table>";
    echo $output;
}
?>
