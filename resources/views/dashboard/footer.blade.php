</div>
  <!-- /.content-wrapper -->

  <footer class="main-footer">
    <strong>&copy; Perpustakaan 2025 Hendra Suhendar</strong>
  </footer>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

<?php
if(Config::get('status_datatable'==false)) {
?>
<script src="{{url('adminlte/plugins/jquery/jquery.min.js')}}"></script>
<?php } ?>

<!-- Bootstrap 4 -->
<script src="{{url('adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
<!-- AdminLTE App -->
<script src="{{url('adminlte/dist/js/adminlte.min.js')}}"></script>
<!-- AdminLTE for demo purposes -->
<script src="{{url('adminlte/dist/js/demo.js')}}"></script>
</body>
</html>