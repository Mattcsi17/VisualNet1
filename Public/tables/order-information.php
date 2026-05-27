<?php require_once __DIR__ . '/../../src/handler/configuration.php'; 
      require_once __DIR__ . '/../../src/handler/customer_settings.php';
      require_once __DIR__ . '/../../src/handler/cards.php'; 
      require_once __DIR__ . '/../../src/handler/tracking.php';
      require_once __DIR__ . '/../../src/handler/certification.php'; ?>


<!DOCTYPE html>

<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Visual Net | Order Information</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="../plugins/fontawesome-free/css/all.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Tempusdominus Bootstrap 4 -->
  <link rel="stylesheet" href="../plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
  <!-- iCheck -->
  <link rel="stylesheet" href="../plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- JQVMap -->
  <link rel="stylesheet" href="../plugins/jqvmap/jqvmap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="../dist/css/adminlte.min.css">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="../plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
  <!-- Daterange picker -->
  <link rel="stylesheet" href="../plugins/daterangepicker/daterangepicker.css">
  <!-- summernote -->
  <link rel="stylesheet" href="../plugins/summernote/summernote-bs4.min.css">
  <!-- DataTables -->
  <link rel="stylesheet" href="../plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="../plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="../plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
  <!-- Lightbox2 -->
  <link rel="stylesheet" href="../plugins/lightbox2/src/css/lightbox.css">
