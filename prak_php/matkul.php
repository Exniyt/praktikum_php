<?php
include "sambung.php";

$query = "SELECT * FROM matakuliah ORDER BY semester ASC";
$result = mysqli_query($koneksi, $query);

$querySum = "SELECT SUM(sks) AS total_sks FROM matakuliah";
$resultSum = mysqli_query($koneksi, $querySum);
$dataSum = mysqli_fetch_assoc($resultSum);
$total = $dataSum['total_sks'];
?>
<!DOCTYPE html>
<html>
<head>
<title>Data Mahasiswa</title>
<style>
table { border-collapse: collapse; width: 80%; }
th, td { border: 1px solid #333; padding: 6px; }
th { background: #ddd; }
</style>
</head>
<body>
<h2>Daftar Mahasiswa</h2>
<table>
<tr>
    <th>No</th><th>Kode Mk</th><th>Nama</th>
 <th>Sks</th><th>Semester</th><th>Jenis</th><th>Dosen Pengampu</th>
</tr>


<?php
$no = 1;
while ($row = mysqli_fetch_assoc($result)) {
echo "<tr>";
echo "<td>" . $no++ . "</td>";
echo "<td>" . htmlspecialchars($row["kode_mk"]) . "</td>";
echo "<td>" . htmlspecialchars($row["nama_mk"]) . "</td>";
echo "<td>" . htmlspecialchars($row["sks"]) . "</td>";
echo "<td>" . htmlspecialchars($row["semester"]) . "</td>";
echo "<td>" . htmlspecialchars($row["jenis"]) . "</td>";
echo "<td>" . htmlspecialchars($row["dosen_pengampu"]) . "</td>"; 
echo "</tr>";
 }
?>
</table>
<p>Total: <?php echo mysqli_num_rows($resultSum); ?></p>
<p>Total: <?php echo $total; ?> SKS</p>
</body>
</html>