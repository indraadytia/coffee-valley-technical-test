  <!-- Content Wrapper closing tag is placed in each view (see dashboard.php example) -->
  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
      <!-- Control sidebar content goes here -->
  </aside>

  <!-- Main Footer -->
  <footer class="main-footer">
      <div class="float-right d-none d-sm-inline">
          <b><?php echo date('F d, Y'); ?></b>
      </div>
      <strong>DataOn</strong> Techincal Test Indra Adytia.
  </footer>
  </div>
  <!-- ./wrapper -->

  <!-- REQUIRED SCRIPTS -->
  <script src="<?= base_url() ?>assets/adminLTE/plugins/jquery/jquery.min.js"></script>
  <script src="<?= base_url() ?>assets/adminLTE/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="<?= base_url() ?>assets/adminLTE/dist/js/adminlte.min.js"></script>

  <!-- Additional plugins (DataTables, etc) -->
  <script src="<?= base_url() ?>assets/adminLTE/plugins/datatables/jquery.dataTables.min.js"></script>
  <script src="<?= base_url() ?>assets/adminLTE/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
  <script src="<?= base_url() ?>assets/adminLTE/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
  <script src="<?= base_url() ?>assets/adminLTE/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
  <script src="<?= base_url() ?>assets/adminLTE/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
  <script src="<?= base_url() ?>assets/adminLTE/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
  <script src="<?= base_url() ?>assets/adminLTE/plugins/jszip/jszip.min.js"></script>
  <script src="<?= base_url() ?>assets/adminLTE/plugins/pdfmake/pdfmake.min.js"></script>
  <script src="<?= base_url() ?>assets/adminLTE/plugins/pdfmake/vfs_fonts.js"></script>
  <script src="<?= base_url() ?>assets/adminLTE/plugins/datatables-buttons/js/buttons.html5.min.js"></script>
  <script src="<?= base_url() ?>assets/adminLTE/plugins/datatables-buttons/js/buttons.print.min.js"></script>
  <script src="<?= base_url() ?>assets/adminLTE/plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
  <script src="<?= base_url() ?>assets/adminLTE/plugins/bs-custom-file-input/bs-custom-file-input.min.js"></script>

  <!-- Your custom scripts -->
  <script src="<?= base_url() ?>js/crud.js"></script>
  <script src="<?= base_url() ?>js/transaksi.js"></script>

  <script>
      $(function() {
          bsCustomFileInput.init();
          // DataTables initialization for tables with id="example1" (if exists)
          if ($.fn.DataTable && $("#example1").length) {
              $("#example1").DataTable({
                  responsive: true,
                  lengthChange: false,
                  autoWidth: false,
                  buttons: [{
                          extend: 'pdf',
                          exportOptions: {
                              columns: ':visible'
                          }
                      },
                      {
                          extend: 'csv',
                          exportOptions: {
                              columns: ':visible'
                          }
                      },
                      {
                          extend: 'excel',
                          exportOptions: {
                              columns: ':visible'
                          }
                      },
                      {
                          extend: 'print',
                          exportOptions: {
                              columns: ':visible'
                          }
                      },
                      "colvis"
                  ]
              }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
          }
          if ($.fn.DataTable && $("#example2").length) {
              $('#example2').DataTable({
                  paging: true,
                  lengthChange: false,
                  searching: false,
                  ordering: true,
                  info: true,
                  autoWidth: false,
                  responsive: true,
              });
          }
      });
  </script>
  </body>

  </html>