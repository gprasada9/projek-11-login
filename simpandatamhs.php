<?php
include "koneksi.php";

$xnim           = $_POST['nim'];
$xnama          = $_POST['nama'];
$xtempatLahir   = $_POST['tempatLahir'];
$xtanggalLahir  = $_POST['tanggalLahir'];
$xjmlSaudara    = $_POST['jmlSaudara'];
$xalamat        = $_POST['alamat'];
$xkota          = $_POST['kota'];
$xjk            = $_POST['jk'];
$xstatusKeluarga= $_POST['statusKeluarga'];
$xemail         = $_POST['email'];
$xpass          = password_hash($_POST['password'], PASSWORD_DEFAULT);

$xhobi = "";
if (isset($_POST['hobi'])) {
    $xhobi = implode(", ", $_POST['hobi']);
}

$sql = "INSERT INTO mhs (nim, nama, tempatLahir, tanggalLahir, jmlSaudara, alamat, kota, jenisKelamin, statusKeluarga, hobi, email, pass) 
        VALUES ('$xnim', '$xnama', '$xtempatLahir', '$xtanggalLahir', '$xjmlSaudara', '$xalamat', '$xkota', '$xjk', '$xstatusKeluarga', '$xhobi', '$xemail', '$xpass')";

// Simpan status untuk ditampilkan di HTML bawah
$status = "";
$message = "";

if (mysqli_query($koneksi, $sql)) {
    $status = "success";
    $message = "Data berhasil disimpan ke database!";
} else {
    $status = "error";
    $message = "Gagal menyimpan data: " . mysqli_error($koneksi);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Proses Simpan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow-sm col-md-6 mx-auto">
            <div class="card-body text-center">
                <?php if ($status == 'success') { ?>
                    <div class="alert alert-success">
                        <h4 class="alert-heading">Berhasil!</h4>
                        <p><?= $message; ?></p>
                        <hr>
                        <a href="tampilDataMhs.php" class="btn btn-primary">Lihat Data Mahasiswa</a>
                        <a href="tambahDataMhs.php" class="btn btn-outline-secondary">Input Lagi</a>
                    </div>
                <?php } else { ?>
                    <div class="alert alert-danger">
                        <h4 class="alert-heading">Gagal!</h4>
                        <p><?= $message; ?></p>
                        <hr>
                        <a href="tambahDataMhs.php" class="btn btn-warning">Kembali ke Form</a>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</body>
</html>