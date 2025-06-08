<?php

$id_biayapelayananpasien = $_POST['id_biayapelayananpasien'];
$id_user = $_SESSION['id_user'];
$biaya_jasa_dokter = $_POST['biaya_jasa_dokter'];
$harga_obat = $_POST['harga_obat'];
$biaya_tindakan = $_POST['biaya_tindakan'];
$biaya_lain = $_POST['biaya_lain'];
$total_biaya = $_POST['total_biaya'];

$query = mysqli_query($koneksi, "UPDATE tb_biayapelayananpasien SET id_user='$id_user', biaya_jasa_dokter='$biaya_jasa_dokter', harga_obat='$harga_obat', biaya_tindakan='$biaya_tindakan', biaya_lain='$biaya_lain', total_biaya='$total_biaya' WHERE id_biayapelayananpasien='$id_biayapelayananpasien'");

$log = "User $_SESSION[nama_lengkap] update data pembayaran kasir dengan id $id_biayapelayananpasien";
$query = mysqli_query($koneksi, "INSERT INTO tb_logaktivitasuser (id_user, log) VALUES ('$_SESSION[id_user]', '$log')");

if($query) {
	echo "<script>alert('Data Berhasil Diedit');window.location.href='?page=kasir/index';</script>";
} else {
	echo "<script>alert('Data Gagal Diedit');window.location.href='?page=kasir/ubah&id_biayapelayananpasien=$id_biayapelayananpasien';</script>";
}