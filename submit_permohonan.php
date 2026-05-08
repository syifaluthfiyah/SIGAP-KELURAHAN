<?php
session_start();
include 'koneksi.php';

$user_id = $_SESSION['user_id'];

$ticket = "SGP-" . time();

$nama = $_POST['nama'];
$nik = $_POST['nik'];
$kk = $_POST['kk'];
$hp = $_POST['hp'];
$alamat = $_POST['alamat'];
$rtrw = $_POST['rtrw'];
$jenis = $_POST['jenis'];
$catatan = $_POST['catatan'];

$ktp = $_FILES['ktp']['name'];
$tmpKtp = $_FILES['ktp']['tmp_name'];

move_uploaded_file($tmpKtp, "uploads/ktp/" . $ktp);

$query = "INSERT INTO permohonan(
ticket_id,
user_id,
jenis_surat,
nama_lengkap,
nik,
no_kk,
no_hp,
alamat,
rt_rw,
catatan,
file_ktp
)

VALUES(
'$ticket',
'$user_id',
'$jenis',
'$nama',
'$nik',
'$kk',
'$hp',
'$alamat',
'$rtrw',
'$catatan',
'$ktp'
)";

mysqli_query($conn, $query);

echo $ticket;
?>