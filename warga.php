<?php
include 'koneksi.php';
//inisialisasi variabel
$nik            = "";
$nama           = "";
$jenis_kelamin  = "";
$tanggal_lahir  = "";
$pendidikan     = "";
$status_warga   = "";
$sukses         = "";
$error          = "";

if (isset($_GET['op'])) {
    $op = $_GET['op'];
} else {
    $op = "";
}
//buat delete
if ($op == 'delete') {
    $id     = $_GET['id'];
    $sql1   = "delete from warga where id_warga ='$id'";
    $q1     = mysqli_query($koneksi, $sql1);
    if ($q1) {
        $sukses = "berhasil dihapus";
    } else {
        $error  = "gagal hapus data";
    }
}

//buat edit
if ($op == 'edit') {
    $id              = $_GET['id'];
    $sql1            = "select * from warga where id_warga = '$id'";
    $q1              = mysqli_query($koneksi, $sql1);
    $r1              = mysqli_fetch_array($q1);
    $nik             = $r1['nik'];
    $nama            = $r1['nama'];
    $jenis_kelamin   = $r1['jenis_kelamin'];
    $tanggal_lahir   = $r1['tanggal_lahir'];
    $pendidikan      = $r1['pendidikan'];
    $status_warga    = $r1['status_warga'];

    if ($id == '') {
        $error = 'data gak nemu';
    }
}
//untuk create data
if (isset($_POST['simpan'])) {
    $nik             = $_POST['nik'];
    $nama            = $_POST['nama'];
    $jenis_kelamin   = $_POST['jenis_kelamin'];
    $tanggal_lahir   = $_POST['tanggal_lahir'];
    $pendidikan      = $_POST['pendidikan'];
    $status_warga    = $_POST['status_warga'];

    //untuk update data
    if ($nik && $nama && $jenis_kelamin) {
        if ($op == 'edit') {
            $sql1   = "update warga set 
                        nik='$nik',
                        nama='$nama',
                        jenis_kelamin='$jenis_kelamin',
                        tanggal_lahir='$tanggal_lahir',
                        pendidikan='$pendidikan',
                        status_warga='$status_warga'
                        where id_warga='$id'";
            $q1     = mysqli_query($koneksi, $sql1);
            if ($q1) {
                $sukses = 'data berhasil diupdate';
            }
        } else { //untuk update (insert)
            $sql1 = "insert into warga
            (nik,nama,jenis_kelamin,tanggal_lahir,pendidikan,status_warga)
            values
            ('$nik','$nama','$jenis_kelamin','$tanggal_lahir','$pendidikan','$status_warga')";
            $q1   = mysqli_query($koneksi, $sql1);
            if ($q1) {
                $sukses = "berhasil masukin data";
            } else {
                $error = "error masukin data";
            }
        }
    } else {
        $error = "silahkan masukin semua data";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>projek_desa</title>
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
        <div class="card">
            <div class="card-header">Create / Edit Data Warga</div>
            <div class="card-header text-white bg-secondary d-flex justify-content-between align-items-center">
                <span>Data Keuangan Desa</span>
                <a href="index.php" class="btn btn-warning btn-sm">Kembali</a>
            </div>
            <div class="card-body">
                <!-- notif sukses dan error-->
                <?php if ($error) { ?>
                    <div class="alert alert-danger" role="alert"><?php echo $error ?></div>
                    <?php header("refresh:2;url=warga.php"); ?>
                <?php } ?>

                <?php if ($sukses) { ?>
                    <div class="alert alert-success" role="alert"><?php echo $sukses ?></div>
                    <?php header("refresh:2;url=warga.php"); ?>
                <?php } ?>
                <!-- form untuk input data  -->
                <form action="" method="POST">

                    <div class="mb-3 row">
                        <label class="col-sm-2 col-form-label">NIK</label>
                        <div class="col-sm-10">
                            <input type="text" name="nik" class="form-control" value="<?php echo $nik ?>">
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label class="col-sm-2 col-form-label">Nama</label>
                        <div class="col-sm-10">
                            <input type="text" name="nama" class="form-control" value="<?php echo $nama ?>">
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label class="col-sm-2 col-form-label">Jenis Kelamin</label>
                        <div class="col-sm-10">
                            <select name="jenis_kelamin" class="form-control">
                                <option value="">-- Pilih --</option>
                                <option value="Laki-laki" <?php if ($jenis_kelamin == "Laki-laki") echo "selected" ?>>Laki-laki</option>
                                <option value="Perempuan" <?php if ($jenis_kelamin == "Perempuan") echo "selected" ?>>Perempuan</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label class="col-sm-2 col-form-label">Tanggal Lahir</label>
                        <div class="col-sm-10">
                            <input type="date" name="tanggal_lahir" class="form-control" value="<?php echo $tanggal_lahir ?>">
                        </div>
                    </div>


                    <div class="mb-3 row">
                        <label class="col-sm-2 col-form-label">Pendidikan</label>
                        <div class="col-sm-10">
                            <select name="pendidikan" class="form-control">
                                <option value="">-- Pilih Pendidikan --</option>
                                <option value="SD" <?php if ($pendidikan == "SD") echo "selected" ?>>SD</option>
                                <option value="SMP" <?php if ($pendidikan == "SMP") echo "selected" ?>>SMP</option>
                                <option value="SMA/SMK" <?php if ($pendidikan == "SMA/SMK") echo "selected" ?>>SMA/SMK</option>
                                <option value="D4/S1" <?php if ($pendidikan == "D4/S1") echo "selected" ?>>D4/S1</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label class="col-sm-2 col-form-label">Status Warga</label>
                        <div class="col-sm-10">
                            <select name="status_warga" class="form-control">
                                <option value="">-- Pilih Status --</option>
                                <option value="Sudah Menikah" <?php if ($status_warga == "Sudah Menikah") echo "selected" ?>>Sudah Menikah</option>
                                <option value="Belum Menikah" <?php if ($status_warga == "Belum Menikah") echo "selected" ?>>Belum Menikah</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-12">
                        <input type="submit" name="simpan" value="Simpan Data" class="btn btn-primary">
                    </div>

                </form>
            </div>
        </div>
        <!-- tabel data yang ada dibawah -->
        <div class="card">
            <div class="card-header text-white bg-secondary">Daftar Warga</div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>NIK</th>
                            <th>Nama</th>
                            <th>Jenis Kelamin</th>
                            <th>Tanggal Lahir</th>
                            <th>Pendidikan</th>
                            <th>Status Warga</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- ini untuk id nya -->
                        <?php
                        $sql2 = "SELECT * FROM warga ORDER BY id_warga DESC";
                        $q2   = mysqli_query($koneksi, $sql2);
                        $urut = 1;
                        while ($r2 = mysqli_fetch_array($q2)) {
                        ?>
                            <!-- kolom tabel yang muncul -->
                            <tr>
                                <th scope="row"><?php echo $urut++ ?></th>
                                <td><?php echo $r2['nik'] ?></td>
                                <td><?php echo $r2['nama'] ?></td>
                                <td><?php echo $r2['jenis_kelamin'] ?></td>
                                <td><?php echo $r2['tanggal_lahir'] ?></td>
                                <td><?php echo $r2['pendidikan'] ?></td>
                                <td><?php echo $r2['status_warga'] ?></td>
                                <td>
                                    <!-- untuk tombol edit dan delete -->
                                    <a href="warga.php?op=edit&id=<?php echo $r2['id_warga'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                    <a href="warga.php?op=delete&id=<?php echo $r2['id_warga'] ?>" onclick="return confirm('Yakin mau dihapus?')" class="btn btn-danger btn-sm">Delete</a>
                                    </a>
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