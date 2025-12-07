<?php
// Ambil data yang dikirimkan melalui URL (GET) setelah penyimpanan
$nim = isset($_GET['nim']) ? htmlspecialchars($_GET['nim']) : 'N/A';
$nama = isset($_GET['nama']) ? htmlspecialchars($_GET['nama']) : 'N/A';
$prodi = isset($_GET['prodi']) ? htmlspecialchars($_GET['prodi']) : 'N/A';
$jkel = isset($_GET['jkel']) ? htmlspecialchars($_GET['jkel']) : 'N/A';
$alamat = isset($_GET['alamat']) ? htmlspecialchars($_GET['alamat']) : 'N/A';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Hasil Penyimpanan Data</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; }
        .container { 
            width: 600px; 
            margin: 50px auto; 
            padding: 25px; 
            background-color: white; 
            border-radius: 8px; 
            box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h2 { 
            color: #28a745; 
            text-align: center; }
        table { 
            width: 100%; 
            margin-top: 20px; 
            border-collapse: collapse; }
        th, td { 
            padding: 10px; 
            border: 1px solid #ddd; 
            text-align: left; }
        th { 
            background-color: #e9ecef; }
        .btn-kembali { 
            display: block; 
            width: 200px; 
            margin: 20px auto 0; 
            padding: 10px; 
            text-align: center;
            background-color: #007bff; 
            color: white; 
            text-decoration: none; 
            border-radius: 5px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>✅ Data Mahasiswa Berhasil Disimpan!</h2>
    
    <h3>Informasi yang Baru Dimasukkan:</h3>
    
    <table>
        <tr>
            <th>Field</th>
            <th>Nilai</th>
        </tr>
        <tr>
            <td>NIM</td>
            <td><?php echo $nim; ?></td>
        </tr>
        <tr>
            <td>Nama</td>
            <td><?php echo $nama; ?></td>
        </tr>
        <tr>
            <td>Program Studi</td>
            <td><?php echo $prodi; ?></td>
        </tr>
        <tr>
            <td>Jenis Kelamin</td>
            <td><?php echo $jkel; ?></td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td><?php echo nl2br($alamat); ?></td>
        </tr>
    </table>

    <a href="input_mahasiswa.php" class="btn-kembali">Input Data Mahasiswa Baru</a>
</div>

</body>
</html>