<?php  
      $id_user = $_GET['id_user'];
      $query = mysqli_query($koneksi, "SELECT * FROM tb_user tu JOIN tb_role tr ON tu.id_role = tr.id_role WHERE id_user='$id_user' AND tu.statusenabled='t'");
      $data = mysqli_fetch_array($query);
?>

<div class="row">
<div class="col-lg-12">
  <!-- Form Basic -->
  <div class="card mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
      <h6 class="m-0 font-weight-bold text-primary">Edit User</h6>
    </div>
    <div class="card-body">
      <form action="?page=user/proses_ubah" method="post" enctype="multipart/form-data">
        <input type="hidden" name="id_user" value="<?= $data['id_user'] ?>">
        <div class="form-group">
          <label>Nama Lengkap</label>
          <input type="text" class="form-control" placeholder="Massukan Nama Lengkap" name="nama_lengkap" value="<?= $data['nama_lengkap']?>">
        </div>
        <div class="form-group">
          <label>Username</label>
          <input type="text" class="form-control" placeholder="Massukan Username" name="username" value="<?= $data['username']?>">
        </div>
        <div class="form-group">
          <label>Password Lama</label>
          <input type="text" class="form-control" value="<?= $data['password']?>" readonly>
        </div>
        <div class="form-group">
          <label>Password Baru</label>
          <input type="text" class="form-control" placeholder="Massukan Password" name="password">
        </div>
        <div class="form-group">
          <label>Role</label>
          <select name="id_role" id="id_role" class="form-control" required>
            <option value="<?= $data['id_role'] ?>"><?= $data['nama_role'] ?></option>
            <?php
              $query = mysqli_query($koneksi, "SELECT * FROM tb_role WHERE statusenabled='t'");
              while ($datas = mysqli_fetch_array($query)) {
            ?> 
              <option value="<?= $datas['id_role'] ?>"><?= $datas['nama_role'] ?></option>
            <?php } ?>
          </select>
        </div>
        <div class="form-group">
          <label>Status</label>
          <select name="statusenabled" id="statusenabled" class="form-control" required>
            <option value="<?= $data['statusenabled'] ?>">
              <?php 
                if ($data['statusenabled'] == 't') {
                  $statusenabled = 'Aktif';
                } else {
                  $statusenabled = 'Non Aktif';
                }
              ?>
              <?= $statusenabled ?>
            </option>
            <option value="t">Aktif</option>
            <option value="f">Non Aktif</option>
          </select>
        </div>
        <div class="d-flex justify-content-star">
        <a href="?page=user/index" class="btn btn-danger mr-2">Kembali</a>
        <button type="submit" class="btn btn-primary">Edit</button>
        </div>
      </form>
    </div>
  </div>
</div>
</div>
