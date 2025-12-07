<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Data Mahasiswa</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #fcfdfcff; }
        .container { 
            width: 500px; 
            margin: 50px auto; 
            padding: 25px; 
            background-color: white; 
            border-radius: 8px; 
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); }
        h2 { 
            color: #333; 
            text-align: center; }
        table td { padding: 10px; }

    </style>
</head>
<body>

<div class="container">
    <h2>FORM INPUT DATA MAHASISWA</h2>
    
    <?php if (isset($error_msg)) { echo "<p class='error'>$error_msg</p>"; } ?>

    <form method="POST" action="input_mahasiswa.php">
        <table>
            <tr>
                <td>NIM :</td>
                <td><input type="text" name="nim" required></td>
            </tr>
            <tr>
                <td>Nama :</td>
                <td><input type="text" name="nama" required></td>
            </tr>
            <tr>
                <td>Program Studi :</td>
                <td>
                    <select name="prodi" required>
                        <option value="">Pilih Prodi</option>
                        <option value="Teknik Informatika">Teknik Informatika</option>
                        <option value="Sistem Informasi">Sistem Informasi</option>
                        <option value="Teknik Mesin">Teknik Mesin</option>
                        <option value="Teknik Elektro">Teknik Elektro</option>
                        <option value="Teknik Industri">Teknik Industri</option>
                        <option value="Teknik Sipil">Teknik Sipil</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Jenis Kelamin :</td>
                <td>
                    <input type="radio" name="jkel" value="Laki-laki" required> Laki-laki
                    <input type="radio" name="jkel" value="Perempuan"> Perempuan
                </td>
            </tr>
            <tr>
                <td style="vertical-align: top;">Alamat :</td>
                <td><textarea name="alamat" rows="4" required></textarea></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="Simpan Data"></td>
            </tr>
        </table>
    </form>
</div>

</body>
</html>

<?php
// Cek apakah data sudah dikirimkan melalui metode POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Panggil file koneksi
    include 'koneksi.php';
    
    // Ambil data dari form dan gunakan mysqli_real_escape_string untuk keamanan
    $nim = mysqli_real_escape_string($koneksi, $_POST['nim']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $prodi = mysqli_real_escape_string($koneksi, $_POST['prodi']);
    $jkel = mysqli_real_escape_string($koneksi, $_POST['jkel']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);

    // Query SQL untuk menyimpan data
    $sql_simpan = "INSERT INTO mahasiswa (nim, nama, program_studi, jenis_kelamin, alamat) 
                   VALUES ('$nim', '$nama', '$prodi', '$jkel', '$alamat')";

    // Eksekusi query
    if (mysqli_query($koneksi, $sql_simpan)) {
        // Jika berhasil disimpan, alihkan (redirect) ke halaman tampil hasil
        // Kirim data yang baru disimpan melalui URL ke tampil_hasil.php
        mysqli_close($koneksi);
        header("Location: tampil_hasil.php?nim=$nim&nama=$nama&prodi=$prodi&jkel=$jkel&alamat=$alamat");
        exit();
    } else {
        // Jika gagal tampilkan pesan error di bawah form
        $error_msg = "Error: Data gagal disimpan. " . mysqli_error($koneksi);
        mysqli_close($koneksi);
    }
}