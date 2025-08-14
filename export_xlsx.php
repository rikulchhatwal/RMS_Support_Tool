<?php
// Page: export_xlsx.php
require_once 'SimpleXLSXGen.php';

if (!isset($_POST['data'])) {
    die('No data received');
}

$data = json_decode($_POST['data'], true);
if (!$data || !is_array($data)) {
    die('Invalid data format');
}

$rows = [
    ['Mandi Name', 'RID (mid)', 'District']
];
foreach ($data as $row) {
    $rows[] = [$row['mandi_name'], $row['mid'], $row['district']];
}

$xlsx = SimpleXLSXGen::fromArray($rows);
$xlsx->downloadAs('matched_mandi_rids.xlsx');
exit;
?>
