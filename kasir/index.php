<div class="row mb-3">
  <div class="col-sm-12">
    <div class="card">
      <div class="card-body">
      <form action="?page=kasir/index" method="post" name="postform">
        <div class="row">
          <div class="col-6">
            <label for="simpleDataInput" style="font-weight: bold;">Dari Tanggal</label>
            <div class="input-group date">
              <div class="input-group-prepend">
                <span class="input-group-text"><i class="fas fa-calendar"></i></span>
              </div>
              <input type="date" class="form-control" name="tanggal_awal" id="tanggal_awal">
            </div>
          </div>
          <div class="col-6">
            <label for="simpleDataInput" style="font-weight: bold;">Sampai Tanggal</label>
            <div class="input-group date">
              <div class="input-group-prepend">
                <span class="input-group-text"><i class="fas fa-calendar"></i></span>
              </div>
              <input type="date" class="form-control" name="tanggal_akhir" id="tanggal_akhir">
            </div>
          </div>
          
        </div>
        <div class="d-flex justify-content-start mt-2">
          <button type="submit" class="btn btn-primary btn-sm mr-1" name="pencarian"><i class="fas fa-search"></i> Cari</button>
          <button type="reset" class="btn btn-secondary btn-sm"><i class="fa fa-retweet"></i> Reset</button>
        </div>
      </form>
      </div>
    </div>
  </div>
</div>

