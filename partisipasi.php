<?php
include 'koneksi.php';

/* INISIALISASI  */
$id_partisipasi = "";
$id_warga = "";
$id_kegiatan = "";
$peran = "";
$kehadiran = "";
$hak_akses = "";

$sukses = "";
$error  = "";

$op = isset($_GET['op']) ? $_GET['op'] : "";
$id = isset($_GET['id']) ? $_GET['id'] : "";

/*  DELETE  */
if ($op == 'delete' && $id) {
    $sql = "DELETE FROM partisipasi WHERE id_partisipasi='$id'";
    if (mysqli_query($koneksi, $sql)) {
        $sukses = "Data partisipasi berhasil dihapus";
    } else {
        $error = "Gagal menghapus data partisipasi";
    }
}

/*  EDIT  */
if ($op == 'edit' && $id) {
    $q = mysqli_query(
        $koneksi,
        "SELECT * FROM partisipasi WHERE id_partisipasi='$id'"
    );
    $r = mysqli_fetch_assoc($q);

    if ($r) {
        $id_partisipasi = $r['id_partisipasi'];
        $id_warga       = $r['id_warga'];
        $id_kegiatan    = $r['id_kegiatan'];
        $peran          = $r['peran'];
        $kehadiran      = $r['kehadiran'];
        $hak_akses      = $r['hak_akses'];
    } else {
        $error = "Data partisipasi tidak ditemukan";
    }
}

/*  SIMPAN  */
if (isset($_POST['simpan'])) {
    $id_partisipasi = $_POST['id_partisipasi'];
    $id_warga       = $_POST['id_warga'];
    $id_kegiatan    = $_POST['id_kegiatan'];
    $peran          = $_POST['peran'];
    $kehadiran      = $_POST['kehadiran'];
    $hak_akses      = $_POST['hak_akses'];

    if ($id_warga && $id_kegiatan && $peran) {

        if ($op == 'edit' && $id_partisipasi) {
            /* UPDATE */
            $sql = "UPDATE partisipasi SET
                    id_warga='$id_warga',
                    id_kegiatan='$id_kegiatan',
                    peran='$peran',
                    kehadiran='$kehadiran',
                    hak_akses='$hak_akses'
                    WHERE id_partisipasi='$id_partisipasi'";
        } else {
            /* INSERT */
            $sql = "INSERT INTO partisipasi
                    (id_warga, id_kegiatan, peran, kehadiran, hak_akses)
                    VALUES
                    ('$id_warga','$id_kegiatan','$peran','$kehadiran','$hak_akses')";
        }

        if (mysqli_query($koneksi, $sql)) {
            $sukses = "Data partisipasi berhasil disimpan";
        } else {
            $error = "Gagal menyimpan data partisipasi";
        }
    } else {
        $error = "Warga, kegiatan, dan peran wajib diisi";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>CRUD Partisipasi Warga</title>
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

        <!--  FORM  -->
        <div class="card">
            <div class="card-header bg-secondary text-white">
                Form Partisipasi Warga
            </div>

            <div class="card-body">
                <?php if ($error) { ?><div class="alert alert-danger"><?= $error ?></div><?php } ?>
                <?php if ($sukses) { ?><div class="alert alert-success"><?= $sukses ?></div><?php } ?>

                <form method="POST">
                    <input type="hidden" name="id_partisipasi" value="<?= $id_partisipasi ?>">

                    <!-- WARGA -->
                    <select name="id_warga" class="form-control mb-2">
                        <option value="">-- Pilih Warga --</option>
                        <?php
                        $qw = mysqli_query($koneksi, "SELECT * FROM warga");
                        while ($w = mysqli_fetch_assoc($qw)) {
                            $sel = ($w['id_warga'] == $id_warga) ? "selected" : "";
                            echo "<option value='{$w['id_warga']}' $sel>{$w['nama']} - {$w['nik']}</option>";
                        }
                        ?>
                    </select>

                    <!-- KEGIATAN -->
                    <select name="id_kegiatan" class="form-control mb-2">
                        <option value="">-- Pilih Kegiatan --</option>
                        <?php
                        $qk = mysqli_query($koneksi, "SELECT * FROM kegiatan");
                        while ($k = mysqli_fetch_assoc($qk)) {
                            $sel = ($k['id_kegiatan'] == $id_kegiatan) ? "selected" : "";
                            echo "<option value='{$k['id_kegiatan']}' $sel>{$k['nama_kegiatan']}</option>";
                        }
                        ?>
                    </select>

                    <input class="form-control mb-2" name="peran"
                        placeholder="Peran (Panitia / Peserta)"
                        value="<?= $peran ?>">

                    <select name="kehadiran" class="form-control mb-2">
                        <option value="">-- Kehadiran --</option>
                        <option value="Hadir" <?= ($kehadiran == 'Hadir') ? 'selected' : '' ?>>Hadir</option>
                        <option value="Tidak Hadir" <?= ($kehadiran == 'Tidak Hadir') ? 'selected' : '' ?>>Tidak Hadir</option>
                        <option value="Izin" <?= ($kehadiran == 'Izin') ? 'selected' : '' ?>>Izin</option>
                    </select>

                    <select name="hak_akses" class="form-control mb-3">
                        <option value="">-- Hak Akses --</option>
                        <option value="peserta" <?= ($hak_akses == 'peserta') ? 'selected' : '' ?>>Peserta</option>
                        <option value="koordinator" <?= ($hak_akses == 'koordinator') ? 'selected' : '' ?>>Koordinator</option>
                    </select>

                    <button class="btn btn-primary" name="simpan">Simpan Data</button>
                </form>
            </div>
        </div>

        <!--  TABEL  -->
        <div class="card">
            <div class="card-header bg-secondary text-white">
                Data Partisipasi
            </div>

            <div class="card-body table-responsive">
                <table class="table table-bordered table-sm">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama Warga</th>
                            <th>Kegiatan</th>
                            <th>Peran</th>
                            <th>Kehadiran</th>
                            <th>Hak Akses</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $q = mysqli_query($koneksi, "
                            SELECT p.id_partisipasi, p.peran, p.kehadiran, p.hak_akses,
                                w.nama, k.nama_kegiatan
                            FROM partisipasi p
                            JOIN warga w ON p.id_warga = w.id_warga
                            JOIN kegiatan k ON p.id_kegiatan = k.id_kegiatan
                            ORDER BY p.id_partisipasi DESC
                        ");
                        $no = 1;
                        while ($r = mysqli_fetch_assoc($q)) {
                        ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $r['nama'] ?></td>
                                <td><?= $r['nama_kegiatan'] ?></td>
                                <td><?= $r['peran'] ?></td>
                                <td><?= $r['kehadiran'] ?></td>
                                <td><?= $r['hak_akses'] ?></td>
                                <td>
                                    <a href="partisipasi.php?op=edit&id=<?= $r['id_partisipasi'] ?>"
                                        class="btn btn-warning btn-sm">Edit</a>
                                    <a href="partisipasi.php?op=delete&id=<?= $r['id_partisipasi'] ?>"
                                        onclick="return confirm('Yakin hapus data?')"
                                        class="btn btn-danger btn-sm">Delete</a>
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