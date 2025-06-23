<?php
include '../koneksi.php';
if (isset($_POST['id_pasien'])) {
    $id_pasien = $_POST['id_pasien'];

    $query = mysqli_query($koneksi, "
        SELECT * FROM tb_pasiendaftar tpd 
        JOIN tb_pasien tp ON tpd.id_pasien = tp.id_pasien 
        WHERE tpd.statusenabled='t' AND tp.id_pasien = '$id_pasien'
    ");

    $data = [];
    while ($row = mysqli_fetch_assoc($query)) {
        $data[] = $row;
    }

    echo json_encode($data);
}
?>

