<?php
$nama_lengkap = "Vinsensius Rama Septiano Riski";

$jadwal_mapel = [
    "Senin" => [
        "07.00 - 07.45 | PPLG",
        "07.45 - 08.30 | PPLG",
        "08.30 - 09.15 | Matematika",
        "09.30 - 10.15 | Bahasa Indonesia",
        "10.15 - 11.00 | Bahasa Inggris",
        "11.00 - 11.45 | Informatika",
        "11.45 - 12.30 | PJOK",
        "12.30 - 13.15 | Agama",
        "13.15 - 14.00 | Seni Budaya",
        "14.00 - 14.45 | PKn"
    ],
    "Selasa" => [
        "07.00 - 07.45 | PPLG",
        "07.45 - 08.30 | PPLG",
        "08.30 - 09.15 | Bahasa Inggris",
        "09.30 - 10.15 | Matematika",
        "10.15 - 11.00 | Agama",
        "11.00 - 11.45 | Informatika",
        "11.45 - 12.30 | PKn",
        "12.30 - 13.15 | Seni Budaya",
        "13.15 - 14.00 | PJOK",
        "14.00 - 14.45 | Bahasa Indonesia"
    ],
    "Rabu" => [
        "07.00 - 07.45 | Matematika",
        "07.45 - 08.30 | Bahasa Indonesia",
        "08.30 - 09.15 | Bahasa Inggris",
        "09.30 - 10.15 | Informatika",
        "10.15 - 11.00 | PPLG",
        "11.00 - 11.45 | PPLG",
        "11.45 - 12.30 | Agama",
        "12.30 - 13.15 | PJOK",
        "13.15 - 14.00 | PKn",
        "14.00 - 14.45 | Seni Budaya"
    ],
    "Kamis" => [
        "07.00 - 07.45 | Bahasa Indonesia",
        "07.45 - 08.30 | Matematika",
        "08.30 - 09.15 | PPLG",
        "09.30 - 10.15 | PPLG",
        "10.15 - 11.00 | Bahasa Inggris",
        "11.00 - 11.45 | Informatika",
        "11.45 - 12.30 | Agama",
        "12.30 - 13.15 | PJOK",
        "13.15 - 14.00 | Seni Budaya",
        "14.00 - 14.45 | PKn"
    ],
    "Jumat" => [
        "07.00 - 07.45 | Agama",
        "07.45 - 08.30 | Bahasa Indonesia",
        "08.30 - 09.15 | Matematika",
        "09.30 - 10.15 | PPLG",
        "10.15 - 11.00 | PPLG",
        "11.00 - 11.45 | Bahasa Inggris",
        "11.45 - 12.30 | Informatika",
        "12.30 - 13.15 | PJOK",
        "13.15 - 14.00 | PKn",
        "14.00 - 14.45 | Seni Budaya"
    ]
];

$jadwal_piket = [
    "Senin" => ["Fanezza","Cahaya","Aca","Azka","Rama","Nafi'u","Ridwan"],
    "Selasa" => ["Love","Dipa","Angel","Galuh","Teo","Syaarif","Zidni"],
    "Rabu" => ["Ines","Nashwa","Oliv","Kirey","Marta","Khoyru","Reizo"],
    "Kamis" => ["Jihan","Valen","Jason","Tata","Bunga","Qais","Gavian"],
    "Jumat" => ["Alin","Ihsan","Virda","Windy","Nove","Ubay","Kael","Leon"]
];
?>

<!DOCTYPE html>
<html>
<head>
<title>Jadwal Rama</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);
    color:white;
}
.container{
    width:95%;
    max-width:1100px;
    margin:40px auto;
}
.card{
    background:rgba(255,255,255,0.08);
    padding:25px;
    border-radius:15px;
    margin-bottom:30px;
    backdrop-filter:blur(10px);
}
h2{
    text-align:center;
    margin-bottom:20px;
}
table{
    width:100%;
    border-collapse:collapse;
}
th,td{
    border:1px solid rgba(255,255,255,0.2);
    padding:8px;
    text-align:center;
}
th{
    background:rgba(255,255,255,0.2);
}
.highlight{
    background:#00c6ff;
    color:black;
    font-weight:bold;
}
button{
    padding:10px 20px;
    border:none;
    border-radius:8px;
    background:#00c6ff;
    cursor:pointer;
    font-weight:bold;
    transition:0.3s;
}
button:hover{
    background:#0072ff;
    color:white;
}
a{
    text-decoration:none;
}
</style>
</head>

<body>

<div class="container">

<div class="card">
<h2><i class="fa-solid fa-calendar-days"></i> Jadwal Pelajaran</h2>

<?php foreach($jadwal_mapel as $hari => $mapel){ ?>
<h3><?php echo $hari; ?></h3>
<table>
<tr>
<th>Jam</th>
<th>Mata Pelajaran</th>
</tr>
<?php 
$no=1;
foreach($mapel as $m){
    $pecah = explode("|",$m);
?>
<tr>
<td><?php echo $no++; ?></td>
<td><?php echo $pecah[0]." - ".$pecah[1]; ?></td>
</tr>
<?php } ?>
</table>
<br>
<?php } ?>
</div>

<div class="card">
<h2><i class="fa-solid fa-broom"></i> Jadwal Piket</h2>
<table>
<tr>
<th>Hari</th>
<th>Nama</th>
</tr>
<?php foreach($jadwal_piket as $hari=>$nama_list){ ?>
<tr>
<td><?php echo $hari; ?></td>
<td>
<?php 
foreach($nama_list as $n){
    if($n=="Rama"){
        echo "<span class='highlight'>$n</span> ";
    }else{
        echo "$n ";
    }
}
?>
</td>
</tr>
<?php } ?>
</table>

<br><br>
<a href="biodata.php">
<button><i class="fa-solid fa-user"></i> Kembali ke Biodata</button>
</a>

</div>

</div>

</body>
</html>