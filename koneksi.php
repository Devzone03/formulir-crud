<?php

$server = "localhost";
$user = "root";
$password = "";
$nama_db = "formulir";  // ✅ Ganti jadi "formulir" dan tambah semicolon

$koneksi = mysqli_connect($server,$user,$password,$nama_db);

if(!$koneksi){
  die("Gagal Terhubung: " . mysqli_connect_error());
}else{
  echo "Berhasil Terhubung ke Database";
}

?>