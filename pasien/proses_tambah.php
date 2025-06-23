<?php

$norm = $_POST['norm'];
$nama_pasien = $_POST['nama_pasien'];
$nik = $_POST['nik'];
$nobpjs = $_POST['nobpjs'];
$jenis_kelamin = $_POST['jenis_kelamin'];
$agama = $_POST['agama'];
$tempat_lahir = $_POST['tempat_lahir'];
$tgl_lahir = $_POST['tgl_lahir'];
$telp = $_POST['telp'];
$alamat = $_POST['alamat'];

// Cek apakah norm sudah ada
$cek = mysqli_query($koneksi, "SELECT * FROM tb_pasien WHERE norm = '$norm'");

if(mysqli_num_rows($cek) > 0) {
    echo "<script>alert('No Rekam Medis Sudah Terdaftar');window.location.href='?page=pasien/tambah';</script>";
} else {
	$query = mysqli_query($koneksi, "INSERT INTO tb_pasien (norm, nama_pasien, nik, nobpjs, jenis_kelamin, agama, tempat_lahir, tgl_lahir, telp, alamat) 
		VALUES ('$norm', '$nama_pasien', '$nik', '$nobpjs', '$jenis_kelamin', '$agama', '$tempat_lahir', '$tgl_lahir', '$telp', '$alamat')");

	$id_pasien = mysqli_insert_id($koneksi);
	$log = "User $_SESSION[nama_lengkap] menyimpan data pasien $norm dengan id $id_pasien";
	$query = mysqli_query($koneksi, "INSERT INTO tb_logaktivitasuser (id_user, log) VALUES ('$_SESSION[id_user]', '$log')");

	if($query) {
		echo "<script>alert('Data Berhasil Ditambahkan');window.location.href='?page=pasien/tambah';</script>";
	} else {
		echo "<script>alert('Data Gagal Ditambahkan');window.location.href='?page=pasien/tambah';</script>";
	}
}