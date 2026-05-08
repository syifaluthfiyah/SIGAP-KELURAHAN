<?php
session_start();
include "../koneksi.php";

if(!isset($_SESSION['user_id'])){
    header("Location: ../index.php");
    exit;
}

if($_SESSION['role'] != 'admin'){
    header("Location: ../index.php");
    exit;
}

$totalPermohonan = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM permohonan")
);

$totalPengaduan = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM pengaduan")
);

$totalSelesai = mysqli_num_rows(
    mysqli_query($conn,
    "SELECT * FROM permohonan
     WHERE status='Selesai'")
);

$dataPermohonan = mysqli_query($conn,
"SELECT * FROM permohonan
ORDER BY created_at DESC");

?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>

    <style>
        body{
            font-family: Arial;
            background:#f5f5f5;
            margin:0;
            padding:20px;
        }

        .card{
            background:white;
            padding:20px;
            border-radius:10px;
            margin-bottom:20px;
        }

        .grid{
            display:grid;
            grid-template-columns:repeat(3,1fr);
            gap:20px;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        table th, table td{
            border:1px solid #ddd;
            padding:10px;
        }

        th{
            background:#1D9E75;
            color:white;
        }

        .btn{
            padding:8px 12px;
            border:none;
            border-radius:5px;
            cursor:pointer;
        }

        .btn-success{
            background:green;
            color:white;
        }

        .btn-warning{
            background:orange;
            color:white;
        }

        .btn-danger{
            background:red;
            color:white;
        }
    </style>
</head>
<body>

<h1>Dashboard Admin SIGAP</h1>

<div class="grid">

    <div class="card">
        <h2><?= $totalPermohonan ?></h2>
        <p>Total Permohonan</p>
    </div>

    <div class="card">
        <h2><?= $totalPengaduan ?></h2>
        <p>Total Pengaduan</p>
    </div>

    <div class="card">
        <h2><?= $totalSelesai ?></h2>
        <p>Permohonan Selesai</p>
    </div>

</div>

<div class="card">

    <h2>Data Permohonan</h2>

    <table>

        <tr>
            <th>No Tiket</th>
            <th>Nama</th>
            <th>Jenis Surat</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($dataPermohonan)){ ?>

        <tr>

            <td><?= $row['ticket_id'] ?></td>

            <td><?= $row['nama_lengkap'] ?></td>

            <td><?= $row['jenis_surat'] ?></td>

            <td><?= $row['status'] ?></td>

            <td>

                <a href="update_status.php?id=<?= $row['id'] ?>&status=Diverifikasi">
                    <button class="btn btn-warning">
                        Verifikasi
                    </button>
                </a>

                <a href="update_status.php?id=<?= $row['id'] ?>&status=Selesai">
                    <button class="btn btn-success">
                        Selesai
                    </button>
                </a>

                <a href="update_status.php?id=<?= $row['id'] ?>&status=Ditolak">
                    <button class="btn btn-danger">
                        Tolak
                    </button>
                </a>

            </td>

        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>