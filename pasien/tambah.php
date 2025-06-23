<?php  
    $query = mysqli_query($koneksi, "SELECT norm FROM tb_pasien ORDER BY norm DESC LIMIT 1");
    $data = mysqli_fetch_array($query);
    $norekammedis = $data['norm'] + 1;
?>

<div class="row">
<div class="col-lg-12">
  <!-- Form Basic -->
  <div class="card mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
      <h6 class="m-0 font-weight-bold text-primary"><i class="fa fa-plus"></i>&nbsp;&nbsp;Pendaftaran Pasien Baru</h6>
    </div>
    <div class="card-body">
      <form onsubmit="enableNormInput()" action="?page=pasien/proses_tambah" method="post" enctype="multipart/form-data">
        <div class="row">
          <div class="col-lg-4">
            <div class="form-group">
              <div class="custom-control custom-checkbox" style="margin-bottom: 8px;">
                <input type="checkbox" class="custom-control-input" id="autoNorm" onchange="toggleNorm()" checked>
                <label class="custom-control-label" for="autoNorm">No Rekam Medis Otomatis</label>
              </div>
              <input type="text" class="form-control" placeholder="Masukkan No Rekam Medis" name="norm" id="normInput" required>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="form-group">
              <label>NIK</label>
              <input type="number" class="form-control" placeholder="Massukan NIK" name="nik" required>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="form-group">
              <label>Nama Pasien</label>
              <input type="text" class="form-control" placeholder="Massukan Nama Pasien" name="nama_pasien" required>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="form-group">
              <label>No BPJS</label>
              <input type="number" class="form-control" placeholder="Massukan No BPJS" name="nobpjs">
            </div>
          </div>
          <div class="col-lg-4">
            <div class="form-group">
              <label>Tempat Lahir</label>
              <input type="text" class="form-control" placeholder="Massukan Tempat Lahir" name="tempat_lahir" required>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="form-group">
              <label>Tanggal Lahir</label>
              <input type="date" class="form-control" placeholder="Massukan Tanggal Lahir" name="tgl_lahir" required>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="form-group">
              <label>Jenis Kelamin</label>
              <select name="jenis_kelamin" id="jenis_kelamin" class="form-control" required>
                <option value="">- Pilih Jenis Kelamin -</option>
                <option value="Laki-Laki">Laki-Laki</option>
                <option value="Perempuan">Perempuan</option>
              </select>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="form-group">
              <label>Agama</label>
              <select name="agama" id="agama" class="form-control" required>
                <option value="">- Pilih Agama -</option>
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
              <input type="number" class="form-control" placeholder="Massukan No Telp/Hp" name="telp" required>
            </div>
          </div>
          <div class="col-lg-12">
            <div class="form-group">
              <label>Alamat</label>
              <textarea name="alamat" class="form-control" id="" cols="30" rows="3" placeholder="Massukan Alamat" required></textarea>
            </div>
          </div>
        </div>
        <div class="d-flex justify-content-star">
          <button type="submit" class="btn btn-primary mr-2">Simpan</button>
          <a href="./" class="btn btn-info"><i class="fa fa-eye"></i> Lihat Data</a>
        </div>
      </form>
    </div>
  </div>
</div>
</div>

<script>
  const norekammedis = "<?= $norekammedis ?>";

  function toggleNorm() {
    const checkbox = document.getElementById('autoNorm');
    const input = document.getElementById('normInput');

    if (checkbox.checked) {
      input.value = norekammedis;
      input.disabled = true;
    } else {
      input.value = '';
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