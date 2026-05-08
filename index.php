<?php
session_start();
include "koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>SIGAP Kelurahan</title>

<style>

body{
    font-family:Arial;
    margin:0;
    background:#f5f5f5;
}

nav{
    background:#1D9E75;
    padding:15px 30px;
    color:white;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.container{
    padding:30px;
}

.card{
    background:white;
    padding:20px;
    border-radius:10px;
    margin-bottom:20px;
}

input, textarea, select{
    width:100%;
    padding:10px;
    margin-top:5px;
    margin-bottom:15px;
    border:1px solid #ccc;
    border-radius:5px;
}

button{
    background:#1D9E75;
    color:white;
    border:none;
    padding:12px 20px;
    border-radius:5px;
    cursor:pointer;
}

button:hover{
    opacity:0.9;
}

.service-grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:20px;
}

.service{
    background:white;
    padding:20px;
    border-radius:10px;
}

#trackingResult{
    margin-top:20px;
}

.modal{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.5);
    display:none;
    justify-content:center;
    align-items:center;
}

.modal-content{
    background:white;
    padding:30px;
    width:400px;
    border-radius:10px;
}

</style>
</head>

<body>

<nav>

    <h2>SIGAP Kelurahan</h2>

    <div>

        <?php if(isset($_SESSION['user_id'])){ ?>

            Halo, <?= $_SESSION['nama']; ?>

            <a href="logout.php">
                <button>Logout</button>
            </a>

        <?php } else { ?>

            <button onclick="openLogin()">
                Masuk
            </button>

            <button onclick="openRegister()">
                Daftar
            </button>

        <?php } ?>

    </div>

</nav>

<div class="container">

    <div class="card">

        <h1>Pelayanan Kelurahan Online</h1>

        <p>
            Ajukan surat secara online tanpa antre.
        </p>

    </div>

    <div class="service-grid">

        <div class="service">

            <h3>Surat Domisili</h3>

            <button onclick="showForm('Domisili')">
                Ajukan
            </button>

        </div>

        <div class="service">

            <h3>Surat Usaha</h3>

            <button onclick="showForm('Usaha')">
                Ajukan
            </button>

        </div>

        <div class="service">

            <h3>Surat SKCK</h3>

            <button onclick="showForm('SKCK')">
                Ajukan
            </button>

        </div>

    </div>

    <div class="card" id="formCard" style="display:none;">

        <h2 id="judulForm">
            Form Pengajuan
        </h2>

        <input
            type="text"
            id="namaLengkap"
            placeholder="Nama Lengkap"
        >

        <input
            type="text"
            id="nik"
            placeholder="NIK"
        >

        <input
            type="text"
            id="noKK"
            placeholder="No KK"
        >

        <input
            type="text"
            id="noHP"
            placeholder="No HP"
        >

        <textarea
            id="alamat"
            placeholder="Alamat"
        ></textarea>

        <input
            type="text"
            id="rtrw"
            placeholder="RT/RW"
        >

        <textarea
            id="catatan"
            placeholder="Catatan"
        ></textarea>

        <label>Upload KTP</label>

        <input
            type="file"
            id="uploadKTP"
        >

        <label>Upload KK</label>

        <input
            type="file"
            id="uploadKK"
        >

        <button onclick="submitForm()">
            Kirim Permohonan
        </button>

    </div>

    <div class="card">

        <h2>Cek Status Pengajuan</h2>

        <input
            type="text"
            id="trackingInput"
            placeholder="Masukkan nomor tiket"
        >

        <button onclick="doTracking()">
            Cek Status
        </button>

        <div id="trackingResult"></div>

    </div>

</div>

<!-- MODAL LOGIN -->

<div class="modal" id="loginModal">

    <div class="modal-content">

        <h2>Login</h2>

        <input
            type="text"
            id="loginNIK"
            placeholder="NIK"
        >

        <input
            type="password"
            id="loginPass"
            placeholder="Password"
        >

        <button onclick="doLogin()">
            Login
        </button>

    </div>

</div>

<!-- MODAL REGISTER -->

