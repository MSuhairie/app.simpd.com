<?php

$id_pasiendaftar = $_POST['id_pasiendaftar'];
$keluhan = $_POST['keluhan'];
$tindakan = $_POST['tindakan'];
$diagnosa = $_POST['diagnosa'];
$resep_obat = $_POST['resep_obat'];

$query = mysqli_query($koneksi, "INSERT INTO tb_pelayananpasien (id_pasiendaftar, keluhan, tindakan, diagnosa, resep_obat) VALUES ('$id_pasiendaftar', '$keluhan', '$tindakan', '$diagnosa', '$resep_obat')");

$id_pelayananpasien = mysqli_insert_id($koneksi);
$log = "User $_SESSION[nama_lengkap] menyimpan data pelayanan pasien dengan id $id_pelayananpasien";
$query = mysqli_query($koneksi, "INSERT INTO tb_logaktivitasuser (id_user, log) VALUES ('$_SESSION[id_user]', '$log')");

$query = mysqli_query($koneksi, "UPDATE tb_pasiendaftar SET status_diperiksa='t' WHERE id_pasiendaftar='$id_pasiendaftar'");


if($query) {
	echo "<script>alert('Data Berhasil Disimpan');window.location.href='?page=registrasi/index';</script>";
} else {
	echo "<script>alert('Data Gagal Disimpan');window.location.href='?page=registrasi/pelayananpasien';</script>";
}