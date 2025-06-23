<?php 
  $query = mysqli_query($koneksi, "SELECT count(*) as total_pasien from tb_pasien WHERE statusenabled='t'");
  $data = mysqli_fetch_assoc($query); 
  $query1 = mysqli_query($koneksi, "SELECT count(*) as total_user from tb_user WHERE statusenabled='t'");
  $data1 = mysqli_fetch_assoc($query1);
  $query2 = mysqli_query($koneksi, "SELECT count(*) as total_pasiendaftar from tb_pasiendaftar WHERE statusenabled='t' AND DATE(tgl_registrasi) = CURDATE()");
  $data2 = mysqli_fetch_assoc($query2);
  $query3 = mysqli_query($koneksi, "SELECT SUM(total_biaya) as total_bayar_pasien from tb_biayapelayananpasien WHERE statusenabled='t' AND DATE(createdAt) = CURDATE()");
  $data3 = mysqli_fetch_assoc($query3);  
?>

<div class="row mb-3">
  <!-- Data Pasien -->
  <div class="col-xl-3 col-md-6 mb-4">
    <div class="card h-100">
      <div class="card-body">
        <div class="row align-items-center">
          <div class="col mr-2">
            <div class="text-xs font-weight-bold text-uppercase mb-1">Data Pasien</div>
            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $data['total_pasien'] ?></div>
          </div>
          <div class="col-auto mt-3">
            <i class="fas fa-users fa-2x text-primary"></i>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Data Pasien -->
  <div class="col-xl-3 col-md-6 mb-4">
    <div class="card h-100">
      <div class="card-body">
        <div class="row align-items-center">
          <div class="col mr-2">
            <div class="text-xs font-weight-bold text-uppercase mb-1">Data Registrasi Pasien</div>
            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $data2['total_pasiendaftar'] ?></div>
          </div>
          <div class="col-auto mt-3">
            <i class="fab fa-fw fa-wpforms fa-2x text-primary"></i>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Data User -->
  <div class="col-xl-3 col-md-6 mb-4">
    <div class="card h-100">
      <div class="card-body">
        <div class="row no-gutters align-items-center">
          <div class="col mr-2">
            <div class="text-xs font-weight-bold text-uppercase mb-1">Data User</div>
            <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800"><?= $data1['total_user'] ?></div>
          </div>
          <div class="col-auto mt-3">
            <i class="fas fa-user fa-2x text-info"></i>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Data User -->
  <div class="col-xl-3 col-md-6 mb-4">
    <div class="card h-100">
      <div class="card-body">
        <div class="row no-gutters align-items-center">
          <div class="col mr-2">
            <div class="text-xs font-weight-bold text-uppercase mb-1">Pendapatan Hari Ini</div>
            <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">
              Rp <?= number_format($data3['total_bayar_pasien'], 0, ',', '.') ?>
            </div>
          </div>
          <div class="col-auto mt-3">
            <i class="fas fa-money-check fa-2x text-warning"></i>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row" style="margin-top: -30px;">
  <div class="col-lg-12">
    <div class="card mb-4">
      <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between" style="margin: 0px 0px 0px -5px; background-color: transparent;">
        <h6 class="m-0 font-weight-bold text-primary"><i class="fa fa-users"></i>&nbsp;&nbsp;Data Pasien</h6>
      </div>
      <div class="table-responsive p-3">
        <table class="table align-items-center table-flush" id="dataTable">
          <thead class="thead-light">
            <tr>
              <th scope="col" style="text-align: center; font-size: 12px;">No Rekam Medis</th>
              <th scope="col" style="text-align: center; font-size: 12px;">NIK</th>
              <th scope="col" style="text-align: center; font-size: 12px;">No BPJS</th>
              <th scope="col" style="text-align: center; font-size: 12px;">Nama Pasien</th>
              <th scope="col" style="text-align: center; font-size: 12px;">Jenis Kelamin</th>
              <th scope="col" style="text-align: center; font-size: 12px;">Tempat & Tgl Lahir</th>
              <th scope="col" style="text-align: center; font-size: 12px;">Telp/Hp</th>
              <th scope="col" style="text-align: center; font-size: 12px;">Alamat</th>
              <th scope="col" style="text-align: center; font-size: 12px;">Aksi</th>
            </tr>
          </thead>
          <tbody>
          <?php 
            $query = mysqli_query($koneksi, "SELECT * FROM tb_pasien WHERE statusenabled='t'");
            while($data = mysqli_fetch_array($query)) {
          ?>
          <tr>
            <td style="text-align: center;">
              <button type="button" class="btn btn-outline-light btn-sm" style="font-size: 12px;" data-toggle="modal" data-target="#norm" data-id="<?= $data['id_pasien'] ?>"><?= $data['norm'] ?></button>
            </td>
            <td style="text-align: center; font-size: 12px;"><?= $data['nik'] ?></td>
            <td style="text-align: center; font-size: 12px;"><?= $data['nobpjs'] ?></td>
            <td style="text-align: center; font-size: 12px;"><?= $data['nama_pasien'] ?></td>
            <td style="text-align: center; font-size: 12px;"><?= $data['jenis_kelamin'] ?></td>
            <td style="text-align: center; font-size: 12px;"><?= $data['tempat_lahir'] ?>, <?= date('d-m-Y', strtotime($data['tgl_lahir'])) ?></td>
            <td style="text-align: center; font-size: 12px;"><?= $data['telp'] ?></td>
            <td style="text-align: center; font-size: 12px;"><?= $data['alamat'] ?></td>
            <td style="text-align: center;">
              <a href="?page=pasien/ubah&id_pasien=<?= $data['id_pasien'] ?>" class="btn btn-info btn-sm mb-2"><i class="fas fa-info-circle"></i></a>
              <a href="?page=pasien/hapus&id_pasien=<?= $data['id_pasien'] ?>" class="btn btn-danger btn-sm mb-2" onclick="return confirm('Anda Yakin Hapus ?')"><i class="fas fa-trash"></i></a>
            </td>
          </tr>
          <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<!-- Modal Center -->
<div class="modal fade" id="norm" tabindex="-1" role="dialog"
  aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalCenterTitle"><i class="fas fa-book"></i> Riwayat Registrasi Pasien</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-lg-12">
            <div class="card mb-4">
              <div class="table-responsive p-3">
                <table class="table align-items-center table-flush" id="dataTableHover">
                  <thead class="thead-light">
                    <tr>
                      <th scope="col" style="text-align: center; font-size: 12px;">No</th>
                      <th scope="col" style="text-align: center; font-size: 12px;">Tanggal Registrasi</th>
                      <th scope="col" style="text-align: center; font-size: 12px;">No Registrasi</th>
                      <th scope="col" style="text-align: center; font-size: 12px;">No Rekam Medis</th>
                      <th scope="col" style="text-align: center; font-size: 12px;">Nama Pasien</th>
                    </tr>
                  </thead>
                  <tbody>
                    <!-- Content dynamically loaded via AJAX -->
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-primary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<script>
  function formatDateToDMYHMS(dateString) {
    var d = new Date(dateString);
    if (isNaN(d.getTime())) return dateString;
    var day = ('0' + d.getDate()).slice(-2);
    var month = ('0' + (d.getMonth() + 1)).slice(-2);
    var year = d.getFullYear();
    var hours = ('0' + d.getHours()).slice(-2);
    var minutes = ('0' + d.getMinutes()).slice(-2);
    var seconds = ('0' + d.getSeconds()).slice(-2);
    return day + '-' + month + '-' + year + ' ' + hours + ':' + minutes + ':' + seconds;
  }

  // wajib harus ada jquery-3.6.0.min.js di halaman header
  $(document).ready(function() {
    $('#norm').on('show.bs.modal', function (event) {
      var button = $(event.relatedTarget);
      var idPasien = button.data('id');

      // Destroy DataTable lama jika ada, supaya tidak error jika modal dibuka berkali-kali
      if ($.fn.DataTable.isDataTable('#dataTableHover')) {
        $('#dataTableHover').DataTable().clear().destroy();
      }

      $('#dataTableHover tbody').empty();

      $.ajax({
        url: 'pasien/riwayat_registrasi_modal.php',
        type: 'POST',
        data: { id_pasien: idPasien },
        dataType: 'json',
        success: function(response) {
          if (Array.isArray(response) && response.length > 0) {
            response.forEach(function(item, index) {
              var formattedDate = formatDateToDMYHMS(item.tgl_registrasi);
              var row = `
                <tr>
                  <td style="text-align: center; font-size: 12px;">${index + 1}</td>
                  <td style="text-align: center; font-size: 12px;">${formattedDate}</td>
                  <td style="text-align: center; font-size: 12px;">${item.noregistrasi}</td>
                  <td style="text-align: center; font-size: 12px;">${item.norm}</td>
                  <td style="text-align: center; font-size: 12px;">${item.nama_pasien}</td>
                </tr>
              `;
              $('#dataTableHover tbody').append(row);
            });
          } else {
            $('#dataTableHover tbody').html('<tr><td colspan="5" style="text-align:center; font-size: 12px;">No data found</td></tr>');
          }

          // Inisialisasi DataTable setelah data selesai di-load
          $('#dataTableHover').DataTable({
            paging: true,
            searching: true,
            ordering: true,
            lengthChange: true,
            pageLength: 5,
            lengthMenu: [ [5, 10, 25, 50, -1], [5, 10, 25, 50, "All"] ],
            language: {
              search: "Cari:",
              emptyTable: "Tidak ada data tersedia",
              lengthMenu: "Tampilkan _MENU_ entri"
            }
          });
        },
        error: function() {
          $('#dataTableHover tbody').html('<tr><td colspan="5" style="text-align:center; font-size: 12px;">Error loading data</td></tr>');
        }
      });
    });
  });

</script>












            
          