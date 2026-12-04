<?php
include "koneksi.php";

$query = "SELECT * FROM matakuliah ORDER BY semester ASC, kode_mk ASC";
$result = mysqli_query($koneksi, $query);

if (!$result) {
    die("Query gagal: " . mysqli_error($koneksi));
}

$querySks = "SELECT SUM(sks) AS total_sks FROM matakuliah";
$resultSks = mysqli_query($koneksi, $querySks);

if (!$resultSks) {
    die("Query gagal: " . mysqli_error($koneksi));
}

$dataSks = mysqli_fetch_assoc($resultSks);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Mata Kuliah</title>
    <style>
        table { border-collapse: collapse; width: 80%; }
        th, td { border: 1px solid #333; padding: 6px; }
        th { background: #ddd; }
    </style>
</head>
<body>
    <h2>Daftar Mata Kuliah</h2>
    <table>
        <tr>
            <th>No</th>
            <th>Kode MK</th>
            <th>Nama Mata Kuliah</th>
            <th>SKS</th>
            <th>Semester</th>
            <th>Jenis</th>
            <th>Dosen Pengampu</th>
        </tr>
        <?php
        $no = 1;
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . $no++ . "</td>";
            echo "<td>" . htmlspecialchars($row["kode_mk"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["nama_mk"]) . "</td>";
            echo "<td>" . $row["sks"] . "</td>";
            echo "<td>" . $row["semester"] . "</td>";
            echo "<td>" . htmlspecialchars($row["jenis"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["dosen_pengampu"]) . "</td>";
            echo "</tr>";
        }
        ?>
    </table>
    <p>Total SKS: <?php echo $dataSks["total_sks"]; ?> SKS</p>
</body>
</html>
