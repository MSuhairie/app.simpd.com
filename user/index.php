<div class="d-flex justify-content-end">
  <a href="?page=user/tambah" class="btn btn-primary mb-2 btn-sm"><i class="fa fa-plus"></i> Tambah User</a>
</div>
<div class="row">
  <div class="col-lg-12">
    <div class="card mb-4">
      <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between" style="margin: 0px 0px 0px -5px; background-color: transparent;">
        <h6 class="m-0 font-weight-bold text-primary"><i class="fa fa-user"></i>&nbsp;&nbsp;Data User</h6>
      </div>
      <div class="table-responsive p-3">
        <table class="table align-items-center table-flush" id="dataTable">
          <thead class="thead-light">
            <tr>
              <th scope="col" style="text-align: center; font-size: 12px;">No</th>
              <th scope="col" style="text-align: center; font-size: 12px;">Username</th>
              <th scope="col" style="text-align: center; font-size: 12px;">Password</th>
              <th scope="col" style="text-align: center; font-size: 12px;">Nama Lengkap</th>
              <th scope="col" style="text-align: center; font-size: 12px;">Role</th>
              <th scope="col" style="text-align: center; font-size: 12px;">Status</th>
              <th scope="col" style="text-align: center; font-size: 12px;">Aksi</th>
            </tr>
          </thead>
          <tbody>
          <?php 
            $no = 1;
            $query = mysqli_query($koneksi, "SELECT * FROM tb_user tu JOIN tb_role tr ON tu.id_role = tr.id_role");
            while($data = mysqli_fetch_array($query)) {
          ?>
            <tr>
              <td style="text-align: center; font-size: 12px;"><?= $no++ ?></td>
              <td style="text-align: center; font-size: 12px;"><?= $data['username'] ?></td>
              <td style="text-align: center; font-size: 12px;"><?= $data['password'] ?></td>
              <td style="text-align: center; font-size: 12px;"><?= $data['nama_lengkap'] ?></td>
              <td style="text-align: center; font-size: 12px;"><?= $data['nama_role'] ?></td>
              <td style="text-align: center;">
                <?php 
                  if ($data['statusenabled'] == 't') {
                    $statusenabled = '<span class="badge badge-success">Aktif</span>';
                  } else {
                    $statusenabled = '<span class="badge badge-danger">Non Aktif</span>';
                  }
                ?>
                <?= $statusenabled ?>
              </td>
              <td style="text-align: center;">
                <a href="?page=user/ubah&id_user=<?= $data['id_user'] ?>" class="btn btn-warning btn-sm"><i class="fas fa-pen"></i></a>
                <a href="?page=user/hapus&id_user=<?= $data['id_user'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Anda Yakin Hapus ?')"><i class="fas fa-trash"></i></a>
              </td>
            </tr>
          <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

