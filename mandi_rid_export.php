<?php
require_once 'SimpleXLSXGen.php';
require_once 'db_connect.php';

$sql = "SELECT mandi_name, mid FROM mandi_info ORDER BY mandi_name ASC";
$result = mysqli_query($conn, $sql);

$data = [['Mandi Name', 'RID (MID)']];

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = [$row['mandi_name'], $row['mid']];
    }
} else {
    die('No data found or query failed.');
}

$xlsx = Shuchkin\SimpleXLSXGen::fromArray($data);
$filename = 'mandi_rid_list_' . date('Ymd_His') . '.xlsx';
$xlsx->downloadAs($filename); // output to browser and exit
exit();
