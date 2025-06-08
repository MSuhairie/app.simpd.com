<?php

$id_pelayananpasien = $_POST['id_pelayananpasien'];
$keluhan = $_POST['keluhan'];
$tindakan = $_POST['tindakan'];
$diagnosa = $_POST['diagnosa'];
$resep_obat = $_POST['resep_obat'];

$query = mysqli_query($koneksi, "UPDATE tb_pelayananpasien SET keluhan='$keluhan', tindakan='$tindakan', diagnosa='$diagnosa', resep_obat='$resep_obat' WHERE id_pelayananpasien='$id_pelayananpasien'");

$log = "User $_SESSION[nama_lengkap] update data pelayanan pasien dengan id $id_pelayananpasien";
$query = mysqli_query($koneksi, "INSERT INTO tb_logaktivitasuser (id_user, log) VALUES ('$_SESSION[id_user]', '$log')");

if($query) {
	echo "<script>alert('Data Berhasil Diedit');window.location.href='?page=registrasi/index';</script>";
} else {
	echo "<script>alert('Data Gagal Diedit');window.location.href='?page=registrasi/ubah&id_pelayananpasien=$id_pelayananpasien';</script>";
}