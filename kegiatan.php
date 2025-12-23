<?php
include 'koneksi.php';

/* inisialisasi variabel */
$nama_kegiatan = "";
$jenis_kegiatan = "";
$lokasi_kegiatan = "";
$tanggal_pelaksanaan = "";
$deskripsi = $dokumentasi = "";
$sukses = "";
$error  = "";

/* mendapatkan nilai dari url */
$op = isset($_GET['op']) ? $_GET['op'] : "";
$id = isset($_GET['id']) ? $_GET['id'] : "";

/*  delete  */
if ($op == 'delete' && $id) {
    if (mysqli_query($koneksi, "DELETE FROM kegiatan WHERE id_kegiatan='$id'")) {
        $sukses = "Data berhasil dihapus";
    } else {
        $error = "Gagal menghapus data";
    }
}

/* edit */
if ($op == 'edit' && $id) {
    $q = mysqli_query($koneksi, "SELECT * FROM kegiatan WHERE id_kegiatan='$id'");
    $r = mysqli_fetch_assoc($q);

    if ($r) {
        $nama_kegiatan        = $r['nama_kegiatan'];
        $jenis_kegiatan       = $r['jenis_kegiatan'];
        $lokasi_kegiatan      = $r['lokasi_kegiatan'];
        $tanggal_pelaksanaan  = $r['tanggal_pelaksanaan'];
        $deskripsi            = $r['deskripsi'];
        $dokumentasi          = $r['dokumentasi'];
    } else {
        $error = "Data tidak ditemukan";
    }
}

/*  SIMPAN , INSERT / UPDATE  */
if (isset($_POST['simpan'])) {
    $nama_kegiatan       = $_POST['nama_kegiatan'];
    $jenis_kegiatan      = $_POST['jenis_kegiatan'];
    $lokasi_kegiatan     = $_POST['lokasi_kegiatan'];
    $tanggal_pelaksanaan = $_POST['tanggal_pelaksanaan'];
    $deskripsi           = $_POST['deskripsi'];
    $dokumentasi         = $_POST['dokumentasi'];
    /* validasi input */
    if ($nama_kegiatan && $tanggal_pelaksanaan) {
        if ($op == 'edit' && $id) {
            $sql = "UPDATE kegiatan SET
                nama_kegiatan='$nama_kegiatan',
                jenis_kegiatan='$jenis_kegiatan',
                lokasi_kegiatan='$lokasi_kegiatan',
                tanggal_pelaksanaan='$tanggal_pelaksanaan',
                deskripsi='$deskripsi',
                dokumentasi='$dokumentasi'
                WHERE id_kegiatan='$id'";
        } else {
            $sql = "INSERT INTO kegiatan
                (nama_kegiatan, jenis_kegiatan, lokasi_kegiatan, tanggal_pelaksanaan, deskripsi, dokumentasi)
                VALUES
                ('$nama_kegiatan','$jenis_kegiatan','$lokasi_kegiatan','$tanggal_pelaksanaan','$deskripsi','$dokumentasi')";
        }
        /* notifikasi sukses atau gagal */
        if (mysqli_query($koneksi, $sql)) {
            $sukses = "Data berhasil disimpan";
        } else {
            $error = "Gagal menyimpan data";
        }
    } else {
        $error = "Nama kegiatan dan tanggal pelaksanaan wajib diisi";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>CRUD Kegiatan Desa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .mx-auto {
            width: 1000px;
        }

        .card {
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <div class="mx-auto">

        <!-- form untuk input data  -->
        <div class="card">
            <div class="card-header bg-secondary text-white d-flex justify-content-between">
                <span>Form Kegiatan</span>
                <a href="index.php" class="btn btn-warning btn-sm">Kembali</a>
            </div>
            <!-- notifikasi sukses atau gagal -->
            <div class="card-body">
                <?php if ($error) { ?><div class="alert alert-danger"><?= $error ?></div><?php } ?>
                <?php if ($sukses) { ?><div class="alert alert-success"><?= $sukses ?></div><?php } ?>

                <form method="POST">
                    <input class="form-control mb-2" name="nama_kegiatan" placeholder="Nama Kegiatan" value="<?= $nama_kegiatan ?>">
                    <input class="form-control mb-2" name="jenis_kegiatan" placeholder="Jenis Kegiatan" value="<?= $jenis_kegiatan ?>">
                    <input class="form-control mb-2" name="lokasi_kegiatan" placeholder="Lokasi" value="<?= $lokasi_kegiatan ?>">
                    <input type="date" class="form-control mb-2" name="tanggal_pelaksanaan" value="<?= $tanggal_pelaksanaan ?>">
                    <textarea class="form-control mb-2" name="deskripsi" placeholder="Deskripsi"><?= $deskripsi ?></textarea>
                    <input class="form-control mb-3" name="dokumentasi" placeholder="Link Dokumentasi" value="<?= $dokumentasi ?>">
                    <button class="btn btn-primary" name="simpan">Simpan Data</button>
                </form>
            </div>
        </div>

        <!-- tabel -->
        <div class="card">
            <div class="card-header bg-secondary text-white">Data Kegiatan</div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-sm">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama</th>
                            <th>Jenis</th>
                            <th>Lokasi</th>
                            <th>Tanggal</th>
                            <th>Deskripsi</th>
                            <th>Dokumentasi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <!-- tabel data yang ada dibawah -->
                    <tbody>

                        <?php
                        $q = mysqli_query($koneksi, "SELECT * FROM kegiatan ORDER BY id_kegiatan DESC");
                        $no = 1;
                        while ($r = mysqli_fetch_assoc($q)) {
                        ?>

                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $r['nama_kegiatan'] ?></td>
                                <td><?= $r['jenis_kegiatan'] ?></td>
                                <td><?= $r['lokasi_kegiatan'] ?></td>
                                <td><?= $r['tanggal_pelaksanaan'] ?></td>
                                <td><?= $r['deskripsi'] ?></td>
                                <td>
                                    <?php if ($r['dokumentasi']) { ?>
                                        <a href="<?= $r['dokumentasi'] ?>" target="_blank">Lihat</a>
                                    <?php } else {
                                        echo "-";
                                    } ?>
                                </td>
                                <!-- untuk tombol edit dan delete -->
                                <td>
                                    <a href="kegiatan.php?op=edit&id=<?= $r['id_kegiatan'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                    <a href="kegiatan.php?op=delete&id=<?= $r['id_kegiatan'] ?>" onclick="return confirm('Yakin mo dihapus datanya?')" class="btn btn-danger btn-sm">Delete</a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</body>

</html>