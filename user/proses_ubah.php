<?php

$id_user = $_POST['id_user'];
$nama_lengkap = $_POST['nama_lengkap'];
$username = $_POST['username'];
$password = $_POST['password'];
$statusenabled = $_POST['statusenabled'];
$id_role = $_POST['id_role'];

if($password <> "") {
	$query = mysqli_query($koneksi, "UPDATE tb_user SET nama_lengkap='$nama_lengkap', username='$username', statusenabled='$statusenabled', id_role='$id_role', password='$password' WHERE id_user='$id_user'");

	$log = "User $_SESSION[nama_lengkap] mengganti password data user $nama_lengkap dengan id $id_user";
	$query = mysqli_query($koneksi, "INSERT INTO tb_logaktivitasuser (id_user, log) VALUES ('$_SESSION[id_user]', '$log')");
}else {
	$query = mysqli_query($koneksi, "UPDATE tb_user SET nama_lengkap='$nama_lengkap', username='$username', statusenabled='$statusenabled', id_role='$id_role' WHERE id_user='$id_user'");

	$log = "User $_SESSION[nama_lengkap] update data user $nama_lengkap dengan id $id_user";
	$query = mysqli_query($koneksi, "INSERT INTO tb_logaktivitasuser (id_user, log) VALUES ('$_SESSION[id_user]', '$log')");
}

if($query) {
	echo "<script>alert('Data Berhasil Diubah');window.location.href='?page=user/index';</script>";
} else {
	echo "<script>alert('Data Gagal Diubah');window.location.href='?page=user/ubah&id_user=$id_user';</script>";
}