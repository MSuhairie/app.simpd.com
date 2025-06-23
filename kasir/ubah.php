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
    $id_biayapelayananpasien = $_GET['id_biayapelayananpasien'];
    $query = mysqli_query($koneksi, "SELECT * FROM tb_biayapelayananpasien tbipp JOIN tb_pelayananpasien tplp ON tbipp.id_pelayananpasien = tplp.id_pelayananpasien JOIN tb_pasiendaftar tpd ON tplp.id_pasiendaftar = tpd.id_pasiendaftar JOIN tb_pasien tp ON tpd.id_pasien = tp.id_pasien WHERE tbipp.id_biayapelayananpasien='$id_biayapelayananpasien'");
    $data = mysqli_fetch_array($query);
?>
<div class="row">
<div class="col-lg-12">
  <div class="card mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
      <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-users"></i> Data Pasien</h6>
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
      <form action="?page=kasir/proses_ubah" method="post" enctype="multipart/form-data">
        <input type="hidden" name="id_biayapelayananpasien" value="<?= $data['id_biayapelayananpasien'] ?>">
        <div class="row">
          <div class="col-lg-6">
            <div class="row">
              <div class="col-lg-12 mb-3">
                <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-stethoscope"></i> Pengkajian Medis</h6>
              </div>
              <div class="col-lg-12">
                <div class="form-group">
                  <label>Keluhan Pasien</label>
                  <textarea name="keluhan" class="form-control" id="" cols="30" rows="2" disabled><?= $data['keluhan'] ?></textarea>
                </div>
              </div>
              <div class="col-lg-12">
                <div class="form-group">
                  <label>Tindakan Pemeriksaan</label>
                  <textarea name="tindakan" class="form-control" id="" cols="30" rows="2" disabled><?= $data['tindakan'] ?></textarea>
                </div>
              </div>
              <div class="col-lg-12">
                <div class="form-group">
                  <label>Anamnesa / Diagnosa</label>
                  <input type="text" class="form-control" value="<?= $data['diagnosa'] ?>" name="diagnosa" disabled>
                </div>
              </div>
              <div class="col-lg-12">
                <div class="form-group">
                  <label>Resep Obat</label>
                  <textarea name="resep_obat" class="form-control" id="" cols="30" rows="4" disabled><?= $data['resep_obat'] ?></textarea>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="row">
              <div class="col-lg-12 mb-3">
                <h6 class="m-0 font-weight-bold text-warning"><i class="fas fa-money-check"></i> Pembayaran</h6>
              </div>
              <div class="col-lg-12">
                <div class="form-group">
                  <label>Total Biaya</label>
                  <h1 id="total_biaya_view" style="color: red; font-weight: bold;">Rp 0</h1>
                  <input type="hidden" name="total_biaya" id="total_biaya" value="0">
                </div>
              </div>
              <div class="col-lg-12">
                <div class="form-group">
                  <label>Biaya Jasa Dokter</label>
                  <input type="text" class="form-control" id="biaya_jasa_dokter_view" oninput="formatAndCalculate()" value="<?= number_format($data['biaya_jasa_dokter'], 0, ',', '.') ? 'Rp ' . number_format($data['biaya_jasa_dokter'], 0, ',', '.') : 'Rp 0' ?>">
                  <input type="hidden" name="biaya_jasa_dokter" id="biaya_jasa_dokter" value="<?= $data['biaya_jasa_dokter'] ?? 0 ?>">
                </div>
              </div>
              <div class="col-lg-12">
                <div class="form-group">
                  <label>Harga Obat</label>
                  <input type="text" class="form-control" id="harga_obat_view" oninput="formatAndCalculate()" value="<?= number_format($data['harga_obat'], 0, ',', '.') ? 'Rp ' . number_format($data['harga_obat'], 0, ',', '.') : 'Rp 0' ?>">
                  <input type="hidden" name="harga_obat" id="harga_obat" value="<?= $data['harga_obat'] ?? 0 ?>">
                </div>
              </div>
              <div class="col-lg-12">
                <div class="form-group">
                  <label>Biaya Tindakan</label>
                  <input type="text" class="form-control" id="biaya_tindakan_view" oninput="formatAndCalculate()" value="<?= number_format($data['biaya_tindakan'], 0, ',', '.') ? 'Rp ' . number_format($data['biaya_tindakan'], 0, ',', '.') : 'Rp 0' ?>">
                  <input type="hidden" name="biaya_tindakan" id="biaya_tindakan" value="<?= $data['biaya_tindakan'] ?? 0 ?>">
                </div>
              </div>
              <div class="col-lg-12">
                <div class="form-group">
                  <label>Biaya Lain</label>
                  <input type="text" class="form-control" id="biaya_lain_view" oninput="formatAndCalculate()" value="<?= number_format($data['biaya_lain'], 0, ',', '.') ? 'Rp ' . number_format($data['biaya_lain'], 0, ',', '.') : 'Rp 0' ?>">
                  <input type="hidden" name="biaya_lain" id="biaya_lain" value="<?= $data['biaya_lain'] ?? 0 ?>">
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="d-flex justify-content-end">
          <button type="submit" class="btn btn-primary">Edit</button>
        </div>
      </form> 
    </div>
  </div>
</div>
</div>

<script>
  function formatRupiah(angka) {
    const number_string = angka.replace(/[^,\d]/g, '') || '0';
    const split = number_string.split(',');
    const sisa = split[0].length % 3;
    let rupiah = split[0].substr(0, sisa);
    const ribuan = split[0].substr(sisa).match(/\d{3}/gi);

    if (ribuan) {
      const separator = sisa ? '.' : '';
      rupiah += separator + ribuan.join('.');
    }

    rupiah = split[1] !== undefined ? rupiah + ',' + split[1] : rupiah;
    return 'Rp ' + rupiah;
  }

  function unformatRupiah(rupiah) {
    if (!rupiah || rupiah.trim() === '') return 0;
    return parseInt(rupiah.replace(/[^0-9]/g, '')) || 0;
  }

  function formatAndCalculate() {
    const dokterView = document.getElementById('biaya_jasa_dokter_view');
    const dokterHidden = document.getElementById('biaya_jasa_dokter');

    const obatView = document.getElementById('harga_obat_view');
    const obatHidden = document.getElementById('harga_obat');

    const tindakanView = document.getElementById('biaya_tindakan_view');
    const tindakanHidden = document.getElementById('biaya_tindakan');

    const lainView = document.getElementById('biaya_lain_view');
    const lainHidden = document.getElementById('biaya_lain');

    const totalView = document.getElementById('total_biaya_view');
    const totalHidden = document.getElementById('total_biaya');

    const rawDokter = unformatRupiah(dokterView.value);
    const rawObat = unformatRupiah(obatView.value);
    const rawTindakan = unformatRupiah(tindakanView.value);
    const rawLain = unformatRupiah(lainView.value);
    const total = rawDokter + rawObat + rawTindakan + rawLain;

    dokterView.value = formatRupiah(rawDokter.toString());
    dokterHidden.value = rawDokter;

    obatView.value = formatRupiah(rawObat.toString());
    obatHidden.value = rawObat;

    tindakanView.value = formatRupiah(rawTindakan.toString());
    tindakanHidden.value = rawTindakan;

    lainView.value = formatRupiah(rawLain.toString());
    lainHidden.value = rawLain;

    totalView.innerText = formatRupiah(total.toString()); 
    totalHidden.value = total;
  }

  // Jalankan saat halaman pertama kali dibuka
  window.addEventListener('DOMContentLoaded', formatAndCalculate);
</script>


