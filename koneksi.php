<?php
$host       = "localhost";
$user       = "root";
$password   = "";
$database   = "projek_desa";

$koneksi    = mysqli_connect($host, $user, $password, $database);

if (!$koneksi) {
  die("tidak bisa terkoneksi ke database");
}
