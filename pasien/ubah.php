<?php  
      $id_pasien = $_GET['id_pasien'];
      $query = mysqli_query($koneksi, "SELECT * FROM tb_pasien WHERE id_pasien='$id_pasien' AND statusenabled='t'");
      $data = mysqli_fetch_array($query);
?>

<div class="row">
<div class="col-lg-12">
  <!-- Form Basic -->
  <div class="card mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
      <h6 class="m-0 font-weight-bold text-primary">Info Data Pasien</h6>
      <a href="?page=registrasi/proses_tambah&id_pasien=<?= $data['id_pasien'] ?>" class="btn btn-success btn-sm" onclick="return confirm('Anda Yakin Registrasi <?= $data['norm'] ?> - <?= $data['nama_pasien'] ?>')"><i class="fas fa-address-card"></i> Registrasi</a>
    </div>
    <div class="card-body">
      <form onsubmit="enableNormInput()" action="?page=pasien/proses_ubah" method="post" enctype="multipart/form-data">
        <input type="hidden" name="id_pasien" value="<?= $data['id_pasien'] ?>">
        <div class="row">
          <div class="col-lg-4">
            <div class="form-group">
              <div class="custom-control custom-checkbox" style="margin-bottom: 8px;">
                <input type="checkbox" class="custom-control-input" id="autoNorm" onchange="toggleNorm()" checked>
                <label class="custom-control-label" for="autoNorm">Edit No Rekam Medis</label>
              </div>
              <input type="text" class="form-control" placeholder="Masukkan No Rekam Medis" name="norm" id="normInput" required>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="form-group">
              <label>NIK</label>
              <input type="number" class="form-control" placeholder="Massukan NIK" name="nik" value="<?= $data['nik'] ?>" required>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="form-group">
              <label>Nama Pasien</label>
              <input type="text" class="form-control" placeholder="Massukan Nama Pasien" name="nama_pasien" value="<?= $data['nama_pasien'] ?>" required>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="form-group">
              <label>No BPJS</label>
              <input type="number" class="form-control" placeholder="Massukan No BPJS" name="nobpjs" value="<?= $data['nobpjs'] ?>">
            </div>
          </div>
          <div class="col-lg-4">
            <div class="form-group">
              <label>Tempat Lahir</label>
              <input type="text" class="form-control" placeholder="Massukan Tempat Lahir" name="tempat_lahir" value="<?= $data['tempat_lahir'] ?>" required>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="form-group">
              <label>Tanggal Lahir</label>
              <input type="date" class="form-control" name="tgl_lahir" value="<?= $data['tgl_lahir'] ?>" required>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="form-group">
              <label>Jenis Kelamin</label>
              <select name="jenis_kelamin" id="jenis_kelamin" class="form-control" required>
                <option value="<?= $data['jenis_kelamin'] ?>"><?= $data['jenis_kelamin'] ?></option>
                <option value="Laki-Laki">Laki-Laki</option>
                <option value="Perempuan">Perempuan</option>
              </select>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="form-group">
              <label>Agama</label>
              <select name="agama" id="agama" class="form-control" required>
                <option value="<?= $data['agama'] ?>"><?= $data['agama'] ?></option>
                <option value="Islam">Islam</option>
                <option value="Kristen">Kristen</option>
                <option value="Katolik">Katolik</option>
                <option value="Hindu">Hindu</option>
                <option value="Budha">Budha</option>
                <option value="Konghucu">Konghucu</option>
              </select>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="form-group">
              <label>No Telp/Hp</label>
              <input type="number" class="form-control" placeholder="Massukan No Telp/Hp" name="telp" value="<?= $data['telp'] ?>" required>
            </div>
          </div>
          <div class="col-lg-12">
            <div class="form-group">
              <label>Alamat</label>
              <textarea name="alamat" class="form-control" id="" cols="30" rows="3" required><?= $data['alamat'] ?></textarea>
            </div>
          </div>
        </div>
        <div class="d-flex justify-content-star">
          <a href="./" class="btn btn-danger mr-2">Kembali</a>
          <button type="submit" class="btn btn-primary">Edit</button>
        </div>
      </form>
    </div>
  </div>
</div>
</div>

<script>
  const norekammedis = "<?= $data['norm'] ?>";

  function toggleNorm() {
    const checkbox = document.getElementById('autoNorm');
    const input = document.getElementById('normInput');

    if (checkbox.checked) {
      input.value = norekammedis;
      input.disabled = true;
    } else {
      input.value = norekammedis;
      input.disabled = false;
    }
  }

  // Jalankan saat halaman pertama kali load agar input terisi
  window.onload = function () {
    toggleNorm();
  };

  function enableNormInput() {
    document.getElementById('normInput').disabled = false;
  }
</script>