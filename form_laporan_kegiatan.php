<?php
include 'koneksi.php';

$uraian_hasil    = "";
$kesimpulan      = "";
$tanggal_laporan = "";
$id_kegiatan     = "";
$id_perangkat    = "";
$sukses          = "";
$error           = "";
$mode            = "tambah"; // default mode

// Cek apakah mode edit
if (isset($_GET['id'])) {
    $mode = "edit";
    $id   = $_GET['id'];
    $sql  = "SELECT * FROM laporan_kegiatan WHERE id_laporan = '$id'";
    $q    = mysqli_query($koneksi, $sql);

    if ($q && mysqli_num_rows($q) > 0) {
        $r               = mysqli_fetch_array($q);
        $uraian_hasil    = $r['uraian_hasil'];
        $kesimpulan      = $r['kesimpulan'];
        $tanggal_laporan = $r['tanggal_laporan'];
        $id_kegiatan     = $r['id_kegiatan'];
        $id_perangkat    = $r['id_perangkat'];
    } else {
        $error = "Data tidak ditemukan";
    }
}

// Proses simpan data
if (isset($_POST['simpan'])) {
    $uraian_hasil    = $_POST['uraian_hasil'];
    $kesimpulan      = $_POST['kesimpulan'];
    $tanggal_laporan = $_POST['tanggal_laporan'];
    $id_kegiatan     = $_POST['id_kegiatan'];
    $id_perangkat    = $_POST['id_perangkat'];

    // Validasi data wajib
    if ($uraian_hasil && $kesimpulan && $tanggal_laporan) {

        if (isset($_POST['id']) && $_POST['id'] != '') {
            //  UPDATE
            $id  = $_POST['id'];
            $sql = "UPDATE laporan_kegiatan SET 
                    uraian_hasil = '$uraian_hasil',
                    kesimpulan = '$kesimpulan',
                    tanggal_laporan = '$tanggal_laporan',
                    id_kegiatan = '$id_kegiatan',
                    id_perangkat = '$id_perangkat'
                    WHERE id_laporan = '$id'";
            $q = mysqli_query($koneksi, $sql);
            // notifikasi sukses atau gagal
            if ($q) {
                $sukses = "Data berhasil diupdate";
                header("refresh:1;url=laporan_kegiatan.php");
            } else {
                $error = "Gagal mengupdate data";
            }
        } else {
            // INSERT 
            $sql = "INSERT INTO laporan_kegiatan (uraian_hasil, kesimpulan, tanggal_laporan, id_kegiatan, id_perangkat)
                    VALUES ('$uraian_hasil', '$kesimpulan', '$tanggal_laporan', '$id_kegiatan', '$id_perangkat')";
            $q = mysqli_query($koneksi, $sql);

            if ($q) {
                $sukses = "Data berhasil ditambahkan";
                header("refresh:1;url=laporan_kegiatan.php");
            } else {
                $error = "Gagal menambahkan data";
            }
        }
    } else {
        $error = "Mohon isi semua data yang wajib (Uraian Hasil, Kesimpulan, Tanggal Laporan)";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php echo $mode == "edit" ? "Edit" : "Tambah" ?> Laporan Kegiatan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .mx-auto {
            width: 900px;
        }

        .card {
            margin-top: 10px;
        }
    </style>
</head>

<body>
    <div class="mx-auto">
        <!--form-->
        <div class="card">
            <div class="card-header text-white bg-primary d-flex justify-content-between align-items-center">
                <span><?php echo $mode == "edit" ? "Edit" : "Tambah" ?> Laporan Kegiatan</span>
                <a href="laporan_kegiatan.php" class="btn btn-light btn-sm">Kembali</a>
            </div>
            <div class="card-body">

                <?php if ($error) { ?>
                    <div class="alert alert-danger" role="alert"><?php echo $error ?></div>
                <?php } ?>

                <?php if ($sukses) { ?>
                    <div class="alert alert-success" role="alert"><?php echo $sukses ?></div>
                <?php } ?>

                <form action="" method="POST">

                    <?php if ($mode == "edit") { ?>
                        <input type="hidden" name="id" value="<?php echo $_GET['id'] ?>">
                    <?php } ?>

                    <div class="mb-3 row">
                        <label class="col-sm-2 col-form-label">Uraian Hasil <span class="text-danger">*</span></label>
                        <div class="col-sm-10">
                            <textarea name="uraian_hasil" class="form-control" rows="4" required><?php echo $uraian_hasil ?></textarea>
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label class="col-sm-2 col-form-label">Kesimpulan <span class="text-danger">*</span></label>
                        <div class="col-sm-10">
                            <textarea name="kesimpulan" class="form-control" rows="4" required><?php echo $kesimpulan ?></textarea>
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label class="col-sm-2 col-form-label">Tanggal Laporan <span class="text-danger">*</span></label>
                        <div class="col-sm-10">
                            <input type="date" name="tanggal_laporan" class="form-control" value="<?php echo $tanggal_laporan ?>" required>
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label class="col-sm-2 col-form-label">ID Kegiatan</label>
                        <div class="col-sm-10">
                            <input type="number" name="id_kegiatan" class="form-control" value="<?php echo $id_kegiatan ?>">
                            <small class="text-muted">Opsional - Masukkan ID kegiatan yang terkait</small>
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label class="col-sm-2 col-form-label">ID Perangkat</label>
                        <div class="col-sm-10">
                            <input type="number" name="id_perangkat" class="form-control" value="<?php echo $id_perangkat ?>">
                            <small class="text-muted">Opsional - Masukkan ID perangkat yang bertanggung jawab</small>
                        </div>
                    </div>

                    <div class="col-12">
                        <button type="submit" name="simpan" class="btn btn-primary">
                            <?php echo $mode == "edit" ? "Update Data" : "Simpan Data" ?>
                        </button>
                        <a href="laporan_kegiatan.php" class="btn btn-secondary">Batal</a>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>