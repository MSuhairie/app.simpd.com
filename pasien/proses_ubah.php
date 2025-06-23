<?php

$id_pasien = $_POST['id_pasien'];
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

$query = mysqli_query($koneksi, "UPDATE tb_pasien SET norm='$norm', nama_pasien='$nama_pasien', nik='$nik', nobpjs='$nobpjs', jenis_kelamin='$jenis_kelamin', agama='$agama', tempat_lahir='$tempat_lahir', tgl_lahir='$tgl_lahir', telp='$telp', alamat='$alamat' WHERE id_pasien='$id_pasien'");

$log = "User $_SESSION[nama_lengkap] update data pasien $norm dengan id $id_pasien";
$query = mysqli_query($koneksi, "INSERT INTO tb_logaktivitasuser (id_user, log) VALUES ('$_SESSION[id_user]', '$log')");

if($query) {
	echo "<script>alert('Data Berhasil Diubah');window.location.href='./';</script>";
} else {
	echo "<script>alert('Data Gagal Diubah');window.location.href='?page=pasien/ubah&id_pasien=$id_pasien';</script>";
}