<div class="row">
<div class="col-lg-12">
  <!-- Form Basic -->
  <div class="card mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
      <h6 class="m-0 font-weight-bold text-primary">Tambah User</h6>
    </div>
    <div class="card-body">
      <form action="?page=user/proses_tambah" method="post" enctype="multipart/form-data">
        <div class="form-group">
          <label>Nama Lengkap</label>
          <input type="text" class="form-control" placeholder="Massukan Nama Lengkap" name="nama_lengkap" required>
        </div>
        <div class="form-group">
          <label>Username</label>
          <input type="text" class="form-control" placeholder="Massukan Username" name="username" required>
        </div>
        <div class="form-group">
          <label>Password</label>
          <input type="text" class="form-control" placeholder="Massukan Password" name="password" required>
        </div>
        <div class="form-group">
          <label>Role</label>
          <select name="id_role" id="id_role" class="form-control" required>
            <option value="">- Pilih Role -</option>
            <?php
              $query = mysqli_query($koneksi, "SELECT * FROM tb_role");
              while ($data = mysqli_fetch_array($query)) {
            ?> 
              <option value="<?= $data['id_role'] ?>"><?= $data['nama_role'] ?></option>
            <?php } ?>
          </select>
        </div>
        <div class="d-flex justify-content-star">
        <a href="?page=user/index" class="btn btn-danger mr-2">Kembali</a>
        <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>
</div>