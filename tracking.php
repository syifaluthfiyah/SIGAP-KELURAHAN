<?php
include 'koneksi.php';

$ticket = $_GET['ticket'];

$query = mysqli_query($conn,
"SELECT * FROM permohonan
WHERE ticket_id='$ticket'");

$data = mysqli_fetch_assoc($query);

echo json_encode($data);
?>