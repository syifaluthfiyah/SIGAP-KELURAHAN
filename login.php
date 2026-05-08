<?php
session_start();
include 'koneksi.php';

$nik = $_POST['nik'];
$password = $_POST['password'];

$query = mysqli_query($conn,
"SELECT * FROM users WHERE nik='$nik'");

$data = mysqli_fetch_assoc($query);

if($data){

    if(password_verify($password, $data['password'])){

        $_SESSION['user_id'] = $data['id'];
        $_SESSION['nama'] = $data['nama'];
        $_SESSION['role'] = $data['role'];

        echo "success";

    }else{
        echo "password salah";
    }

}else{
    echo "user tidak ditemukan";
}
?>