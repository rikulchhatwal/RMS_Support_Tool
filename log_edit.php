<?php
// Page: log_edit.php (called via AJAX from frontend on update)
include('db_connect.php');

date_default_timezone_set("Asia/Kolkata");

$id = intval($_POST['id']);
$rid = intval($_POST['rid']);
$date = $_POST['date'];
$column = $_POST['column'];
$old_value = $_POST['old_value'];
$new_value = $_POST['new_value'];
$edited_by = 'admin';
$timestamp = date('Y-m-d H:i:s');

// Update the field in purchase_status
$update_sql = "UPDATE purchase_status SET $column = ? WHERE id = ? AND rid = ? AND date = ?";
$stmt = mysqli_prepare($conn, $update_sql);
mysqli_stmt_bind_param($stmt, 'siis', $new_value, $id, $rid, $date);
$success = mysqli_stmt_execute($stmt);

if ($success) {
    // Log the edit
    $log_sql = "INSERT INTO edit_log (record_id, rid, date, column_name, old_value, new_value, edited_by, edited_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $log_stmt = mysqli_prepare($conn, $log_sql);
    mysqli_stmt_bind_param($log_stmt, 'iissssss', $id, $rid, $date, $column, $old_value, $new_value, $edited_by, $timestamp);
    mysqli_stmt_execute($log_stmt);

    echo "Success";
} else {
    echo "Failed to update";
}
?>
