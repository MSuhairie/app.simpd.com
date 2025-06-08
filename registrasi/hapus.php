<?php

$id_pasiendaftar = $_GET['id_pasiendaftar'];
$id_pelayananpasien = $_GET['id_pelayananpasien'];

$cek = mysqli_query($koneksi, "SELECT status_bayar FROM tb_pasiendaftar WHERE id_pasiendaftar='$id_pasiendaftar'");
$data = mysqli_fetch_array($cek);
$status_bayar = $data['status_bayar'];

if ($status_bayar == 't') {
	echo "<script>alert('Pasien Ini Telah Membayar Tidak Bisa di Hapus');window.location.href='?page=registrasi/index';</script>";
} else {
	$query = mysqli_query($koneksi, "UPDATE tb_pasiendaftar SET statusenabled='f' WHERE id_pasiendaftar='$id_pasiendaftar'");

	$query = mysqli_query($koneksi, "UPDATE tb_pelayananpasien SET statusenabled='f' WHERE id_pelayananpasien='$id_pelayananpasien'");

	$log = "User $_SESSION[nama_lengkap] menghapus data pasien daftar dengan id $id_pasiendaftar";
	$query = mysqli_query($koneksi, "INSERT INTO tb_logaktivitasuser (id_user, log) VALUES ('$_SESSION[id_user]', '$log')");

	if($query) {
		echo "<script>alert('Data Berhasil Dihapus');window.location.href='?page=registrasi/index';</script>";
	} else {
		echo "<script>alert('Data Gagal Dihapus');window.location.href='?page=registrasi/index';</script>";
	}
}