<?php
    //proses jika sudah klik tombol pencarian data
    if(isset($_POST['pencarian'])) {
    //menangkap nilai form
    $tanggal_awal=$_POST['tanggal_awal'];
    $tanggal_akhir=$_POST['tanggal_akhir'];
    if(empty($tanggal_awal) || empty($tanggal_akhir)){
    //jika data tanggal kosong
?>
  <script language="JavaScript">
    alert('Tanggal Awal dan Tanggal Akhir Harap di Isi!');
    document.location='?page=kasir/index';
  </script>
<?php
  } else {
    $query = mysqli_query($koneksi, "SELECT *, tplp.id_pasiendaftar as id_pasiendaftartplp, tpd.id_pasiendaftar as id_pasiendaftartpd, tplp.id_pelayananpasien as id_pelayananpasien FROM tb_pasiendaftar tpd JOIN tb_pasien tp ON tpd.id_pasien = tp.id_pasien LEFT JOIN tb_pelayananpasien tplp ON tpd.id_pasiendaftar = tplp.id_pasiendaftar LEFT JOIN tb_biayapelayananpasien tbipp ON tplp.id_pelayananpasien = tbipp.id_pelayananpasien WHERE tpd.statusenabled='t' AND tpd.status_diperiksa='t' AND DATE(tpd.tgl_registrasi) BETWEEN '$tanggal_awal' AND '$tanggal_akhir' ORDER BY tpd.tgl_registrasi ASC");
  }
?>

<div class="row">
  <div class="col-lg-12">
    <div class="card mb-4">
      <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between" style="margin: 0px 0px 0px -5px; background-color: transparent;">
        <h6 class="m-0 font-weight-bold text-primary"><i class="fa fa-money-check"></i>&nbsp;&nbsp;Kasir</h6>
      </div>
      <div class="table-responsive p-3">
        <table class="table align-items-center table-flush" id="dataTable">
          <thead class="thead-light">
            <tr>
              <th scope="col" style="text-align: center; font-size: 12px;">No</th>
              <th scope="col" style="text-align: center; font-size: 12px;">Tanggal Registrasi</th>
              <th scope="col" style="text-align: center; font-size: 12px;">No Registrasi</th>
              <th scope="col" style="text-align: center; font-size: 12px;">No Rekam Medis</th>
              <th scope="col" style="text-align: center; font-size: 12px;">Nama Pasien</th>
              <th scope="col" style="text-align: center; font-size: 12px;">Total Bayar</th>
              <th scope="col" style="text-align: center; font-size: 12px;">Status Bayar</th>
              <th scope="col" style="text-align: center; font-size: 12px;">Aksi</th>
            </tr>
          </thead>
          <tbody>
          <?php 
            $no = 1;
            while($data = mysqli_fetch_array($query)) {
          ?>
            <tr>
              <td style="text-align: center; font-size: 12px;"><?= $no++ ?></td>
              <td style="text-align: center; font-size: 12px;"><?= date('d-m-Y H:i:s', strtotime($data['tgl_registrasi'])) ?></td>
              <td style="text-align: center; font-size: 12px;"><?= $data['noregistrasi'] ?></td>
              <td style="text-align: center; font-size: 12px;"><?= $data['norm'] ?></td>
              <td style="text-align: center; font-size: 12px;"><?= $data['nama_pasien'] ?></td>
              <td style="text-align: center; font-size: 12px;"><?= number_format($data['total_biaya'], 0, ',', '.') ? 'Rp ' . number_format($data['total_biaya'], 0, ',', '.') : '-' ?></td>
              <td style="text-align: center;">
                <?php 
                  if ($data['status_bayar'] == 't') {
                    $status_bayar = '<span class="badge badge-success">Sudah Bayar</span>';
                  } else {
                    $status_bayar = '<span class="badge badge-danger">Belum Bayar</span>';
                  }
                ?>
                <?= $status_bayar ?>
              </td>
              <td style="text-align: center;">
                <?php
                   if ($data['status_bayar'] == 't') {
                ?>
                  <a href="?page=kasir/ubah&id_biayapelayananpasien=<?= $data['id_biayapelayananpasien'] ?>" class="btn btn-info btn-sm mb-2"><i class="fa fa-info-circle"></i></a>
                  <a href="?page=kasir/hapus&id_biayapelayananpasien=<?= $data['id_biayapelayananpasien'] ?>&id_pasiendaftar=<?= $data['id_pasiendaftartpd'] ?>" class="btn btn-danger btn-sm mb-2" onclick="return confirm('Anda Yakin Hapus ?')"><i class="fa fa-trash"></i></a>
                <?php } else { ?>
                  <a href="?page=kasir/pembayaran&id_pelayananpasien=<?= $data['id_pelayananpasien'] ?>" class="btn btn-warning btn-sm mb-2"><i class="fas fa-money-check"></i></a>
                <?php } ?>
              </td>
            </tr>
          <?php } ?>
          <?php
            //jika pencarian data tidak ditemukan
            if(mysqli_num_rows($query) == 0){
          ?>
          <td colspan="7" align="center" style="font-size: 12px;">
            <font color=red><blink>Pencarian data tidak ditemukan!</blink></font>
          </td>
          <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?php
  } else {
?>
<div class="row">
  <div class="col-lg-12">
    <div class="card mb-4">
      <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between" style="margin: 0px 0px 0px -5px; background-color: transparent;">
        <h6 class="m-0 font-weight-bold text-primary"><i class="fa fa-money-check"></i>&nbsp;&nbsp;Kasir</h6>
      </div>
      <div class="table-responsive p-3">
        <table class="table align-items-center table-flush" id="dataTable">
          <thead class="thead-light">
            <tr>
              <th scope="col" style="text-align: center; font-size: 12px;">No</th>
              <th scope="col" style="text-align: center; font-size: 12px;">Tanggal Registrasi</th>
              <th scope="col" style="text-align: center; font-size: 12px;">No Registrasi</th>
              <th scope="col" style="text-align: center; font-size: 12px;">No Rekam Medis</th>
              <th scope="col" style="text-align: center; font-size: 12px;">Nama Pasien</th>
              <th scope="col" style="text-align: center; font-size: 12px;">Total Bayar</th>
              <th scope="col" style="text-align: center; font-size: 12px;">Status Bayar</th>
              <th scope="col" style="text-align: center; font-size: 12px;">Aksi</th>
            </tr>
          </thead>
          <tbody>
          <?php 
            $no = 1;
            $query = mysqli_query($koneksi, "SELECT *, tplp.id_pasiendaftar as id_pasiendaftartplp, tpd.id_pasiendaftar as id_pasiendaftartpd, tplp.id_pelayananpasien as id_pelayananpasien FROM tb_pasiendaftar tpd JOIN tb_pasien tp ON tpd.id_pasien = tp.id_pasien LEFT JOIN tb_pelayananpasien tplp ON tpd.id_pasiendaftar = tplp.id_pasiendaftar LEFT JOIN tb_biayapelayananpasien tbipp ON tplp.id_pelayananpasien = tbipp.id_pelayananpasien WHERE tpd.statusenabled='t' AND tpd.status_diperiksa='t' AND DATE(tpd.tgl_registrasi) = CURDATE()");
            while($data = mysqli_fetch_array($query)) {
          ?>
            <tr>
              <td style="text-align: center; font-size: 12px;"><?= $no++ ?></td>
              <td style="text-align: center; font-size: 12px;"><?= date('d-m-Y H:i:s', strtotime($data['tgl_registrasi'])) ?></td>
              <td style="text-align: center; font-size: 12px;"><?= $data['noregistrasi'] ?></td>
              <td style="text-align: center; font-size: 12px;"><?= $data['norm'] ?></td>
              <td style="text-align: center; font-size: 12px;"><?= $data['nama_pasien'] ?></td>
              <td style="text-align: center; font-size: 12px;"><?= number_format($data['total_biaya'], 0, ',', '.') ? 'Rp ' . number_format($data['total_biaya'], 0, ',', '.') : '-' ?></td>
              <td style="text-align: center;">
                <?php 
                  if ($data['status_bayar'] == 't') {
                    $status_bayar = '<span class="badge badge-success">Sudah Bayar</span>';
                  } else {
                    $status_bayar = '<span class="badge badge-danger">Belum Bayar</span>';
                  }
                ?>
                <?= $status_bayar ?>
              </td>
              <td style="text-align: center;">
                <?php
                   if ($data['status_bayar'] == 't') {
                ?>
                  <a href="?page=kasir/ubah&id_biayapelayananpasien=<?= $data['id_biayapelayananpasien'] ?>" class="btn btn-info btn-sm mb-2"><i class="fa fa-info-circle"></i></a>
                  <a href="?page=kasir/hapus&id_biayapelayananpasien=<?= $data['id_biayapelayananpasien'] ?>&id_pasiendaftar=<?= $data['id_pasiendaftartpd'] ?>" class="btn btn-danger btn-sm mb-2" onclick="return confirm('Anda Yakin Hapus ?')"><i class="fa fa-trash"></i></a>
                <?php } else { ?>
                  <a href="?page=kasir/pembayaran&id_pelayananpasien=<?= $data['id_pelayananpasien'] ?>" class="btn btn-warning btn-sm mb-2"><i class="fas fa-money-check"></i></a>
                <?php } ?>
              </td>
            </tr>
          <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?php } ?>

<script>
  document.addEventListener("DOMContentLoaded", function() {
    // Inisialisasi tanggal awal dan tanggal akhir dengan bulan ini
    var today = new Date();
    var firstDay = today;
    var lastDay = today;

    var dd = String(firstDay.getDate()).padStart(2, '0');
    var mm = String(firstDay.getMonth() + 1).padStart(2, '0'); // January is 0!
    var yyyy = firstDay.getFullYear();

    var ddLast = String(lastDay.getDate()).padStart(2, '0');
    var mmLast = String(lastDay.getMonth() + 1).padStart(2, '0');
    var yyyyLast = lastDay.getFullYear();

    var firstDayFormatted = yyyy + '-' + mm + '-' + dd;
    var lastDayFormatted = yyyyLast + '-' + mmLast + '-' + ddLast;

    document.getElementById("tanggal_awal").value = firstDayFormatted;
    document.getElementById("tanggal_akhir").value = lastDayFormatted;

    // Tangkap elemen tombol cari
    var cariButton = document.querySelector("button[name=pencarian]");

    // Tambahkan event listener untuk saat tombol cari ditekan
    cariButton.addEventListener("click", function() {
      // Simpan nilai tanggal awal dan tanggal akhir ke dalam local storage
      localStorage.setItem("tanggalAwal", document.getElementById("tanggal_awal").value);
      localStorage.setItem("tanggalAkhir", document.getElementById("tanggal_akhir").value);
    });

    // Cek apakah ada nilai tanggal awal dan tanggal akhir di local storage
    var tanggalAwalValue = localStorage.getItem("tanggalAwal");
    var tanggalAkhirValue = localStorage.getItem("tanggalAkhir");

    // Jika ada nilai di local storage, atur nilai input tanggal sesuai dengan nilai yang disimpan
    if (tanggalAwalValue && tanggalAkhirValue) {
      document.getElementById("tanggal_awal").value = tanggalAwalValue;
      document.getElementById("tanggal_akhir").value = tanggalAkhirValue;
    }
    
    var resetButton = document.querySelector("button[type=reset]");

    // Tambahkan event listener untuk saat tombol reset ditekan
    resetButton.addEventListener("click", function() {
      // Hapus nilai tanggal awal dan tanggal akhir dari local storage
      localStorage.removeItem("tanggalAwal");
      localStorage.removeItem("tanggalAkhir");
    });
    
  });
</script>

