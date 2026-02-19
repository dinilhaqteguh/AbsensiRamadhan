<?php
include "koneksi.php";

$anggota = ["Kakek","Nenek","Mama","Ibun","Didi"];

if(isset($_POST['simpan'])){

    $tanggal = $_POST['tanggal'];

    foreach($anggota as $a){

        $tarawih = isset($_POST['tarawih'][$a]) ? 1 : 0;
        $tadarus = isset($_POST['tadarus'][$a]) ? 1 : 0;

        mysqli_query($conn,"INSERT INTO absensi VALUES(
            NULL,
            '$tanggal',
            '$a',
            '$tarawih',
            '$tadarus'
        )");
    }

    echo "<script>alert('Absensi berhasil disimpan');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Absensi Ramadhan</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>

    @media (max-width: 600px){

    .card{
        padding:18px;
    }

    h2{
        font-size:18px;
    }

    table th, table td{
        padding:8px;
        font-size:13px;
    }

    .action{
        flex-direction:column;
        gap:12px;
    }

    button{
        width:100%;
    }

    .back{
        text-align:center;
    }
}

body{
    margin:0;
    font-family:'Poppins',sans-serif;
    background:linear-gradient(135deg,#0f766e,#34d399);
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.card{
    background:white;
    width:700px;
    max-width:95%;
    border-radius:18px;
    padding:30px;
    box-shadow:0 20px 40px rgba(0,0,0,.2);
}

h2{
    text-align:center;
    margin-bottom:5px;
    color:#0f766e;
}

.subtitle{
    text-align:center;
    color:#6b7280;
    font-size:14px;
    margin-bottom:25px;
}

.form-row{
    display:flex;
    justify-content:center;
    margin-bottom:20px;
}

input[type=date]{
    padding:10px 15px;
    border-radius:8px;
    border:1px solid #ddd;
    font-family:Poppins;
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#0f766e;
    color:white;
    padding:12px;
    border-radius:8px 8px 0 0;
}

td{
    padding:12px;
    border-bottom:1px solid #eee;
    text-align:center;
}

tr:last-child td{
    border-bottom:none;
}

.name{
    text-align:left;
    font-weight:500;
}

.action{
    margin-top:25px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

button{
    background:#0f766e;
    color:white;
    border:none;
    padding:12px 22px;
    border-radius:10px;
    font-family:Poppins;
    font-weight:600;
    cursor:pointer;
    transition:.2s;
}

button:hover{
    background:#115e59;
}

a{
    text-decoration:none;
    color:#0f766e;
    font-weight:500;
}

.badge{
    display:inline-block;
    background:#ecfeff;
    color:#0f766e;
    padding:5px 12px;
    border-radius:20px;
    font-size:12px;
    margin:auto;
}
</style>
</head>

<body>

<div class="card">

    <h2>Absensi Ramadhan</h2>
    <div class="subtitle">Tarawih & Tadarus Keluarga</div>

    <div class="form-row">
        <span class="badge">Kakek • Nenek • Mama • Ibun • Didi</span>
    </div>

    <form method="post">

        <div class="form-row">
            <input type="date" name="tanggal" required>
        </div>

        <table>
            <tr>
                <th>Nama</th>
                <th>Tarawih</th>
                <th>Tadarus</th>
            </tr>

            <?php foreach($anggota as $a){ ?>
            <tr>
                <td class="name"><?= $a ?></td>
                <td><input type="checkbox" name="tarawih[<?= $a ?>]"></td>
                <td><input type="checkbox" name="tadarus[<?= $a ?>]"></td>
            </tr>
            <?php } ?>
        </table>

        <div class="action">
            <button type="submit" name="simpan">Simpan Absensi</button>
            <a href="rekap.php">Lihat Rekap ➜</a>
        </div>

    </form>

</div>

</body>
</html>
