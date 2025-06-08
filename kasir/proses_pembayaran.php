<?php

$id_pelayananpasien = $_POST['id_pelayananpasien'];
$id_pasiendaftar = $_POST['id_pasiendaftar'];
$id_user = $_SESSION['id_user'];
$biaya_jasa_dokter = $_POST['biaya_jasa_dokter'];
$harga_obat = $_POST['harga_obat'];
$biaya_tindakan = $_POST['biaya_tindakan'];
$biaya_lain = $_POST['biaya_lain'];
$total_biaya = $_POST['total_biaya'];

$query = mysqli_query($koneksi, "INSERT INTO tb_biayapelayananpasien (id_pelayananpasien, id_user, biaya_jasa_dokter, harga_obat, biaya_tindakan, biaya_lain, total_biaya) VALUES ('$id_pelayananpasien', '$id_user', '$biaya_jasa_dokter', '$harga_obat', '$biaya_tindakan', '$biaya_lain', '$total_biaya')");

$id_biayapelayananpasien = mysqli_insert_id($koneksi);
$log = "User $_SESSION[nama_lengkap] menyimpan data pembayaran kasir dengan id $id_biayapelayananpasien";
$query = mysqli_query($koneksi, "INSERT INTO tb_logaktivitasuser (id_user, log) VALUES ('$_SESSION[id_user]', '$log')");

$query = mysqli_query($koneksi, "UPDATE tb_pasiendaftar SET status_bayar='t' WHERE id_pasiendaftar='$id_pasiendaftar'");


if($query) {
	echo "<script>alert('Data Berhasil Disimpan');window.location.href='?page=kasir/index';</script>";
} else {
	echo "<script>alert('Data Gagal Disimpan');window.location.href='?page=kasir/pembayaran';</script>";
}