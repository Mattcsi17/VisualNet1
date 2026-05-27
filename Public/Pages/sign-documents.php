<?php require_once __DIR__ . '/../../src/handler/configuration.php'; 
      require_once __DIR__ . '/../../src/handler/customer_settings.php';
      require_once __DIR__ . '/../../src/handler/cards.php'; 
      require_once __DIR__ . '/../../src/handler/tracking.php';
      require_once __DIR__ . '/../../src/handler/sign-documents-config.php'; ?>

<!DOCTYPE html>

<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Visual Net | Sign Documents</title>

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
  <!-- sweetalert -->
  <link rel="stylesheet" href="../plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css">
  <!-- DataTables -->
  <link rel="stylesheet" href="../plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="../plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="../plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
  <!-- Lightbox2 -->
  <link rel="stylesheet" href="../plugins/lightbox2/src/css/lightbox.css">
  <!-- Signature Pad -->
  <style>
    @font-face {
      font-family: 'Pacifico';
      src: url('../plugins/fonts/Pacifico.ttf');
    }
  </style>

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
              <li class="breadcrumb-item active">Request Pickup</li>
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
           echo '<a href="/../tables/open-orders">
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
          echo '<a href="/../tables/view-quotes"> 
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
          echo '<a href="/../tables/shipments">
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
          echo '<a href="/../tables/open-invoices">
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
            
<br>
<section class="content">
  <div class="row d-flex align-items-center justify-content-center">
   <div class="col-md-6">
    <div class="card card-primary">
     <div class="card-header">
     <h3 class="card-title" style="font-size: 25px;"><strong>Sign Documents</strong></h3>
    </div>
   <div class="overlay-wrapper">
    <div id="PleaseWait" style="display: none;" class="overlay"><i class="fas fa-3x fa-sync-alt fa-spin"></i><div class="text-bold pt-2">Loading...</div></div>
   </div>
    <div class="card-body">
      <div class="callout callout-warning">
     <p><strong>Please read over the document carefully. Clicking submit means you agree to sign the document. </strong>Pick wether to type your signature, or draw your signature.</p>
     </div>
      <iframe src="data:application/pdf;base64,<?php echo $file_data ?>" type="application/pdf" style="height:1000px; width:100%"></iframe>
      <form action="../handler/sign-documents-handler" method="post" onsubmit="prepareImg();">
        <br />
        <div class="btn-group btn-group-toggle" data-toggle="buttons">
           <label class="btn btn-secondary active">
           <input type="radio" name="options" id="enable3" autocomplete="off" checked> Type Signature
          </label>
           <label class="btn btn-secondary">
           <input type="radio" name="options" id="enable2" autocomplete="off"> Draw Signature
          </label>
         </div>
        <br />
        <br />
        <div class="row">
         <div class="col-4">
          <p>Fields with a <span style="color:red">*</span> are required</p>
          <label for="Contact"> Full Name <span style="color:red">*</span></label>       
          <input type="text" class="form-control" id="full_name" name="full_name" placeholder="Full Name" autocomplete="off" required>
         </div>
       </div>
        <div style="margin-top: 20px;" class="row">
         <div class="col-12">
          <div id="row2">
           <div id="signature-pad" class="signature-pad">
            <div class="signature-pad--body">
             <canvas id="signature" style="border: 2px solid black;" width="500" height="100"></canvas>
              <input type="hidden" id="signatureimg" name="signatureimg" />
            </div>
             <div class="signature-pad--footer">
              <div class="description">Sign above</div>
               <div class="signature-pad--actions">
                <div class="column">
                <input type="hidden" id="doc_id" name="doc_id" value="<?php echo $doc_id ?>" />
                 <button type="button" class="button clear btn btn-danger" data-action="clear">Clear</button>
                 <button type="button" class="button btn btn-warning" data-action="undo">Undo</button>
                 <button type="submit" class="button btn btn-primary" data-action="undo">Submit</button>
                </div>
               </div>
              </div>
             </div>
            </div>
          <div id="row3">
           <div class="row">
            <div class="col-6">
             <canvas style="border: 2px solid black;" id="type_signature_canvas" width=500 height=100></canvas>
             <input type="hidden" id="typesignatureimg" name="typesignatureimg" />
            </div>
           </div>
            <div class="row">
             <div class="col-10">
              <input type="hidden" id="doc_id" name="doc_id" value="<?php echo $doc_id ?>" />
              <button type="submit" class="button btn btn-primary" data-action="undo">Submit</button>
             </div>
            </div>
           </div>
          </div> 
         </form>
        </div>
       </div>
       </div>
      </section>
      <!-- /.content -->
     </div>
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
<script src="../plugins/jszip/jszip.min.js"></script>
<script src="../plugins/pdfmake/pdfmake.min.js"></script>
<script src="../plugins/pdfmake/vfs_fonts.js"></script>
<!-- Lightbox2 -->
<script src="../plugins/lightbox2/src/js/lightbox.js"></script>
<script src="../plugins/sweetalert2/sweetalert2.min.js"></script>
<script src="../plugins/toastr/toastr.min.js"></script>
<!-- Signature Pad -->
<script src="../plugins/signature-pad/js/signature_pad.umd.js"></script>
<script src="../plugins/signature-pad/js/app.js"></script>
<script>

  $('#enable2').click(function(){
    $("#row2 *").prop('disabled', false);
    $("#row2 *").prop('hidden', false);
    $("#row3 *").prop('disabled', true);
    $("#row3 *").prop('hidden', true);
  });

  $('#enable3').click(function(){
    $("#row3 *").prop('disabled', false);
    $("#row3 *").prop('hidden', false);
    $("#row2 *").prop('disabled', true);
    $("#row2 *").prop('hidden', true);
  });  

  $("#row2 *").prop('disabled', true);
  $("#row2 *").prop('hidden', true);
  
