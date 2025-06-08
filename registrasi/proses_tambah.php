<?php

$id_pasien = $_GET['id_pasien'];
$id_user = $_SESSION['id_user'];
$tgl_registrasi = date('Y-m-d H:i:s');

// Ambil nomor registrasi terakhir
$query1 = mysqli_query($koneksi, "SELECT noregistrasi FROM tb_pasiendaftar ORDER BY noregistrasi DESC LIMIT 1");
$data = mysqli_fetch_array($query1);
if ($data && isset($data['noregistrasi'])) {
    $noregis = $data['noregistrasi'];
} else {
    $noregis = 1000; // default awal jika belum ada data
}
$noregistrasi = $noregis + 1;

$query = mysqli_query($koneksi, "INSERT INTO tb_pasiendaftar (id_pasien, id_user, noregistrasi, tgl_registrasi) 
	VALUES ('$id_pasien', '$id_user', '$noregistrasi', '$tgl_registrasi')");

$id_pasiendaftar = mysqli_insert_id($koneksi);
$log = "User $_SESSION[nama_lengkap] menyimpan data pasien daftar dengan id $id_pasiendaftar";
$query = mysqli_query($koneksi, "INSERT INTO tb_logaktivitasuser (id_user, log) VALUES ('$_SESSION[id_user]', '$log')");

if($query) {
	echo "<script>alert('Data Berhasil Diregistrasi');window.location.href='?page=registrasi/index';</script>";
} else {
	echo "<script>alert('Data Gagal Diregistrasi');window.location.href='?page=pasien/ubah';</script>";
}