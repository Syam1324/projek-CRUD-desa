<?php
include 'koneksi.php';

//inisialisasi variabel
$jenis         = "";
$tanggal       = "";
$bukti         = "";
$tahun         = "";
$keterangan    = "";
$nominal       = "";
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
  $sql1   = "delete from keuangan where id_keuangan ='$id'";
  $q1     = mysqli_query($koneksi, $sql1);
  if ($q1) {
    $sukses = "berhasil dihapus";
  } else {
    $error  = "gagal hapus data";
  }
}
/* untuk edit data */
if ($op == 'edit') {
  $id          = $_GET['id'];
  $sql1        = "select * from keuangan where id_keuangan = '$id'";
  $q1          = mysqli_query($koneksi, $sql1);
  $r1          = mysqli_fetch_array($q1);
  $jenis       = $r1['jenis_transaksi'];
  $tanggal     = $r1['tanggal_transaksi'];
  $tahun       = $r1['tahun_anggaran'];
  $keterangan  = $r1['keterangan'];
  $nominal     = $r1['nominal'];

  if ($id == '') {
    $error = 'data gak nemu';
  }
}
//untuk create data
if (isset($_POST['simpan'])) {
  $jenis          = $_POST['jenis'];
  $tanggal        = $_POST['tanggal'];
  $tahun          = $_POST['tahun'];
  $keterangan     = $_POST['keterangan'];
  $nominal        = $_POST['nominal'];
  //ini buat upload file
  $nama_file = $_FILES['bukti']['name'];
  $tmp_file  = $_FILES['bukti']['tmp_name'];
  $path      = "bukti_transaksi/";

  //ngecek upload file baru ato gak
  if (!empty($nama_file)) {
    move_uploaded_file($tmp_file, $path . $nama_file);
    $bukti_baru = $nama_file;
  } else {
    if ($op == 'edit') {
      $bukti_baru = $bukti;
    } else {
      $bukti_baru = "";
    }
  }

  //untuk update data
  if ($jenis && $tanggal && $tahun && $keterangan && $nominal) {
    if ($op == 'edit') {
      $sql1   = "update keuangan set jenis_transaksi='$jenis', tanggal_transaksi='$tanggal', bukti_transaksi='$bukti', tahun_anggaran='$tahun' , keterangan='$keterangan', nominal='$nominal'  where id_keuangan='$id'";
      $q1     = mysqli_query($koneksi, $sql1);
      if ($q1) {
        $sukses = 'data berhasil diupdate';
      }
    } else { //untuk masukin/insert data baru
      $sql1 = "insert into keuangan(jenis_transaksi,tanggal_transaksi,bukti_transaksi,tahun_anggaran,keterangan,nominal) values ('$jenis','$tanggal','$bukti','$tahun','$keterangan','$nominal')";
      $q1   = mysqli_query($koneksi, $sql1);
      /* notifikasi sukses atau gagal */
      if ($q1) {
        $sukses = "berhasil masukin data";
      } else {
        $error = "error masukin data";
      }
    }
    //jika ada kotak input yang kosong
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
      width: 800px;
    }

    .card {
      margin-top: 10px;
    }
  </style>
</head>

<body>
  <div class="mx-auto">
    <div class="card">
      <!-- form untuk input data  -->
      <div class="card-header">Create / Edit Data Keuangan</div>
      <div class="card-header text-white bg-secondary d-flex justify-content-between align-items-center">
        <span>Data Keuangan Desa</span>
        <a href="index.php" class="btn btn-warning btn-sm">Kembali</a>
      </div>
      <div class="card-body">
        <!-- notifikasi sukses atau gagal -->
        <?php if ($error) { ?>
          <div class="alert alert-danger" role="alert"><?php echo $error ?></div>
        <?php header("refresh:2;url=keuangan.php");
        } ?>

        <?php if ($sukses) { ?>
          <div class="alert alert-success" role="alert"><?php echo $sukses ?></div>
        <?php header("refresh:2;url=keuangan.php");
        } ?>
        <!-- form untuk input data  -->
        <form action="" method="POST" enctype="multipart/form-data">

          <div class="mb-3 row">
            <label for="jenis" class="col-sm-2 col-form-label">Jenis Transaksi</label>
            <!-- dropdown untuk jenis transaksi -->
            <div class="col-sm-10">
              <select class="form-control" name="jenis" id="jenis">
                <option value="">-- Jenis Transaksi --</option>
                <option value="Pemasukan" <?php if ($jenis == "Pemasukan") echo "selected" ?>>Pemasukan</option>
                <option value="Pengeluaran" <?php if ($jenis == "Pengeluaran") echo "selected" ?>>Pengeluaran</option>
              </select>
            </div>
          </div>

          <div class="mb-3 row">
            <label for="tanggal" class="col-sm-2 col-form-label">Tanggal transaksi</label>
            <div class="col-sm-10">
              <input type="date" class="form-control" id="tanggal" name="tanggal" value="<?php echo $tanggal ?>">
            </div>
          </div>

          <div class="mb-3 row">
            <label for="nominal" class="col-sm-2 col-form-label">Nominal (Rp)</label>
            <div class="col-sm-10">
              <input type="number" class="form-control" id="nominal" name="nominal" value="<?php echo $nominal ?>">
            </div>
          </div>

          <div class="mb-3 row">
            <label for="tahun_anggaran" class="col-sm-2 col-form-label">Tahun</label>
            <div class="col-sm-10">
              <input type="number" class="form-control" id="tahun" name="tahun" value="<?php echo $tahun ?>" placeholder="Contoh: 2025">
            </div>
          </div>

          <div class="mb-3 row">
            <label for="keterangan" class="col-sm-2 col-form-label">Keterangan</label>
            <div class="col-sm-10">
              <input type="text" class="form-control" id="keterangan" name="keterangan" value="<?php echo $keterangan ?>">
            </div>
          </div>
          <!-- upload bukti transaksi yang berupa file -->
          <div class="mb-3 row">
            <label for="bukti" class="col-sm-2 col-form-label">Bukti Transaksi</label>
            <div class="col-sm-10">
              <input type="file" class="form-control" id="bukti" name="bukti">
              <?php if ($bukti) {
                echo "File saat ini: " . $bukti;
              } ?>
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
      <div class="card-header text-white bg-secondary">Data Keuangan Desa</div>
      <div class="card-body">
        <table class="table">
          <thead>
            <tr>
              <th scope="col">#</th>
              <th scope="col">Jenis</th>
              <th scope="col">Tanggal</th>
              <th scope="col">Nominal</th>
              <th scope="col">Keterangan</th>
              <th scope="col">Bukti</th>
              <th scope="col">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <!-- ini untuk id nya -->
            <?php
            $sql2 = "select * from keuangan order by id_keuangan desc";
            $q2   = mysqli_query($koneksi, $sql2);
            $urut = 1;
            while ($r2 = mysqli_fetch_array($q2)) {
              $id_keuangan       = $r2['id_keuangan'];
              $jenis_transaksi   = $r2['jenis_transaksi'];
              $tanggal_transaksi = $r2['tanggal_transaksi'];
              $nominal           = $r2['nominal'];
              $keterangan        = $r2['keterangan'];
              $bukti_transaksi   = $r2['bukti_transaksi'];
            ?>
              <tr>
                <th scope="row"><?php echo $urut++ ?></th>
                <td><?php echo $jenis_transaksi ?></td>
                <td><?php echo $tanggal_transaksi ?></td>
                <td>Rp <?php echo number_format($nominal, 0, ',', '.') ?></td>
                <td><?php echo $keterangan ?></td>
                <td>
                  <?php if ($bukti_transaksi) { ?>
                    <a href="uploads/<?php echo $bukti_transaksi ?>" target="_blank">Lihat</a>
                  <?php } else {
                    echo "-";
                  } ?>
                </td>
                <!-- untuk tombol edit dan delete -->
                <td>
                  <a href="keuangan.php?op=edit&id=<?php echo $id_keuangan ?>"><button type="button" class="btn btn-warning btn-sm">Edit</button></a>
                  <a href="keuangan.php?op=delete&id=<?php echo $id_keuangan ?>" onclick="return confirm('Yakin mau dihapus?')"><button type="button" class="btn btn-danger btn-sm">Delete</button></a>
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