</script>
<script>
function prepareImg() {
   
   var canvas = document.getElementById('signature');
   document.getElementById('signatureimg').value = canvas.toDataURL();
   
   var canvas2 = document.getElementById('type_signature_canvas');
   document.getElementById('typesignatureimg').value = canvas2.toDataURL();
}
</script>

<script>
  $('#type_signature_canvas').css('font-family', "Pacifico");
window.onload=function(){
        function draw(event) {
            var canvas = document.getElementById("type_signature_canvas");
            var ctx = canvas.getContext("2d");
            var text = document.getElementById('full_name').value
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            ctx.fillStyle = "#3e3e3e";
            ctx.font = "20px Pacifico"
            ctx.fillText(text, 50, 50);
        }
        window.addEventListener("keyup", draw, true);
}//]]>  
</script>
<script>
$('#form3').submit(function() {
    var pass = true;
    //some validations

    if(pass == false){
        return false;
    }
    $("#PleaseWait").show();

    return true;
});
</script>
<?php if($_SESSION['success'] === "success") {
     echo '<script>
     $(function() {
    var Toast = Swal.mixin({
      toast: true,
      position: "middle",
      showConfirmButton: false,
      showCloseButton: true
    });
     Toast.fire({
        icon: "success",
        title: "Thank you for your submission."
      })
    });
    </script>';
     $_SESSION['success'] ="";
      }
     if($_SESSION['form_error'] === "error") {
     echo '<script>
     $(function() {
    var Toast = Swal.mixin({
      toast: true,
      position: "middle",
      showConfirmButton: false,
      showCloseButton: true
    });
     Toast.fire({
        icon: "warning",
        title: "Please fill out all required fields."
      })
    });
    </script>';
     $_SESSION['form_error'] ="";
      }  
       if($_SESSION['fail'] === "error") {
     echo '<script>
     $(function() {
    var Toast = Swal.mixin({
      toast: true,
      position: "middle",
      showConfirmButton: false,
      showCloseButton: true
    });
     Toast.fire({
        icon: "warning",
        title: "An unexpected error occurred."
      })
    });
    </script>';
     $_SESSION['fail'] ="";
      } 
    if($_SESSION['full_name_error'] === "error") {
     echo '<script>
     $(function() {
    var Toast = Swal.mixin({
      toast: true,
      position: "middle",
      showConfirmButton: false,
      showCloseButton: true
    });
     Toast.fire({
        icon: "warning",
        title: "Full Name can only be up to 50 characters long."
      })
    });
    </script>';
     $_SESSION['full_name_error'] ="";
      }   ?>   
</body>
</html>
