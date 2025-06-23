</div>
<!-- Modal Logout -->
<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabelLogout" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabelLogout">Logout !</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <p>Anda Yakin ingin logout <b><?= $_SESSION['nama_lengkap'] ?></b> ?</p>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline-primary" data-dismiss="modal">Cancel</button>
            <a href="auth/logout.php" class="btn btn-primary">Logout</a>
        </div>
        </div>
    </div>
</div>
<!-- Modal Center -->
<div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog"
  aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalCenterTitle"><i class="fas fa-book"></i> Log Aktivitas User</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-lg-12">
            <div class="card mb-4">
              <div class="table-responsive p-3">
                <table class="table align-items-center table-flush" id="dataTable1">
                  <thead class="thead-light">
                    <tr>
                      <th scope="col" style="text-align: center; font-size: 12px;">No</th>
                      <th scope="col" style="text-align: center; font-size: 12px;">User</th>
                      <th scope="col" style="text-align: center; font-size: 12px;">Log Aktivitas</th>
                      <th scope="col" style="text-align: center; font-size: 12px;">Tanggal created</th>
                    </tr>
                  </thead>
                  <tbody>
                  <?php 
                    $no = 1;
                    $query = mysqli_query($koneksi, "SELECT * FROM tb_logaktivitasuser tlau JOIN tb_user tu ON tlau.id_user = tu.id_user WHERE tlau.statusenabled='t'");
                    while($data = mysqli_fetch_array($query)) {
                  ?>
                    <tr>
                      <td style="text-align: center; font-size: 12px;"><?= $no++ ?></td>
                      <td style="text-align: center; font-size: 12px;"><?= $data['nama_lengkap'] ?></td>
                      <td style="text-align: center; font-size: 12px;"><?= $data['log'] ?></td>
                      <td style="text-align: center; font-size: 12px;"><?= date('d-m-Y', strtotime($data['createdAt'])) ?></td>
                    </tr>
                  <?php } ?>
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
</div>
<!-- Footer -->
<footer class="sticky-footer bg-white" style="padding: 1rem 0;">
<div class="container my-auto">
    <div class="copyright text-center my-auto">
        <marquee behavior="alternate" direction="right" scrollamount="5" style="font-size: 13px; margin: 5px 0px 0px 0px;">Copyright &copy; <script> document.write(new Date().getFullYear()); </script> - Developed by <b>M.'s</b></marquee>
    </div>
</div>
</footer>
</div>
</div>
</div>

<!-- Scroll to top -->
<a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
</a>

<script src="assets/template-admin/vendor/jquery/jquery.min.js"></script>
<script src="assets/template-admin/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/template-admin/vendor/jquery-easing/jquery.easing.min.js"></script>
<script src="assets/template-admin/js/ruang-admin.min.js"></script>
<script src="assets/template-admin/vendor/chart.js/Chart.min.js"></script>
<script src="assets/template-admin/js/demo/chart-area-demo.js"></script>
<!-- Page level plugins -->
<script src="assets/template-admin/vendor/datatables/jquery.dataTables.min.js"></script>
<script src="assets/template-admin/vendor/datatables/dataTables.bootstrap4.min.js"></script>
<!-- ckeditor -->
<script src="assets/ckeditor/ckeditor.js"></script>
<!-- Select2 -->
<script src="assets/template-admin/vendor/select2/dist/js/select2.min.js"></script>
<!-- Bootstrap Datepicker -->
<script src="assets/template-admin/vendor/bootstrap-datepicker/js/bootstrap-datepicker.min.js"></script>
<!-- Bootstrap Touchspin -->
<script src="assets/template-admin/vendor/bootstrap-touchspin/js/jquery.bootstrap-touchspin.js"></script>
<!-- ClockPicker -->
<script src="assets/template-admin/vendor/clock-picker/clockpicker.js"></script>
<script>
    CKEDITOR.replace('ckeditor');
</script>

<!-- Page level custom scripts -->
<script>
    $(document).ready(function () {
        $('#dataTable').DataTable(); // ID From dataTable 
        $('#dataTable1').DataTable(); // ID From dataTable 
        $('#dataTableHover').DataTable(); // ID From dataTable with Hover
    });
</script>

<script>
    $(document).ready(function () {
      $('.select2-single').select2();

      // Select2 Single  with Placeholder
      $('.select2-single-placeholder').select2({
        placeholder: "Select a Province",
        allowClear: true
      });      

      // Select2 Multiple
      $('.select2-multiple').select2();

      // Bootstrap Date Picker
      $('#simple-date1 .input-group.date').datepicker({
        format: 'dd/mm/yyyy',
        todayBtn: 'linked',
        todayHighlight: true,
        autoclose: true,        
      });

      $('#simple-date2 .input-group.date').datepicker({
        startView: 1,
        format: 'dd/mm/yyyy',        
        autoclose: true,     
        todayHighlight: true,   
        todayBtn: 'linked',
      });

      $('#simple-date3 .input-group.date').datepicker({
        startView: 2,
        format: 'dd/mm/yyyy',        
        autoclose: true,     
        todayHighlight: true,   
        todayBtn: 'linked',
      });

      $('#simple-date4 .input-daterange').datepicker({        
        format: 'dd/mm/yyyy',        
        autoclose: true,     
        todayHighlight: true,   
        todayBtn: 'linked',
      });    

      // TouchSpin

      $('#touchSpin1').TouchSpin({
        min: 0,
        max: 100,                
        boostat: 5,
        maxboostedstep: 10,        
        initval: 0
      });

      $('#touchSpin2').TouchSpin({
        min:0,
        max: 100,
        decimals: 2,
        step: 0.1,
        postfix: '%',
        initval: 0,
        boostat: 5,
        maxboostedstep: 10
      });

      $('#touchSpin3').TouchSpin({
        min: 0,
        max: 100,
        initval: 0,
        boostat: 5,
        maxboostedstep: 10,
        verticalbuttons: true,
      });

      $('#clockPicker1').clockpicker({
        donetext: 'Done'
      });

      $('#clockPicker2').clockpicker({
        autoclose: true
      });

      let input = $('#clockPicker3').clockpicker({
        autoclose: true,
        'default': 'now',
        placement: 'top',
        align: 'left',
      });

      $('#check-minutes').click(function(e){        
        e.stopPropagation();
        input.clockpicker('show').clockpicker('toggleView', 'minutes');
      });

    });
</script>
</body>
</html>