</head>
<body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed">
<div class="wrapper">


  <?php require_once __DIR__ . '/../../src/handler/sidebar.php'; ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="/../dashboard">Home</a></li>
              <li class="breadcrumb-item active">Order Information</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <!-- Small boxes (Stat box) -->
        <div class="row" style="display: flex; align-items: center; justify-content: center;">
           <?php if ($showopen === '1') {
           echo '<a href="open-orders">
            <div class="col-lg-3 col-6">
               <div class="small-box bg-info">
                <div class="inner">
                  <h3>'; echo $row_count; echo '</h3>

                  <p>New Orders in Last 30 Days</p>
                </div>
                <div class="icon">
                  <i class="fa fa-chart-pie"></i>
                </div>
                <div class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></div>
              </div>
              </a>
            </div>'; }
             elseif ($showopen === '0') {
          echo ''; } ?>

             <!-- ./col -->
          <?php if ($enterquote === '1') {
          echo '<a href="view-quotes"> 
          <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
              <div class="inner">
                <h3>';echo $row_count2; echo '</h3>

                <p>Quotes done processing in the last 30 days.</p>
              </div>
              <div class="icon">
                <i class="fa fa-truck"></i>
              </div>
              <div class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></div>
            </div>
            </a>
          </div>'; }
           elseif ($enterquote === '0') {
              echo ''; } ?>

             <!-- ./col -->
           <?php if ($showshipped === '1') {
          echo '<a href="shipments">
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-red">
              <div class="inner">
                <h3>'; echo $row_count4; echo '</h3>

                <p>Shipments in the last 30 days</p>
              </div>
              <div class="icon">
                <i class="fa fa-file-invoice-dollar"></i>
              </div>
              <div class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></div>
            </div>
            </a>
          </div>'; }
          elseif ($showshipped === '0') {
          echo ''; }  ?>

         <?php if ($viewar === '1') {  
          echo '<a href="open-invoices">
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-purple">
              <div class="inner">
                <h3>'; echo $row_count3; echo '</h3>

                <p>Open Invoices</p>
              </div>
              <div class="icon">
                <i class="fa fa-dollar-sign"></i>
              </div>
              <div class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></div>
            </div>
            </a>
          </div>'; }
          elseif ($viewar === '0') {
          echo ''; }  ?>

          <!-- ./col -->
        </section>
            

     <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h3 style="font-size: 20px" class="text-center"><strong>Order Part Information</strong></h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body table-responsive no-padding">
                <table id="table1" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                    <th>Part ID</th>    
                    <th>Part Name</th>
                    <th>Part Description</th>
                    <th>Part Quanity</th>
                    <th>Part Weight</th>
                  </tr>
                  </thead>

  <?php require_once __DIR__ . '/../../src/tables/order-information-part.php'; ?>
    
    </table>
      </div>
        </div>

   <?php if ($tracking === '1') {
    echo '<div class="card">
      <div class="card-header">
        <h3 style="font-size: 20px" class="text-center"><strong>Order Load Information</strong></h3>
          </div>
              <!-- /.card-header -->
            <div class="card-body table-responsive no-padding">
              <table id="table2" class="table table-bordered table-striped">

                <thead>
                  <tr>
                <th>Load</th>    
                <th>Load Quanity</th>
                <th>Load Weight</th>
                <th>Last Activity Date</th>
                <th>Status</th>
                </tr>
                </thead>';

require_once __DIR__ . '/../../src/tables/order-information-load.php';

echo '</table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->'; } ?>   
  
  <?php if ($showshipped ==='1') {
   echo '<div class="card">
      <div class="card-header">
        <h3 style="font-size: 20px" class="text-center"><strong>Order Shipping Information</strong></h3>
          </div>
              <!-- /.card-header -->
            <div class="card-body table-responsive no-padding">
              <table id="table3" class="table table-bordered table-striped">

                <thead>
                  <tr>
                <th>Shipment Number</th>        
                <th>Shipment Date</th>
                <th>Shipped To</th>
                <th>Shipped Quanity</th>
                <th>Shipped Weight</th>
                <th>Number of Containers</th>
                </tr>
                </thead>';

require_once __DIR__ . '/../../src/tables/order-information-shipping.php';

echo '</table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->'; } ?>    

<?php require_once __DIR__ . '/../../src/handler/connection-close.php'; ?>

<?php require_once __DIR__ . '/../../src/handler/customer_settings_VA.php'; ?>

<div class="row" style="display: flex; padding-left: 8px;">
          
        <?php  if ($VA === 'No' or $showshipped === '0') {
            echo " ";
          }
          else {
     echo '<div class="card">
      <div class="card-header">
        <h3 style="font-size: 20px" class="text-center"><strong>Shipper</strong></h3>
          </div>
              <!-- /.card-header -->
            <div class="card-body table-responsive no-padding">
            <p>Click the view button to see your shipper</p>
              <table id="table4" class="table table-bordered table-striped">

                <thead>
                  <tr>
                <th>Shipment Number</th> 
                <th>Shipper</th>
                </tr>
                </thead>';

 require_once __DIR__ . '/../../src/tables/order-information-shipper.php';

echo '</table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->'; }

 if ($VA === 'No' or $exists === 'No' or $certs === 0) {
  echo " ";
}
 else { 
  echo '<div class="card">
      <div class="card-header">
        <h3 style="font-size: 20px" class="text-center"><strong>Certification</strong></h3>
          </div>
              <!-- /.card-header -->
            <div class="card-body table-responsive no-padding">
            <p>Click the view button to see your certification</p>
              <table id="table5" class="table table-bordered table-striped">

                <thead>
                  <tr>
                <th>Certification Number</th> 
                <th>Certification</th>
                </tr>
                </thead>';

 require_once __DIR__ . '/../../src/tables/order-information-certification.php';

echo '</table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->'; }


      if ($VA === 'No' or $viewar === '0') {
          echo " ";
        } 
        else {
        echo '<div class="card">
      <div class="card-header">
        <h3 style="font-size: 20px" class="text-center"><strong>Invoice</strong></h3>
          </div>
              <!-- /.card-header -->
            <div class="card-body table-responsive no-padding">
            <p>Click the view button to see your invoice</p>
              <table id="table6" class="table table-bordered table-striped">

                <thead>
                  <tr>
                  <th>Invoice Number</th> 
                  <th>Invoice</th>
                </tr>
                </thead>';

 require_once __DIR__ . '/../../src/tables/order-information-invoice.php';

echo '</table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->'; }

    require_once __DIR__ . '/../../src/tables/order-information-note.php';
    require_once __DIR__ . '/../../src/handler/connection-close.php'; ?>
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div>
      <!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
          
 <?php require_once __DIR__ . '/../../src/handler/footer.php'; ?>

<!-- jQuery -->
<script src="../plugins/jquery/jquery.min.js"></script>
<!-- jQuery UI 1.11.4 -->
<script src="../plugins/jquery-ui/jquery-ui.min.js"></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
  $.widget.bridge('uibutton', $.ui.button)
</script>
<!-- Bootstrap 4 -->
<script src="../plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- ChartJS -->
<script src="../plugins/chart.js/Chart.min.js"></script>
<!-- Sparkline -->
<script src="../plugins/sparklines/sparkline.js"></script>
<!-- JQVMap -->
<script src="../plugins/jqvmap/jquery.vmap.min.js"></script>
<script src="../plugins/jqvmap/maps/jquery.vmap.usa.js"></script>
<!-- jQuery Knob Chart -->
<script src="../plugins/jquery-knob/jquery.knob.min.js"></script>
<!-- daterangepicker -->
<script src="../plugins/moment/moment.min.js"></script>
<script src="../plugins/daterangepicker/daterangepicker.js"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="../plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
<!-- Summernote -->
<script src="../plugins/summernote/summernote-bs4.min.js"></script>
<!-- overlayScrollbars -->
<script src="../plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<!-- AdminLTE App -->
<script src="../dist/js/adminlte.js"></script>
<!-- DataTables  & Plugins -->
<script src="../plugins/datatables/jquery.dataTables.min.js"></script>
<script src="../plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="../plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="../plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="../plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="../plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="../plugins/jszip/jszip.min.js"></script>
<script src="../plugins/pdfmake/pdfmake.min.js"></script>
<script src="../plugins/pdfmake/vfs_fonts.js"></script>
<script src="../plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="../plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="../plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
<script src="../plugins/toastr/toastr.min.js"></script>
<script src="../plugins/sweetalert2/sweetalert2.min.js"></script>
<!-- Lightbox2 -->
<script src="../plugins/lightbox2/src/js/lightbox.js"></script>
<script>
  $(function () {
    $("#table1").DataTable({
      "responsive": true, 
      "lengthChange": true, 
      "autoWidth": false,
      "paging": false,
      "searching": false,
      "info": false
    })
   $('#table2').DataTable({
      "responsive": true, 
      "lengthChange": true, 
      "autoWidth": false,
      "paging": false,
      "searching": false,
      "info": false
    });
   $('#table3').DataTable({
      "responsive": true, 
      "lengthChange": true, 
      "autoWidth": false,
      "paging": false,
      "searching": false,
      "info": false
    });
   $('#table4').DataTable({
      "responsive": true, 
      "lengthChange": true, 
      "autoWidth": false,
      "paging": false,
      "searching": false,
      "info": false
    });
   $('#table5').DataTable({
      "responsive": true, 
      "lengthChange": true, 
      "autoWidth": false,
      "paging": false,
      "searching": false,
      "info": false
    });
   $('#table6').DataTable({
      "responsive": true, 
      "lengthChange": true, 
      "autoWidth": false,
      "paging": false,
      "searching": false,
      "info": false
    });
  });
</script>
</body>
</html>
