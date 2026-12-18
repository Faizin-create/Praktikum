<?php
include "koneksi.php";

// tugas 6 b: mengambil kata kunci pencarian dari URL (metode GET), kosong jika belum mencari
$cari = isset($_GET["cari"]) ? trim($_GET["cari"]) : "";

// tugas 6 b: mencari berdasarkan nama memakai LIKE dan prepared statement
// tanda % berarti nama boleh mengandung kata kunci di bagian mana saja
$like = "%" . $cari . "%";
$stmt = mysqli_prepare($koneksi, "SELECT * FROM mahasiswa WHERE nama LIKE ? ORDER BY id DESC");
mysqli_stmt_bind_param($stmt, "s", $like);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$pesan = [
    "sukses" => "Data berhasil disimpan.",
    "diubah" => "Data berhasil diubah.",
    // tugas 6 c: pesan khusus jika tidak ada perubahan data
    "tidak_berubah" => "Tidak ada perubahan data."
];
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Data Mahasiswa</title>
    <style>
        table {
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #333;
            padding: 6px;
        }

        /* tugas 6 b: CSS tombol Edit berwarna */
        .btn-edit {
            display: inline-block;
            background: #2e7d32;
            color: #fff;
            padding: 4px 12px;
            border-radius: 4px;
            text-decoration: none;
        }
        .btn-edit:hover {
            background: #1b5e20;
        }
    </style>
</head>
<body>
    <h2>Daftar Mahasiswa</h2>
    <?php
    if (isset($_GET["status"]) && isset($pesan[$_GET["status"]])) {
        echo "<p>" . $pesan[$_GET["status"]] . "</p>";
    }
    ?>

    <!-- tugas 6 b: kolom pencarian sederhana berdasarkan nama -->
    <form action="tampil.php" method="get">
        <input type="text" name="cari" placeholder="Cari nama..."
            value="<?php echo htmlspecialchars($cari); ?>">
        <button type="submit">Cari</button>
    </form>
    <br>

    <table>
        <tr>
            <th>No</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Jurusan</th>
            <th>Angkatan</th>
            <!-- tugas 6 a: kolom Tanggal Lahir ditampilkan agar hasil ubah terlihat -->
            <th>Tanggal Lahir</th>
            <th>Aksi</th>
        </tr>
        <?php
        $no = 1; // nomor urut baris
        // Mengulang setiap baris data dari hasil query
        while ($row = mysqli_fetch_assoc($result)) {
        ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo htmlspecialchars($row["nim"]); ?></td>
            <td><?php echo htmlspecialchars($row["nama"]); ?></td>
            <td><?php echo htmlspecialchars($row["jurusan"]); ?></td>
            <td><?php echo $row["angkatan"]; ?></td>
            <!-- tugas 6 a: menampilkan tanggal lahir, "-" jika masih kosong -->
            <td><?php echo htmlspecialchars($row["tanggal_lahir"] ?? "-"); ?></td>
            <!-- tugas 6 b: tautan Edit diubah menjadi tombol berwarna (class btn-edit) -->
            <td>
                <a class="btn-edit" href="form_ubah.php?id=<?php echo $row["id"]; ?>">Edit</a>
            </td>
        </tr>
        <?php } ?>
    </table>

    <?php
    // tugas 6 b: pesan jika hasil pencarian tidak ada
    if (mysqli_num_rows($result) == 0) {
        echo "<p>Data tidak ditemukan.</p>";
    }
    ?>

    <p><a href="form_tambah.php">Tambah data</a></p>
</body>
</html>