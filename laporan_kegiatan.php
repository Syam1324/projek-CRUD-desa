<?php
include 'koneksi.php';

$sukses = "";
$error  = "";

// Handle delete
if (isset($_GET['op']) && $_GET['op'] == 'delete' && isset($_GET['id'])) {
    $id   = $_GET['id'];
    $sql  = "DELETE FROM laporan_kegiatan WHERE id_laporan = '$id'";
    $q    = mysqli_query($koneksi, $sql);
    if ($q) {
        $sukses = "Data berhasil dihapus";
    } else {
        $error  = "Gagal menghapus data";
    }
}

// Pagination & Search settings
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Build query with search
$where = "";
if ($search != '') {
    $where = "WHERE uraian_hasil LIKE '%$search%' OR kesimpulan LIKE '%$search%'";
}

// Count total records
$sql_count = "SELECT COUNT(*) as total FROM laporan_kegiatan $where";
$q_count = mysqli_query($koneksi, $sql_count);
$total_records = mysqli_fetch_array($q_count)['total'];
$total_pages = ceil($total_records / $limit);

// Get data with limit
$sql = "SELECT * FROM laporan_kegiatan $where ORDER BY id_laporan DESC LIMIT $start, $limit";
$q = mysqli_query($koneksi, $sql);

// Calculate showing info
$showing_start = $total_records > 0 ? $start + 1 : 0;
$showing_end = min($start + $limit, $total_records);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Laporan Kegiatan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .mx-auto {
            width: 1100px;
        }

        .card {
            margin-top: 10px;
        }

        .dataTables_wrapper {
            padding: 20px;
        }

        .dataTables_filter {
            float: right;
            margin-bottom: 15px;
        }

        .dataTables_length {
            float: left;
            margin-bottom: 15px;
        }

        .dataTables_info {
            float: left;
            margin-top: 15px;
        }

        .dataTables_paginate {
            float: right;
            margin-top: 15px;
        }

        .text-truncate-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            max-width: 250px;
        }
    </style>
</head>

<body>
    <div class="mx-auto">

        <div class="card">
            <div class="card-header text-white bg-secondary d-flex justify-content-between align-items-center">
                <span>Laporan Kegiatan Desa</span>
                <div>
                    <a href="form_laporan_kegiatan.php" class="btn btn-primary btn-sm">+ Tambah Laporan</a>
                    <a href="index.php" class="btn btn-warning btn-sm">Kembali</a>
                </div>
            </div>
            <div class="card-body">

                <?php if ($error) { ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php echo $error ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php } ?>

                <?php if ($sukses) { ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php echo $sukses ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php } ?>

                <div class="dataTables_wrapper">

                    <!-- Show entries & Search -->
                    <div class="row mb-3">
                        <div class="col-sm-6">
                            <div class="dataTables_length">
                                <label>
                                    Show
                                    <select name="limit" class="form-select form-select-sm d-inline-block w-auto" onchange="changeLimit(this.value)">
                                        <option value="10" <?php if ($limit == 10) echo 'selected' ?>>10</option>
                                        <option value="25" <?php if ($limit == 25) echo 'selected' ?>>25</option>
                                        <option value="50" <?php if ($limit == 50) echo 'selected' ?>>50</option>
                                        <option value="100" <?php if ($limit == 100) echo 'selected' ?>>100</option>
                                    </select>
                                    entries
                                </label>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="dataTables_filter">
                                <label>
                                    Search:
                                    <input type="search" class="form-control form-control-sm d-inline-block w-auto" value="<?php echo $search ?>" onkeyup="searchData(this.value)">
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Table -->
                    <table class="table table-striped table-hover table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Uraian Hasil</th>
                                <th>Kesimpulan</th>
                                <th>Tanggal Laporan</th>
                                <th>ID Kegiatan</th>
                                <th>ID Perangkat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>

                            <?php
                            if (mysqli_num_rows($q) > 0) {
                                $urut = $start + 1;
                                while ($r = mysqli_fetch_array($q)) {
                            ?>
                                    <tr>
                                        <td><?php echo $urut++ ?></td>
                                        <td>
                                            <div class="text-truncate-2" title="<?php echo htmlspecialchars($r['uraian_hasil']) ?>">
                                                <?php echo $r['uraian_hasil'] ?>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="text-truncate-2" title="<?php echo htmlspecialchars($r['kesimpulan']) ?>">
                                                <?php echo $r['kesimpulan'] ?>
                                            </div>
                                        </td>
                                        <td><?php echo $r['tanggal_laporan'] ?></td>
                                        <td><?php echo $r['id_kegiatan'] ?></td>
                                        <td><?php echo $r['id_perangkat'] ?></td>
                                        <td>
                                            <a href="form_laporan_kegiatan.php?id=<?php echo $r['id_laporan'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                            <a href="laporan_kegiatan.php?op=delete&id=<?php echo $r['id_laporan'] ?>&page=<?php echo $page ?>&limit=<?php echo $limit ?>&search=<?php echo $search ?>" onclick="return confirm('Yakin mau hapus data ini?')" class="btn btn-danger btn-sm ms-1">Delete</a>
                                        </td>
                                    </tr>
                                <?php
                                }
                            } else {
                                ?>
                                <tr>
                                    <td colspan="7" class="text-center">
                                        <?php echo $search != '' ? "Tidak ada data yang sesuai dengan pencarian" : "Belum ada data laporan kegiatan" ?>
                                    </td>
                                </tr>
                            <?php } ?>

                        </tbody>
                    </table>

                    <!-- Info & Pagination -->
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="dataTables_info">
                                Showing <?php echo $showing_start ?> to <?php echo $showing_end ?> of <?php echo $total_records ?> entries
                                <?php if ($search != '') echo "(filtered from total records)" ?>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="dataTables_paginate">
                                <ul class="pagination pagination-sm justify-content-end mb-0">

                                    <!-- Previous Button -->
                                    <li class="page-item <?php if ($page <= 1) echo 'disabled' ?>">
                                        <a class="page-link" href="?page=<?php echo $page - 1 ?>&limit=<?php echo $limit ?>&search=<?php echo $search ?>">Previous</a>
                                    </li>

                                    <!-- Page Numbers -->
                                    <?php
                                    $start_page = max(1, $page - 2);
                                    $end_page = min($total_pages, $page + 2);

                                    for ($i = $start_page; $i <= $end_page; $i++) {
                                    ?>
                                        <li class="page-item <?php if ($page == $i) echo 'active' ?>">
                                            <a class="page-link" href="?page=<?php echo $i ?>&limit=<?php echo $limit ?>&search=<?php echo $search ?>"><?php echo $i ?></a>
                                        </li>
                                    <?php } ?>

                                    <!-- Next Button -->
                                    <li class="page-item <?php if ($page >= $total_pages) echo 'disabled' ?>">
                                        <a class="page-link" href="?page=<?php echo $page + 1 ?>&limit=<?php echo $limit ?>&search=<?php echo $search ?>">Next</a>
                                    </li>

                                </ul>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function changeLimit(limit) {
            window.location.href = '?page=1&limit=' + limit + '&search=<?php echo $search ?>';
        }

        function searchData(keyword) {
            clearTimeout(window.searchTimeout);
            window.searchTimeout = setTimeout(function() {
                window.location.href = '?page=1&limit=<?php echo $limit ?>&search=' + keyword;
            }, 500);
        }
    </script>
</body>

</html>