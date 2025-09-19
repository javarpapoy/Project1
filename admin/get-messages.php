<?php
session_start();
include('includes/config.php');

if(isset($_GET['session_id'])) {
    $session_id = $_GET['session_id'];
    $stmt = $con->prepare("SELECT message, from_admin, timestamp FROM tblchats WHERE session_id = ? ORDER BY timestamp ASC");
    $stmt->bind_param("s", $session_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $messages = [];
    while($row = $result->fetch_assoc()) {
        $messages[] = $row;
    }
    $stmt->close();
    header('Content-Type: application/json');
    echo json_encode(['status' => 'success', 'messages' => $messages]);
} else {
    // Ambil daftar sesi chat
    $query = mysqli_query($con, "SELECT DISTINCT session_id FROM tblchats ORDER BY timestamp DESC");
    $sessions = [];
    while($row = mysqli_fetch_assoc($query)) {
        $sessions[] = $row;
    }
    header('Content-Type: application/json');
    echo json_encode(['status' => 'success', 'sessions' => $sessions]);
}
?>