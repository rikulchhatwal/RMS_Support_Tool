<?php
// Page: fetch_mandis.php
include('db_connect.php');

$district = mysqli_real_escape_string($conn, $_POST['district']);
$mandi = mysqli_real_escape_string($conn, $_POST['mandi']);

$query = "SELECT mid, mandi_name FROM mandi_info WHERE dist_name = '$district' AND mandi_name LIKE '%$mandi%' ORDER BY mandi_name ASC";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {
    while($row = mysqli_fetch_assoc($result)) {
        echo '<a href="purchase_status_edit.php?rid=' . $row['mid'] . '" class="list-group-item">'
            . $row['mandi_name'] . ' (RID: ' . $row['mid'] . ')</a>';
    }
} else {
    echo '<p class="list-group-item">No matching mandis found.</p>';
}
?>
