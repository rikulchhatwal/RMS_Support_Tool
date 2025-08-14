<?php
include('db_connect.php');
date_default_timezone_set("Asia/Kolkata");

$rid = isset($_POST['rid']) ? intval($_POST['rid']) : 0;
$ids = isset($_POST['ids']) ? $_POST['ids'] : [];
$from_fields = isset($_POST['from_field']) ? $_POST['from_field'] : [];
$to_fields = isset($_POST['to_field']) ? $_POST['to_field'] : [];
$amounts = isset($_POST['amount']) ? $_POST['amount'] : [];

foreach ($ids as $index => $id) {
    $from = $from_fields[$index];
    $to = $to_fields[$index];
    $amt = floatval($amounts[$index]);

    if ($id && $from && $to && $from != $to && $amt > 0) {
        $query = "SELECT $from, $to FROM purchase_status WHERE id = $id";
        $result = mysqli_query($conn, $query);
        if ($row = mysqli_fetch_assoc($result)) {
            $from_val = floatval($row[$from]);
            $to_val = floatval($row[$to]);

            if ($from_val >= $amt) {
                $new_from = $from_val - $amt;
                $new_to = $to_val + $amt;

                mysqli_query($conn, "UPDATE purchase_status SET 
                    `$from` = $new_from,
                    `$to` = $new_to,
                    remarks = CONCAT(IFNULL(remarks,''), '\nMoved $amt from $from to $to on " . date('Y-m-d H:i:s') . "')
                    WHERE id = $id
                ");
            }
        }
    }
}

header("Location: daylif_transfer_tool.php");
exit;
