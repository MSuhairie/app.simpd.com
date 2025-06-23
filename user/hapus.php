<?php

$id_user = $_GET['id_user'];
$query = mysqli_query($koneksi, "UPDATE tb_user SET statusenabled='f' WHERE id_user='$id_user'");

$log = "User $_SESSION[nama_lengkap] menghapus data user dengan id $id_user";
$query = mysqli_query($koneksi, "INSERT INTO tb_logaktivitasuser (id_user, log) VALUES ('$_SESSION[id_user]', '$log')");

if($query) {
	echo "<script>alert('Data Berhasil Dihapus');window.location.href='?page=user/index';</script>";
} else {
	echo "<script>alert('Data Gagal Dihapus');window.location.href='?page=user/index';</script>";
}