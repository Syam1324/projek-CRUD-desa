<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Desa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <style>
        body {
            background-color: #f8f9fa;

            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container-menu {
            text-align: center;
        }

        .menu-box {
            background-color: #d3d3d3;
            padding: 30px;
            border-radius: 20px;
            width: 400px;
            margin: 0 auto;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .judul {
            font-weight: bold;
            margin-bottom: 20px;
            font-size: 24px;
            text-transform: capitalize;
        }

        .btn-menu {
            background-color: white;
            color: black;
            border: 1px solid #ccc;
            border-radius: 15px;
            margin-bottom: 10px;
            font-weight: 500;
            transition: 0.3s;
        }

        .btn-menu:hover {
            background-color: #e2e6ea;
            transform: scale(1.02);
        }
    </style>
</head>

<body>
    <div class="container-menu">
        <h1 class="judul">sistem manajemen desa</h1>
        <div class="menu-box d-flex flex-column">
            <a href="warga.php" class="btn btn-menu py-2">warga</a>
            <a href="partisipasi.php" class="btn btn-menu py-2">partisipasi</a>
            <a href="kegiatan.php" class="btn btn-menu py-2">kegiatan</a>
            <a href="keuangan.php" class="btn btn-menu py-2">keuangan</a>
            <a href="perangkat_desa.php" class="btn btn-menu py-2">perangkat desa</a>
            <a href="laporan_kegiatan.php" class="btn btn-menu py-2">laporan kegiatan</a>
        </div>
    </div>
</body>

</html>