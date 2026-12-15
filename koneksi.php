<?php
$koneksi = mysqli_connect(
    "127.0.0.1",
    "root",
    "",
    "fakultas",
    3306
);

if (!$koneksi){
    die("koneksi database gagal: ".mysqli_connect_error());
}