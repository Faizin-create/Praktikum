<?php
include "koneksi.php";

// Validasi id dari URL: harus ada dan hanya berisi angka
// Jika tidak valid, kembali ke halaman tampil
if (!isset($_GET["id"]) || !ctype_digit($_GET["id"])) {
    header("Location: tampil.php");
    exit;
}

// Mengubah id menjadi bilangan bulat
$id = (int) $_GET["id"];

// Mengambil data lama berdasarkan id memakai prepared statement
$stmt = mysqli_prepare($koneksi, "SELECT * FROM mahasiswa WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

// Jika id tidak ada di database, tampilkan pesan dan hentikan halaman
if (!$data) {
    die("Data tidak ditemukan. <a href='tampil.php'>Kembali</a>");
}

// Daftar pilihan jurusan untuk dropdown
$daftar = ["Informatika", "Sistem Informasi", "Teknik Komputer"];
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Ubah Mahasiswa</title>
</head>
<body>
    <h2>Ubah Data Mahasiswa</h2>

    <form action="proses_ubah.php" method="post">

        <!-- id disimpan di input tersembunyi agar tidak bisa diubah pengguna -->
        <input type="hidden" name="id" value="<?php echo $data["id"]; ?>">

        <!-- value diisi data lama, htmlspecialchars() untuk keamanan -->
        <p>NIM :
            <input type="text" name="nim" maxlength="10" required
                value="<?php echo htmlspecialchars($data["nim"]); ?>">
        </p>

        <p>Nama :
            <input type="text" name="nama" maxlength="50" required
                value="<?php echo htmlspecialchars($data["nama"]); ?>">
        </p>

        <!-- tugas 6 a: input Tanggal Lahir (type date), terisi data lama dari database -->
        <p>Tanggal Lahir :
            <input type="date" name="tanggal_lahir" required
                value="<?php echo htmlspecialchars($data["tanggal_lahir"] ?? ""); ?>">
        </p>

        <p>Jurusan :
            <select name="jurusan" required>
                <?php
                // Membuat pilihan jurusan, yang sama dengan data lama diberi selected
                foreach ($daftar as $j) {
                    $sel = ($j == $data["jurusan"]) ? "selected" : "";
                    echo "<option $sel>$j</option>";
                }
                ?>
            </select>
        </p>

        <p>Angkatan :
            <input type="number" name="angkatan" min="2000" max="2099" required
                value="<?php echo $data["angkatan"]; ?>">
        </p>

        <button type="submit">Simpan Perubahan</button>
        <a href="tampil.php">Batal</a>
    </form>
</body>
</html>