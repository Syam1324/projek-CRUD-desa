<?php
include 'koneksi.php';

//inisialisasi variabel
$nama          = "";
$jabatan       = "";
$kontak        = "";
$username      = "";
$password      = "";
$hak_akses     = "";
$sukses        = "";
$error         = "";

if (isset($_GET['op'])) {
    $op = $_GET['op'];
} else {
    $op = "";
}
//buat delete
if ($op == 'delete') {
    $id     = $_GET['id'];
    $sql1   = "delete from perangkat_desa where id_perangkat ='$id'";
    $q1     = mysqli_query($koneksi, $sql1);
    if ($q1) {
        $sukses = "berhasil dihapus";
    } else {
        $error  = "gagal hapus data";
    }
}

// untuk edit data 
if ($op == 'edit') {
    $id          = $_GET['id'];
    $sql1        = "select * from perangkat_desa where id_perangkat = '$id'";
    $q1          = mysqli_query($koneksi, $sql1);
    $r1          = mysqli_fetch_array($q1);
    $nama        = $r1['nama'];
    $jabatan     = $r1['jabatan'];
    $kontak      = $r1['kontak'];
    $username    = $r1['username'];
    $password    = $r1['password'];
    $hak_akses   = $r1['hak_akses'];

    if ($id == '') {
        $error = 'data gak nemu';
    }
}
//untuk create data
if (isset($_POST['simpan'])) {
    $nama            = $_POST['nama'];
    $jabatan        = $_POST['jabatan'];
    $kontak          = $_POST['kontak'];
    $username        = $_POST['username'];
    $password        = $_POST['password'];
    $hak_akses       = $_POST['hak_akses'];

    //untuk update data
    if ($nama && $jabatan && $kontak && $username && $password && $hak_akses) {
        if ($op == 'edit') {
            $sql1   = "update perangkat_desa set nama='$nama', jabatan='$jabatan', kontak='$kontak', username='$username' , password='$password', hak_akses='$hak_akses'  where id_perangkat='$id'";
            $q1     = mysqli_query($koneksi, $sql1);
            if ($q1) {
                $sukses = 'data berhasil diupdate';
            }
        } else { //untuk insert
            $sql1 = "insert into perangkat_desa(nama,jabatan,kontak,username,password,hak_akses) values ('$nama','$jabatan','$kontak','$username','$password','$hak_akses')";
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
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
        crossorigin="anonymous" />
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
            <div class="card-header">Create / Edit Perangkat Desa</div>
            <div class="card-body">
                <!-- notifikasi sukses atau gagal -->
                <?php if ($error) { ?>
                    <div class="alert alert-danger" role="alert"><?php echo $error ?></div>
                    <?php header("refresh:2;url=perangkat_desa.php"); ?>
                <?php } ?>

                <?php if ($sukses) { ?>
                    <div class="alert alert-success" role="alert"><?php echo $sukses ?></div>
                    <?php header("refresh:2;url=perangkat_desa.php"); ?>
                <?php } ?>
                <!-- form untuk input data  -->
                <form action="" method="POST">

                    <div class="mb-3 row">
                        <label for="nama" class="col-sm-2 col-form-label">Nama Lengkap</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="nama" name="nama" value="<?php echo $nama ?>">
                        </div>
                    </div>
                    <!-- dropdown jabatan -->
                    <div class="mb-3 row">
                        <label for="jabatan" class="col-sm-2 col-form-label">Jabatan</label>
                        <div class="col-sm-10">
                            <select class="form-control" name="jabatan" id="jabatan">
                                <option value="">-- Pilih Jabatan --</option>
                                <option value="Kepala Desa" <?php if ($jabatan == "Kepala Desa") echo "selected" ?>>Kepala Desa</option>
                                <option value="Sekretaris Desa" <?php if ($jabatan == "Sekretaris Desa") echo "selected" ?>>Sekretaris Desa</option>
                                <option value="Bendahara" <?php if ($jabatan == "Bendahara") echo "selected" ?>>Bendahara</option>
                                <option value="Kasi Pemerintahan" <?php if ($jabatan == "Kasi Pemerintahan") echo "selected" ?>>Kasi Pemerintahan</option>
                                <option value="Kasi Kesejahteraan" <?php if ($jabatan == "Kasi Kesejahteraan") echo "selected" ?>>Kasi Kesejahteraan</option>
                                <option value="Kaur Umum" <?php if ($jabatan == "Kaur Umum") echo "selected" ?>>Kaur Umum</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="kontak" class="col-sm-2 col-form-label">No HP / Kontak</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="kontak" name="kontak" value="<?php echo $kontak ?>">
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="username" class="col-sm-2 col-form-label">Username</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="username" name="username" value="<?php echo $username ?>">
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="password" class="col-sm-2 col-form-label">Password</label>
                        <div class="col-sm-10">
                            <input type="password" class="form-control" id="password" name="password" value="<?php echo $password ?>" placeholder="Masukkan Password">
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="hak_akses" class="col-sm-2 col-form-label">Hak Akses</label>
                        <div class="col-sm-10">
                            <select class="form-control" name="hak_akses" id="hak_akses">
                                <option value="">-- Pilih Akses --</option>
                                <option value="admin" <?php if ($hak_akses == "admin") echo "selected" ?>>Admin</option>
                                <option value="petugas" <?php if ($hak_akses == "petugas") echo "selected" ?>>Petugas</option>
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
            <div class="card-header text-white bg-secondary">Daftar Perangkat Desa</div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Nama</th>
                            <th scope="col">Jabatan</th>
                            <th scope="col">Kontak</th>
                            <th scope="col">Username</th>
                            <th scope="col">Hak Akses</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // PENTING: Select dari tabel perangkat_desa, BUKAN keuangan
                        $sql2 = "SELECT * FROM perangkat_desa ORDER BY id_perangkat DESC";
                        $q2   = mysqli_query($koneksi, $sql2);
                        $urut = 1;
                        while ($r2 = mysqli_fetch_array($q2)) {
                            $id_perangkat = $r2['id_perangkat'];
                            $nama         = $r2['nama'];
                            $jabatan      = $r2['jabatan'];
                            $kontak       = $r2['kontak'];
                            $username     = $r2['username'];
                            $hak_akses    = $r2['hak_akses'];
                        ?>
                            <tr>
                                <th scope="row"><?php echo $urut++ ?></th>
                                <td><?php echo $nama ?></td>
                                <td><?php echo $jabatan ?></td>
                                <td><?php echo $kontak ?></td>
                                <td><?php echo $username ?></td>
                                <td>
                                    <?php if ($hak_akses == 'admin') { ?>
                                        <span class="badge bg-danger">Admin</span>
                                    <?php } else { ?>
                                        <span class="badge bg-primary">Petugas</span>
                                    <?php } ?>
                                </td>
                                <!-- tombol edit dan delete -->
                                <td>
                                    <a href="perangkat_desa.php?op=edit&id=<?php echo $id_perangkat ?>"><button type="button" class="btn btn-warning btn-sm">Edit</button></a>
                                    <a href="perangkat_desa.php?op=delete&id=<?php echo $id_perangkat ?>" onclick="return confirm('Yakin mau dihapus?')"><button type="button" class="btn btn-danger btn-sm">Delete</button></a>
                                </td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>