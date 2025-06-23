<?php

$id_pasien = $_GET['id_pasien'];

$query = mysqli_query($koneksi, "UPDATE tb_pasien SET statusenabled='f' WHERE id_pasien='$id_pasien'");

$log = "User $_SESSION[nama_lengkap] menghapus data pasien $norm dengan id $id_pasien";
$query = mysqli_query($koneksi, "INSERT INTO tb_logaktivitasuser (id_user, log) VALUES ('$_SESSION[id_user]', '$log')");

if($query) {
	echo "<script>alert('Data Berhasil Dihapus');window.location.href='./';</script>";
} else {
	echo "<script>alert('Data Gagal Dihapus');window.location.href='./';</script>";
}