<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container mt-5 mb-5">
        
        <div class="alert alert-primary shadow-sm" role="alert">
            <h4 class="alert-heading">Tugas Pertemuan 11</h4>
            <p class="mb-0"><strong>NIM:</strong> A12.2024.07235</p>
            <p class="mb-0"><strong>Nama:</strong> GALANG PRASADA ARIYANTO</p>
        </div>

        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h3 class="card-title mb-0">Form Input Mahasiswa</h3>
            </div>
            <div class="card-body">
                <form action="simpanDataMhs.php" method="POST">
                    
                    <div class="mb-3">
                        <label class="form-label">NIM</label>
                        <input type="text" name="nim" class="form-control" required placeholder="Contoh: A11.2023.12345">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tempat Lahir</label>
                            <input type="text" name="tempatLahir" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Lahir</label>
                            <input type="date" name="tanggalLahir" class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jumlah Saudara</label>
                        <input type="number" name="jmlSaudara" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="3" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kota</label>
                        <select name="kota" class="form-select">
                            <option>Semarang</option>
                            <option>Solo</option>
                            <option>Brebes</option>
                            <option>Kudus</option>
                            <option>Demak</option>
                            <option>Salatiga</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label d-block">Jenis Kelamin</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="jk" value="L" required>
                            <label class="form-check-label">Laki-laki</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="jk" value="P" required>
                            <label class="form-check-label">Perempuan</label>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label d-block">Status Keluarga</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="statusKeluarga" value="K" required>
                            <label class="form-check-label">Kawin</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="statusKeluarga" value="B" required>
                            <label class="form-check-label">Belum Kawin</label>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label d-block">Hobi</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="hobi[]" value="Membaca">
                            <label class="form-check-label">Membaca</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="hobi[]" value="Olahraga">
                            <label class="form-check-label">Olahraga</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="hobi[]" value="Musik">
                            <label class="form-check-label">Musik</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="hobi[]" value="Traveling">
                            <label class="form-check-label">Traveling</label>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div class="d-grid gap-2">
                        <input type="submit" class="btn btn-primary" value="Simpan Data">
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>