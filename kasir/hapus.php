<?php

$id_biayapelayananpasien = $_GET['id_biayapelayananpasien'];
$id_pasiendaftar = $_GET['id_pasiendaftar'];

$query1 = mysqli_query($koneksi, "SELECT * FROM tb_biayapelayananpasien WHERE id_biayapelayananpasien='$id_biayapelayananpasien'");
$data = mysqli_fetch_array($query1);

$query = mysqli_query($koneksi, "DELETE FROM tb_biayapelayananpasien WHERE id_biayapelayananpasien='$id_biayapelayananpasien'");

$query = mysqli_query($koneksi, "UPDATE tb_pasiendaftar SET status_bayar='f' WHERE id_pasiendaftar='$id_pasiendaftar'");

$log = "User $_SESSION[nama_lengkap] menghapus data pembayaran kasir dengan total biaya $data[total_biaya], biaya jasa dokter $data[biaya_jasa_dokter], harga obat $data[harga_obat], biaya tindakan $data[biaya_tindakan], biaya_lain $data[biaya_lain] dengan id $id_biayapelayananpasien";

$query = mysqli_query($koneksi, "INSERT INTO tb_logaktivitasuser (id_user, log) VALUES ('$_SESSION[id_user]', '$log')");

if($query) {
	echo "<script>alert('Data Berhasil Dihapus');window.location.href='?page=kasir/index';</script>";
} else {
	echo "<script>alert('Data Gagal Dihapus');window.location.href='?page=kasir/index';</script>";
}