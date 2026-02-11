<?php
$nama_lengkap = "Vinsensius Rama Septiano Riski";
$nama_panggilan = "Rama";
$kelas = "X PPLG 1";
$agama = "Khatolik";
$tempat_lahir = "Semarang";
$tanggal_lahir = 18;
$bulan_lahir = "September";
$tahun_lahir = 2009;
$alamat = "Semarang, Jawa Tengah";
$gender = "Laki-laki";
$kewarganegaraan = "Indonesia";
$no_wa = "085747804498";
$email = "vinsensiusriski@email.com";
$motto = "Tuhan menuntun setiap langkahku menuju masa depan.";
$keinginan = "Software Engineer sukses";

$tahun_sekarang = date("Y");
$umur = $tahun_sekarang - $tahun_lahir;
$tahun_10 = $tahun_sekarang + 10;
$umur_16 = $umur + 10;

$hobi = ["basket","Futsal","Gaming" , "mekanik" , "coding"];
$makanan = ["Nasi Goreng","Mie Ayam","Ayam Geprek"];
$minuman = ["Es Teh","Jus Jeruk","Air Mineral" , "kopi" , "matcha"];

$skill = 88;
?>

<!DOCTYPE html>
<html>
<head>
<title>Biodata Rama</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
body{
    margin:0;
    font-family:'Segoe UI', sans-serif;
    background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);
    color:white;
}

.container{
    width:90%;
    max-width:1000px;
    margin:40px auto;
}

.card{
    background:rgba(255,255,255,0.08);
    padding:30px;
    border-radius:20px;
    backdrop-filter:blur(15px);
    box-shadow:0 0 40px rgba(0,0,0,0.6);
}

/* Motto */
.motto{
    overflow:hidden;
    white-space:nowrap;
    margin-bottom:20px;
    border-bottom:1px solid rgba(255,255,255,0.2);
    padding-bottom:10px;
}

.motto span{
    display:inline-block;
    padding-left:100%;
    animation:gerak 12s linear infinite;
    color:#00eaff;
    font-weight:bold;
}

@keyframes gerak{
    from{transform:translateX(0);}
    to{transform:translateX(-100%);}
}

h2{
    text-align:center;
    margin-bottom:20px;
}

.info{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:10px;
}

.info div{
    background:rgba(255,255,255,0.05);
    padding:10px;
    border-radius:10px;
}

.skill-bar{
    background:#1e293b;
    border-radius:30px;
    overflow:hidden;
    margin-top:10px;
}

.skill-fill{
    height:25px;
    width:<?= $skill ?>%;
    background:linear-gradient(90deg,#00eaff,#007cf0);
    text-align:center;
    line-height:25px;
    font-weight:bold;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:10px;
}

th,td{
    border:1px solid rgba(255,255,255,0.2);
    padding:8px;
    text-align:center;
}

a{
    display:inline-block;
    margin-top:20px;
    padding:10px 20px;
    background:#00eaff;
    color:black;
    text-decoration:none;
    border-radius:20px;
    font-weight:bold;
}
</style>

</head>
<body>

<div class="container">
<div class="card">

<div class="motto">
<span><?= $motto ?></span>
</div>

<h2><i class="fa-solid fa-user"></i> BIODATA SISWA</h2>

<div class="info">
<div><i class="fa-solid fa-id-card"></i> <b>Nama:</b> <?= $nama_lengkap ?></div>
<div><i class="fa-solid fa-user-tag"></i> <b>Panggilan:</b> <?= $nama_panggilan ?></div>
<div><i class="fa-solid fa-school"></i> <b>Kelas:</b> <?= $kelas ?></div>
<div><i class="fa-solid fa-cross"></i> <b>Agama:</b> <?= $agama ?></div>
<div><i class="fa-solid fa-location-dot"></i> <b>TTL:</b> <?= $tempat_lahir ?>, <?= $tanggal_lahir." ".$bulan_lahir." ".$tahun_lahir ?></div>
<div><i class="fa-solid fa-cake-candles"></i> <b>Umur:</b> <?= $umur ?> Tahun</div>
<div><i class="fa-solid fa-flag"></i> <b>Kewarganegaraan:</b> <?= $kewarganegaraan ?></div>
<div><i class="fa-solid fa-phone"></i> <b>No WA:</b> <?= $no_wa ?></div>
<div><i class="fa-solid fa-envelope"></i> <b>Email:</b> <?= $email ?></div>
<div><i class="fa-solid fa-map"></i> <b>Alamat:</b> <?= $alamat ?></div>
</div>

<h3>Hobi</h3>
<ol>
<?php foreach($hobi as $h){ echo "<li>$h</li>"; } ?>
</ol>

<h3>Makanan Favorit</h3>
<ul type="square">
<?php foreach($makanan as $m){ echo "<li>$m</li>"; } ?>
</ul>

<h3>Minuman Favorit</h3>
<ol type="A">
<?php foreach($minuman as $m){ echo "<li>$m</li>"; } ?>
</ol>

<h3>Skill (Range)</h3>
<div class="skill-bar">
<div class="skill-fill"><?= $skill ?>%</div>
</div>

<h3>Riwayat Pendidikan</h3>
<table>
<tr>
<th>Tingkat</th>
<th>Nama Sekolah</th>
<th>Tahun Mulai</th>
<th>Tahun Lulus</th>
</tr>
<tr>
<td>SD</td>
<td>SD Semarang</td>
<td>2015</td>
<td>2021</td>
</tr>
<tr>
<td>SMP</td>
<td>SMP Semarang</td>
<td>2021</td>
<td>2024</td>
</tr>
<tr>
<td>SMK</td>
<td>SMK PPLG</td>
<td>2024</td>
<td>-</td>
</tr>
</table>

<h3>Keinginan 10 Tahun Lagi</h3>
<p>
Hai namaku <?= $nama_panggilan ?>, saat ini tahun <?= $tahun_sekarang ?>,
aku adalah siswa yang berumur <?= $umur ?> tahun.
10 tahun lagi di tahun <?= $tahun_10 ?>,
di umur <?= $umur_16 ?> tahun aku adalah <?= $keinginan ?>.
Aku ingin membangun perusahaan teknologi dan membanggakan keluarga.
</p>

<a href="jadwal.php">Lihat Jadwal</a>

</div>
</div>

</body>
</html>