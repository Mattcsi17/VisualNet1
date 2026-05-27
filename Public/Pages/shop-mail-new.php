<?php require_once __DIR__ . '/../../src/handler/configuration.php'; 
      require_once __DIR__ . '/../../src/handler/customer_settings.php';
      require_once __DIR__ . '/../../src/handler/cards.php'; 
      require_once __DIR__ . '/../../src/handler/tracking.php'; 
      require_once __DIR__ . '/../../src/handler/mail-contacts.php';?>

<!DOCTYPE html>

<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Visual Net | Compose Mail</title>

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
              <li class="breadcrumb-item active">Compose Mail</li>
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
  <div class="col-md-8">
   <div class="card">
    <div class="card-header">
    <h3 class="text-center" style="font-size: 30px;"><strong>Compose New Mail</strong></h3>
   </div>
   <br>
    <div class="d-flex justify-content-center">
    <a href="/../pages/shop-mail-new" class="btn btn-app"><i class="fas fa-envelope"></i>Compose New</a>
    <a href="/../tables/shop-mail-inbox" class="btn btn-app"><i class="fas fa-inbox"></i>Inbox</a>
    <a href="/../tables/shop-mail-sent" class="btn btn-app"><i class="fas fa-paper-plane"></i>Sent Mail</a>
   </div>
    <div class="overlay-wrapper">
     <div id="PleaseWait" style="display: none;" class="overlay"><i class="fas fa-3x fa-sync-alt fa-spin"></i><div class="text-bold pt-2">Loading...</div></div>
    </div>
     <div class="card-body">
      <div class="row">
       <div class="col-6">
        <form action="/../handler/shop-mail-new-handler" method="post" id="form1" name="form1">
          <?php if (!empty($opid[0]) or !empty($opid[1]) or !empty($opid[2]) or !empty($opid[3]) or !empty($opid[4])) {
          echo '<h3>Send Mail To: User(s)</h3>
          <br>'; } ?>
          <div class="form-group clearfix">
            <?php if (isset($opid[0]) && !empty($opid[0])) {
          echo '<div class="icheck-primary d-inline">
          <input type="checkbox" id="name1" name="name1" value="'.$opid[0].'">
          <label for="name1">'.$name[0].' &nbsp;</label>
          </div>';
          } ?>
          <?php if (isset($opid[1]) && !empty($opid[1])) {
          echo '<div class="icheck-primary d-inline">
          <input type="checkbox" id="name2" name="name2" value="'.$opid[1].'">
          <label for="name2">'.$name[1].' &nbsp;</label>
          </div>';
          } ?>
          <?php if (isset($opid[2]) && !empty($opid[2])) {
          echo '<div class="icheck-primary d-inline">
          <input type="checkbox" id="name3" name="name3" value="'.$opid[2].'">
          <label for="name3">'.$name[2].' &nbsp;</label>
          </div>';
          } ?>
          <?php if (isset($opid[3]) && !empty($opid[3])) {
          echo '<div class="icheck-primary d-inline">
          <input type="checkbox" id="name4" name="name4" value="'.$opid[3].'">
          <label for="name4">'.$name[3].' &nbsp;</label>
          </div>';
          } ?>
          <?php if (isset($opid[4]) && !empty($opid[4])) {
          echo '<div class="icheck-primary d-inline">
          <input type="checkbox" id="name5" name="name5" value="'.$opid[4].'">
          <label for="name5">'.$name[4].' &nbsp;</label>
          </div>';
          } ?>
          </div>
          <?php if ($group1_access === 'Y' or $group2_access === 'Y' or $group3_access === 'Y' or $group4_access === 'Y' or $group5_access === 'Y') {
            echo '<br>
          <h3>Send Mail To: Group/Department</h3>
            <br>'; } ?>
            <?php if ($group1_access === 'Y') {
          echo '<div class="icheck-primary d-inline">
          <input type="checkbox" id="group1" name="group1" value="group1">
          <label for="group1">'.$group1_name.' &nbsp;</label>
          </div>'; 
          } ?>
            <?php if ($group2_access === 'Y') {
          echo '<div class="icheck-primary d-inline">
          <input type="checkbox" id="group2" name="group2" value="group2">
          <label for="group2">'.$group2_name.' &nbsp;</label>
          </div>'; 
          } ?>
            <?php if ($group3_access === 'Y') {
          echo '<div class="icheck-primary d-inline">
          <input type="checkbox" id="group3" name="group3" value="group3">
          <label for="group3">'.$group3_name.' &nbsp;</label>
          </div>'; 
          } ?>
            <?php if ($group4_access === 'Y') {
          echo '<div class="icheck-primary d-inline">
          <input type="checkbox" id="group4" name="group4" value="group4">
          <label for="group4">'.$group4_name.' &nbsp;</label>
          </div>'; 
          } ?>
            <?php if ($group5_access === 'Y') {
          echo '<div class="icheck-primary d-inline">
          <input type="checkbox" id="group5" name="group5" value="group5">
          <label for="group5">'.$group5_name.' &nbsp;</label>
          </div>'; 
          } ?>
          <br>
          <br>
          <div class="col-6">
         <label for="subject">Subject</label>
          <input type="text" class="form-control" id="subject" name="subject" placeholder="Subject" maxlength="50" required>
        </div>
         </div>
        </div>
        <br>
        <div class="row">
          <div class="col-8">
           <label for="message">Message</label>
           <textarea type="text" class="form-control" id="message" name="message" placeholder="Message..." rows="7" maxlength="8000" required></textarea>
          </div>
          </div>
     </div>
        <div class="card-footer">
        <button type="submit" name="submit" value="upload" class="btn btn-primary">Submit</button>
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
<script>
  $("#form1").submit(function(){
    var checked = $("#form1 input:checked").length > 0;
    if (!checked){
        $(function() {
    var Toast = Swal.mixin({
      toast: true,
      position: "middle",
      showConfirmButton: false,
      showCloseButton: true
    });
     Toast.fire({
        icon: "warning",
        title: "You must select at leat 1 mail recipient"
      })
    });
        return false;
    }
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
    if($_SESSION['subject_len_error'] === "error") {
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
        title: "Subject can only be up to 50 characters long."
      })
    });
    </script>';
     $_SESSION['subject_len_error'] ="";
      }
    if($_SESSION['message_len_error'] === "error") {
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
        title: "Message can only be up to 8000 characters long."
      })
    });
    </script>';
     $_SESSION['message_len_error'] ="";
      }
    if($_SESSION['check_box_error'] === "error") {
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
        title: "You must select at leat 1 mail recipient"
      })
    });
    </script>';
     $_SESSION['check_box_error'] ="";
      }
    if($_SESSION['no_subject_error'] === "error") {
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
        title: "You must fill out the Subject"
      })
    });
    </script>';
     $_SESSION['no_subject_error'] ="";
      }
    if($_SESSION['no_message_error'] === "error") {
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
        title: "You must fill out the Message."
      })
    });
    </script>';
     $_SESSION['no_message_error'] ="";
      }   
      if($_SESSION['sql_error'] === "error") {
     echo '<script>
     $(function() {
    var Toast = Swal.mixin({
      toast: true,
      position: "middle",
      showConfirmButton: false,
      showCloseButton: true
    });
     Toast.fire({
        icon: "error",
        title: "An unexpected error has occurred. Please provide the error below to your account administrator.",
        text: "SQL Error: '.$_SESSION['sql_error_code'].'"
      })
    });
    </script>';
     $_SESSION['sql_error'] ="";
     $_SESSION['sql_error_code'] ="";
      } ?>   
</body>
</html>
