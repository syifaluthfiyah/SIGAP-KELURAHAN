<?php

session_start();
include "koneksi.php";

$ticket = "ADU-" . time();

$nama = $_POST['nama'];
$hp = $_POST['hp'];
$kategori = $_POST['kategori'];
$lokasi = $_POST['lokasi'];
$judul = $_POST['judul'];
$deskripsi = $_POST['deskripsi'];

$foto = $_FILES['foto']['name'];
$tmpFoto = $_FILES['foto']['tmp_name'];

$folder = "uploads/pengaduan/";

if(!is_dir($folder)){
    mkdir($folder, 0777, true);
}

$namaFoto = time() . "_" . $foto;

move_uploaded_file(
    $tmpFoto,
    $folder . $namaFoto
);

$query = "INSERT INTO pengaduan(
ticket_id,
nama,
hp,
kategori,
lokasi,
judul,
deskripsi,
foto
)

VALUES(
'$ticket',
'$nama',
'$hp',
'$kategori',
'$lokasi',
'$judul',
'$deskripsi',
'$namaFoto'
)";

$result = mysqli_query($conn, $query);

if($result){

    echo $ticket;

}else{

    echo "error";
}

?>