<div class="modal" id="registerModal">

    <div class="modal-content">

        <h2>Register</h2>

        <input
            type="text"
            id="regNama"
            placeholder="Nama Lengkap"
        >

        <input
            type="text"
            id="regNIK"
            placeholder="NIK"
        >

        <input
            type="text"
            id="regHP"
            placeholder="No HP"
        >

        <input
            type="text"
            id="regRT"
            placeholder="RT/RW"
        >

        <input
            type="password"
            id="regPass"
            placeholder="Password"
        >

        <button onclick="doRegister()">
            Register
        </button>

    </div>

</div>

<script>

let currentFormType = "";

function showForm(jenis){

    currentFormType = jenis;

    document.getElementById(
        "formCard"
    ).style.display = "block";

    document.getElementById(
        "judulForm"
    ).innerHTML =
    "Form " + jenis;
}

function openLogin(){

    document.getElementById(
        "loginModal"
    ).style.display = "flex";
}

function openRegister(){

    document.getElementById(
        "registerModal"
    ).style.display = "flex";
}

async function doRegister(){

    const formData = new FormData();

    formData.append(
        "nama",
        document.getElementById("regNama").value
    );

    formData.append(
        "nik",
        document.getElementById("regNIK").value
    );

    formData.append(
        "hp",
        document.getElementById("regHP").value
    );

    formData.append(
        "rtrw",
        document.getElementById("regRT").value
    );

    formData.append(
        "password",
        document.getElementById("regPass").value
    );

    const response = await fetch(
        "register.php",
        {
            method:"POST",
            body:formData
        }
    );

    const result = await response.text();

    if(result == "success"){

        alert("Registrasi berhasil");

        location.reload();

    }else{

        alert("Registrasi gagal");
    }
}

async function doLogin(){

    const formData = new FormData();

    formData.append(
        "nik",
        document.getElementById("loginNIK").value
    );

    formData.append(
        "password",
        document.getElementById("loginPass").value
    );

    const response = await fetch(
        "login.php",
        {
            method:"POST",
            body:formData
        }
    );

    const result = await response.text();

    if(result == "success"){

        alert("Login berhasil");

        location.reload();

    }else if(result == "admin"){

        window.location.href =
        "admin/dashboard.php";

    }else{

        alert(result);
    }
}

async function submitForm(){

    const formData = new FormData();

    formData.append(
        "nama",
        document.getElementById("namaLengkap").value
    );

    formData.append(
        "nik",
        document.getElementById("nik").value
    );

    formData.append(
        "kk",
        document.getElementById("noKK").value
    );

    formData.append(
        "hp",
        document.getElementById("noHP").value
    );

    formData.append(
        "alamat",
        document.getElementById("alamat").value
    );

    formData.append(
        "rtrw",
        document.getElementById("rtrw").value
    );

    formData.append(
        "jenis",
        currentFormType
    );

    formData.append(
        "catatan",
        document.getElementById("catatan").value
    );

    formData.append(
        "ktp",
        document.getElementById("uploadKTP").files[0]
    );

    formData.append(
        "kkfile",
        document.getElementById("uploadKK").files[0]
    );

    const response = await fetch(
        "submit_permohonan.php",
        {
            method:"POST",
            body:formData
        }
    );

    const result = await response.text();

    alert(
        "Permohonan berhasil!\nNomor Tiket: "
        + result
    );
}

async function doTracking(){

    const ticket =
    document.getElementById(
        "trackingInput"
    ).value;

    const response = await fetch(
        "tracking.php?ticket=" + ticket
    );

    const data = await response.json();

    if(data){

        document.getElementById(
            "trackingResult"
        ).innerHTML = `

            <div class="card">

                <h3>
                    ${data.jenis_surat}
                </h3>

                <p>
                    Nomor Tiket:
                    ${data.ticket_id}
                </p>

                <p>
                    Status:
                    <strong>
                        ${data.status}
                    </strong>
                </p>

                <p>
                    Nama:
                    ${data.nama_lengkap}
                </p>

            </div>

        `;

    }else{

        alert("Data tidak ditemukan");
    }
}

</script>

</body>
</html>