<?php
include 'koneksi.php';

$nama = $_POST['nama'];
$nik = $_POST['nik'];
$hp = $_POST['hp'];
$rtrw = $_POST['rtrw'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$query = "INSERT INTO users
(nama, nik, no_hp, rt_rw, password)
VALUES
('$nama','$nik','$hp','$rtrw','$password')";

if(mysqli_query($conn, $query)){
    echo "success";
}else{
    echo "error";
}
?>