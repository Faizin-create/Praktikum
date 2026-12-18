<?php
include "koneksi.php";

// Halaman ini hanya boleh diakses lewat form (metode POST)
// Jika dibuka langsung lewat alamat URL, kembali ke halaman tampil
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: tampil.php");
    exit;
}

// Mengambil data dari form, trim() membuang spasi di awal dan akhir
$id            = (int) $_POST["id"];
$nim           = trim($_POST["nim"]);
$nama          = trim($_POST["nama"]);
$jurusan       = trim($_POST["jurusan"]);
$angkatan      = (int) $_POST["angkatan"];
// tugas 6 a: mengambil tanggal lahir dari form
$tanggal_lahir = trim($_POST["tanggal_lahir"]);

// Validasi: semua kolom wajib diisi (tugas 6 a: tanggal lahir ikut diperiksa)
if ($id == 0 || $nim == "" || $nama == "" || $jurusan == "" || $angkatan == 0 || $tanggal_lahir == "") {
    die("Semua kolom wajib diisi. <a href='tampil.php'>Kembali</a>");
}

// Query UPDATE, WHERE id = ? wajib ada agar hanya satu baris yang berubah
// tugas 6 a: kolom tanggal_lahir ditambahkan ke query UPDATE
$sql  = "UPDATE mahasiswa SET nim = ?, nama = ?, jurusan = ?, angkatan = ?, tanggal_lahir = ?
         WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $sql);

// tugas 6 a: tipe data menjadi "sssisi" (nim, nama, jurusan = string; angkatan = integer;
// tanggal_lahir = string; id = integer)
mysqli_stmt_bind_param($stmt, "sssisi", $nim, $nama, $jurusan, $angkatan, $tanggal_lahir, $id);

try {
    // Menjalankan query
    mysqli_stmt_execute($stmt);

    // tugas 6 c: jika tidak ada baris yang berubah (data sama dengan data lama),
    // kembali ke tampil dengan status tidak_berubah
    if (mysqli_stmt_affected_rows($stmt) == 0) {
        header("Location: tampil.php?status=tidak_berubah");
        exit;
    }

    // Jika ada perubahan, kembali ke tampil dengan status diubah
    header("Location: tampil.php?status=diubah");
    exit;
} catch (mysqli_sql_exception $e) {
    // Kode 1062 = data duplikat, NIM sudah dimiliki mahasiswa lain (kolom nim UNIQUE)
    if ($e->getCode() == 1062) {
        echo "NIM sudah dipakai mahasiswa lain.";
    } else {
        echo "Gagal mengubah data.";
    }
    // Tautan kembali ke form ubah dengan id yang sama
    echo " <a href='form_ubah.php?id=$id'>Kembali</a>";
}
?>