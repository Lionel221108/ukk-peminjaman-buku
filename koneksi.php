<?php
$server = "localhost";
$pengguna = "root";
$pass = "";
$database = "db_ukk";

$koneksi = mysqli_connect($server,$pengguna,$pass,$database);
if(!$koneksi){
    echo "Koneksi Error : ".mysqli_error($koneksi);
}