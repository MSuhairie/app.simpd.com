<style>
  .tabset > input[type="radio"] {
    position: absolute;
    left: -200vw;
  }

  .tabset .tab-panel {
    display: none;
  }

  #tab1:checked ~ .tab-panels #pemeriksaan,
  #tab2:checked ~ .tab-panels #resep {
    display: block;
  }

  .tabset > label {
    position: relative;
    display: inline-block;
    padding: 15px 15px 25px;
    border: 1px solid transparent;
    border-bottom: 0;
    cursor: pointer;
    font-weight: 600;
  }

  .tabset > label::after {
    content: "";
    position: absolute;
    left: 15px;
    bottom: 10px;
    width: 22px;
    height: 4px;
    background: #8d8d8d;
  }

  input:focus-visible + label {
    outline: 2px solid rgba(0,102,204,1);
    border-radius: 3px;
  }

  .tabset > label:hover,
  .tabset > input:focus + label,
  .tabset > input:checked + label {
    color: #06c;
  }

  .tabset > label:hover::after,
  .tabset > input:focus + label::after,
  .tabset > input:checked + label::after {
    background: #06c;
  }

  .tabset > input:checked + label {
    border-color: #ccc;
    border-bottom: 1px solid #fff;
    margin-bottom: -1px;
  }

  .tab-panel {
    padding: 10px 0;
    border-top: 1px solid #ccc;
  }

  *,
  *:before,
  *:after {
    box-sizing: border-box;
  }

  .tabset {
    max-width: 100%;
  }
</style>
<?php  
    $id_pelayananpasien = $_GET['id_pelayananpasien'];
    $query = mysqli_query($koneksi, "SELECT * FROM tb_pelayananpasien tplp JOIN tb_pasiendaftar tpd ON tplp.id_pasiendaftar= tpd.id_pasiendaftar JOIN tb_pasien tp ON tpd.id_pasien = tp.id_pasien WHERE id_pelayananpasien='$id_pelayananpasien' AND tplp.statusenabled='t'");
    $data = mysqli_fetch_array($query);
?>
<div class="row">
<div class="col-lg-12">
  <div class="card mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
      <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-stethoscope"></i> Pengkajian Medis</h6>
    </div>
    <div class="card-body">
      <div class="row" style="margin: -20px 0px 10px -13px;">
        <div class="col-lg-3">
          <div class="form-group">
            <label>Tgl Registrasi</label>
            <input type="datetime-local" class="form-control" name="tgl_registrasi" value="<?= $data['tgl_registrasi'] ?>" disabled>
          </div>
        </div>
        <div class="col-lg-2">
          <div class="form-group">
            <label>No Registrasi</label>
            <input type="text" class="form-control" name="noregistrasi" value="<?= $data['noregistrasi'] ?>" disabled>
          </div>
        </div>
        <div class="col-lg-2">
          <div class="form-group">
            <label>No Rekam Medis</label>
            <input type="text" class="form-control" name="norm" value="<?= $data['norm'] ?>" disabled>
          </div>
        </div>
        <div class="col-lg-5">
          <div class="form-group">
            <label>Nama Pasien</label>
            <input type="text" class="form-control" name="nama_pasien" value="<?= $data['nama_pasien'] ?>" disabled>
          </div>
        </div>
      </div>
      <div class="tabset">
        <!-- Tab 1 -->
        <input type="radio" name="tabset" id="tab1" aria-controls="pemeriksaan" checked>
        <label for="tab1">Pemeriksaan</label>
        <!-- Tab 2 -->
        <input type="radio" name="tabset" id="tab2" aria-controls="resep">
        <label for="tab2">Resep Obat</label>
        <div class="tab-panels">
          <form action="?page=registrasi/proses_ubah" method="post" enctype="multipart/form-data">
            <input type="hidden" name="id_pelayananpasien" value="<?= $data['id_pelayananpasien'] ?>">
              <section id="pemeriksaan" class="tab-panel">
                <div class="row">
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label style="font-weight: bold;">Keluhan Pasien</label>
                      <textarea name="keluhan" class="form-control" id="" cols="30" rows="3" placeholder="Masukkan Keluhan..."><?= $data['keluhan'] ?></textarea>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label style="font-weight: bold;">Tindakan Pemeriksaan</label>
                      <textarea name="tindakan" class="form-control" id="" cols="30" rows="3" placeholder="Masukkan Tindakan Pemeriksaan..."><?= $data['tindakan'] ?></textarea>
                    </div>
                  </div>
                  <div class="col-lg-12">
                    <div class="form-group">
                      <label style="font-weight: bold;">Anamnesa / Diagnosa</label>
                      <input type="text" class="form-control" placeholder="Massukan Anamnesa / Diagnosa..." name="diagnosa" value="<?= $data['diagnosa'] ?>">
                    </div>
                  </div>
                </div>
              </section>
              <section id="resep" class="tab-panel">
                <div class="row">
                  <div class="col-lg-12">
                    <div class="form-group">
                      <label style="font-weight: bold;">Resep Obat</label>
                      <textarea name="resep_obat" class="form-control" cols="30" rows="5" placeholder="Masukkan resep obat di sini..."><?= $data['resep_obat'] ?></textarea>
                      <small class="form-text text-muted">
                        <i>Contoh:<br>
                        - Amoxilin 250mg 2x3<br>
                        - Pareacetamol 500mg 3x1<br></i>
                      </small>
                    </div>
                  </div>
                </div>
              </section>
              <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary">Edit</button>
              </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
</div>