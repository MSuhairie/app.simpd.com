<?php

$nama_lengkap = $_POST['nama_lengkap'];
$username = $_POST['username'];
$password = $_POST['password'];
$id_role = $_POST['id_role'];

$query = mysqli_query($koneksi, "INSERT INTO tb_user (nama_lengkap, username, password, id_role) 
	VALUES ('$nama_lengkap', '$username', '$password', '$id_role')");

$id_user = mysqli_insert_id($koneksi);
$log = "User $_SESSION[nama_lengkap] menyimpan data user dengan id $id_user";
$query = mysqli_query($koneksi, "INSERT INTO tb_logaktivitasuser (id_user, log) VALUES ('$_SESSION[id_user]', '$log')");

if($query) {
	echo "<script>alert('Data Berhasil Ditambahkan');window.location.href='?page=user/index';</script>";
} else {
	echo "<script>alert('Data Gagal Ditambahkan');window.location.href='?page=user/tambah';</script>";
}