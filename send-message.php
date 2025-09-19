<?php
session_start();
include('includes/config.php');

if(isset($_POST['message'])) {
    $message = $_POST['message'];
    $session_id = session_id();

    $stmt = $con->prepare("INSERT INTO tblchats (message, from_admin, session_id) VALUES (?, 0, ?)");
    $stmt->bind_param("ss", $message, $session_id);

    if($stmt->execute()) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error']);
    }
    $stmt->close();
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
}
?>