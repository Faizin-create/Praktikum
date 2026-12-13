<!DOCTYPE html>
<html>
    <head>
        <title>Tambah Mahasiswa</title>
    </head>
    <body>
        <h2>
            Tambah Data Mahasiswa
        </h2>
        <form action="_tambah.php" method="POST">
            <p>NIM : <input type="text" name="nim" maxlength="10" required></p>
            <p>Nama : <input type="text" name="nama" maxlength="50" required></p>
            <p>Email : <input type="email" name="email" maxlength="50" required></p>
            <p>Tanggal Lahir : <input type="date" name="tanggal_lahir" required></p>
            <p>
                Jurusan :
                <select name="jurusan" required>
                    <option value="">--Pilih--</option>
                    <option>Informatika</option>
                    <option>Sistem Informasi</option>
                    <option>Teknik Komputer</option>
                </select>
            </p>
            <p>
                Angkatan :
                <input type="number" name="angkatan" min="2000" max="2099" required>
            </p>
            <button type="submit" name="submit">Simpan</button>
        </form>
        <p>
            <a href="tampil.php">Lihat data mahasiswa</a>
        </p>
    </body>
</html>