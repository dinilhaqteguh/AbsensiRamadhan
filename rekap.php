<?php
include "koneksi.php";

$data = mysqli_query($conn,"SELECT * FROM absensi ORDER BY tanggal DESC, nama ASC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Rekap Absensi</title>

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
    background:linear-gradient(135deg,#1e3a8a,#38bdf8);
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.card{
    background:white;
    width:850px;
    max-width:95%;
    border-radius:18px;
    padding:30px;
    box-shadow:0 20px 40px rgba(0,0,0,.2);
}

h2{
    text-align:center;
    color:#1e3a8a;
    margin-bottom:20px;
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#1e3a8a;
    color:white;
    padding:12px;
}

td{
    padding:12px;
    border-bottom:1px solid #eee;
    text-align:center;
}

tr:hover{
    background:#f8fafc;
}

.hadir{
    background:#dcfce7;
    color:#166534;
    padding:4px 10px;
    border-radius:15px;
    font-size:12px;
    font-weight:600;
}

.tidak{
    background:#fee2e2;
    color:#991b1b;
    padding:4px 10px;
    border-radius:15px;
    font-size:12px;
    font-weight:600;
}

.back{
    margin-top:20px;
    text-align:right;
}

.back a{
    text-decoration:none;
    color:#1e3a8a;
    font-weight:600;
}
</style>
</head>

<body>

<div class="card">

<h2>Rekap Absensi Ramadhan</h2>

<table>
<tr>
    <th>Tanggal</th>
    <th>Nama</th>
    <th>Tarawih</th>
    <th>Tadarus</th>
</tr>

<?php while($r=mysqli_fetch_assoc($data)){ ?>
<tr>
    <td><?= $r['tanggal'] ?></td>
    <td><?= $r['nama'] ?></td>
    <td>
        <?php if($r['tarawih']){ ?>
            <span class="hadir">Hadir</span>
        <?php }else{ ?>
            <span class="tidak">Tidak</span>
        <?php } ?>
    </td>
    <td>
        <?php if($r['tadarus']){ ?>
            <span class="hadir">Hadir</span>
        <?php }else{ ?>
            <span class="tidak">Tidak</span>
        <?php } ?>
    </td>
</tr>
<?php } ?>

</table>

<div class="back">
    <a href="index.php">⬅ Kembali</a>
</div>

</div>

</body>
</html>
