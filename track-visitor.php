<?php
// Pastikan file config.php sudah di-include
include_once('includes/config.php');

$visitor_ip = $_SERVER['REMOTE_ADDR'];
$visit_date = date('Y-m-d');

// Periksa apakah pengunjung dengan IP ini sudah tercatat hari ini
$check_query = $con->prepare("SELECT ID FROM tblvisitors WHERE VisitorIP = ? AND VisitDate = ?");
$check_query->bind_param("ss", $visitor_ip, $visit_date);
$check_query->execute();
$check_query->store_result();
$is_visitor_exists = $check_query->num_rows > 0;
$check_query->close();

// Jika pengunjung belum tercatat, masukkan data baru
if (!$is_visitor_exists) {
    $insert_query = $con->prepare("INSERT INTO tblvisitors (VisitorIP, VisitDate) VALUES (?, ?)");
    $insert_query->bind_param("ss", $visitor_ip, $visit_date);
    $insert_query->execute();
    $insert_query->close();
}
?>