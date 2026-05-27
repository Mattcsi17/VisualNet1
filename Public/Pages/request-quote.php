<?php require_once __DIR__ . '/../../src/handler/configuration.php'; 
      require_once __DIR__ . '/../../src/handler/customer_settings.php';
      require_once __DIR__ . '/../../src/handler/cards.php'; 
      require_once __DIR__ . '/../../src/handler/tracking.php'; ?>

<!DOCTYPE html>

<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Visual Net | Request Pickup</title>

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
              <li class="breadcrumb-item active">Request Quote</li>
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
    <h3 class="card-title" style="font-size: 25px;"><strong>Request Quote</strong></h3>
   </div>
   <div class="overlay-wrapper">
    <div id="PleaseWait" style="display: none;" class="overlay"><i class="fas fa-3x fa-sync-alt fa-spin"></i><div class="text-bold pt-2">Loading...</div></div>
   </div>
    <div class="card-body">
       <p>Fields with a <span style="color:red">*</span> are required</p>
        <div class="row">
         <div class="col-5">
          <form action="/../handler/request-quote-handler" method="post" enctype="multipart/form-data" name="form1" id="form1">
           <label for="PartNumber">Part Number <span style="color:red">*</span></label>
           <input type="text" class="form-control" id="PartNumber" name="PartNumber" placeholder="Part Number" maxlength="40" required>
          </div>
          <div class="col-5">
           <label for="PartName">Part Name</label>
           <input type="text" class="form-control" id="PartName" name="PartName" placeholder="Part Name" maxlength="50">
          </div>
        </div>
        <br>
        <div class="row">
         <div class="col-10">
          <label for="PartDisc">Part Description</label>
          <textarea class="form-control" id="PartDisc" name="PartDisc" rows="3" placeholder="Enter ..." maxlength="90"></textarea>
         </div>
        </div>
        <br>
       <div class="row">
        <div class="col-3">
         <label for="Quanity">Quantity</label>
         <input type="number" class="form-control" id="Quanity" name="Quanity" placeholder="Quantity" maxlength="15">
        </div>
         <div class="col-3">
          <label for="EachWt">Each Weight</label>
          <input type="number" class="form-control" id="EachWt" name="EachWt" placeholder="Each Wt" maxlength="15">
         </div>
          <div class="col-3">
           <label for="TotalWt">Total Weight</label>
           <input type="number" class="form-control" id="TotalWt" name="TotalWt" placeholder="Total Wt" maxlength="15">
          </div>
         </div>
        <br>
        <br>
         <h4>Process Information</h4>
          <div class="row">
           <div class="col-5">
            <label for="Material">Material</label>
            <input type="text" class="form-control" id="Material" name="Material" placeholder="Material" maxlength="22">
           </div>
            <div class="col-2">
             <label for="Cert">Certification</label>
              <select class="form-control" id="Cert" name="Cert">
               <option value="N">No</option>
               <option value="Y">Yes</option>
              </select>
             </div>     
            </div>
           <br>
            <div class="row">
             <div class="col-5">
              <label for="SpecNum">Spec Number</label>
              <input type="text" class="form-control" id="SpecNum" name="SpecNum" placeholder="Spec Number" maxlength="60">
             </div>
              <div class="col-2">
               <label for="Revision">Revision</label>
               <input type="text" class="form-control" id="Revision" name="Revision" placeholder="Rev" maxlength="4">
              </div>     
            </div>
           <br>
            <div class="row">
             <div class="col-10">
              <label for="ProcessReq">Process Required <span style="color:red">*</span></label>
              <textarea class="form-control" rows="3" name="ProcessReq" id="ProcessReq" placeholder="Enter ..." maxlength="255" required></textarea>
             </div>    
            </div>
            <br>
             <div class="row">
              <div class="col-5">
               <label for="SpecialHand">Special Handling</label>
               <textarea class="form-control" rows="3" name="SpecialHand" id="SpecialHand" placeholder="Enter ..." maxlength="255"></textarea>
              </div>
               <div class="col-5">
                <label for="SpecialIns">Special Instructions</label>
                <textarea class="form-control" rows="3" name="SpecialIns" id="SpecialIns" placeholder="Enter ..." maxlength="255"></textarea>
               </div>
              </div>
             <br>
             <br>
            <h4>Other Information</h4>  
           <div class="row">
            <div class="col-3">
             <label for="RFQNum">RFQ Number</label>
             <input type="text" class="form-control" id="RFQNum" name="RFQNum" placeholder="RFQ Number" maxlength="12">
            </div>
             <div class="col-3">
              <label for="RTD">Requested Turnaround Day</label>
              <input type="number" class="form-control" id="RTD" name="RTD" placeholder="Turnaround Day" maxlength="8">
             </div>
              <div class="col-2">
               <label for="RepeatWork">Repeat Work</label>
               <select name="RepeatWork" id="RepeatWork" class="form-control">
                <option value="N">No</option>
                <option value="Y">Yes</option>
               </select>
              </div>
               <div class="col-3">
                <label for="IfRepeat">If Repeat Work, approx days</label>
                <input type="text" class="form-control" id="IfRepeat" name="IfRepeat" placeholder="Repeat Work" maxlength="24">
              </div> 
             </div>
            <br>
         <div class="row">
          <div class="col-3">
           <label for="RespondBy">Respond By</label>
            <select name="RespondBy" id="RespondBy" class="form-control">
              <option value="E">Email</option>
              <option value="T">Phone</option>
              <option value="M">Mail</option>
              <option value="F">Fax</option>
             </select>
           </div>
            <div class="col-3">
             <label for="RespondByDate">Respond By Date</label>
             <input type="date" class="form-control" name="RespondByDate" id="RespondByDate" placeholder="Respond By">
            </div>
             <div class="col-4">
              <label for="Attachments">Attachments</label>
              <input type="file" name="file[]" id="myFile" accept=".png, .jpg, .png, .pdf, .jpeg, .bmp" multiple>
              <p> Supported file types: png, jpg, jpeg, bmp, and pdf. </p>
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
    if($_SESSION['part_num_len_error'] === "error") {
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
        title: "Part Number can only be up to 40 characters long."
      })
    });
    </script>';
     $_SESSION['part_num_len_error'] ="";
      }
    if($_SESSION['part_name_len_error'] === "error") {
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
        title: "Part Name can only be up to 50 characters long."
      })
    });
    </script>';
     $_SESSION['part_name_len_error'] ="";
      }
    if($_SESSION['part_desc_len_error'] === "error") {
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
        title: "Part Description can only be up to 90 characters long."
      })
    });
    </script>';
     $_SESSION['part_desc_len_error'] ="";
      }
    if($_SESSION['Qty_len_error'] === "error") {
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
        title: "Quanity can only be up to 15 numbers long."
      })
    });
    </script>';
     $_SESSION['Qty_len_error'] ="";
      }
    if($_SESSION['EachWt_len_error'] === "error") {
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
        title: "Each Weight can only be up to 15 numbers long."
      })
    });
    </script>';
     $_SESSION['EachWt_len_error'] ="";
      }
    if($_SESSION['TotalWt_error'] === "error") {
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
        title: "Total Weight can only be up to 15 numbers long."
      })
    });
    </script>';
     $_SESSION['TotalWt_error'] ="";
      }
    if($_SESSION['TotalWt_error'] === "error") {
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
        title: "Total Weight can only be up to 15 numbers long."
      })
    });
    </script>';
     $_SESSION['TotalWt_error'] ="";
      }
    if($_SESSION['Material_error'] === "error") {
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
        title: "Material can only be up to 22 characters long."
      })
    });
    </script>';
     $_SESSION['Material_error'] ="";
      }
    if($_SESSION['SpecNum_error'] === "error") {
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
        title: "Spec Number can only be up to 60 characters long."
      })
    });
    </script>';
     $_SESSION['SpecNum_error'] ="";
      }
    if($_SESSION['Revision_error'] === "error") {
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
        title: "Revision can only be up to 4 characters long."
      })
    });
    </script>';
     $_SESSION['Revision_error'] ="";
      }
    if($_SESSION['process_error'] === "error") {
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
        title: "Process Required can only be up to 255 characters long."
      })
    });
    </script>';
     $_SESSION['process_error'] ="";
      }
    if($_SESSION['special_hand_error'] === "error") {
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
        title: "Process Required can only be up to 255 characters long."
      })
    });
    </script>';
     $_SESSION['special_hand_error'] ="";
      }
    if($_SESSION['special_ins_error'] === "error") {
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
        title: "Process Required can only be up to 255 characters long."
      })
    });
    </script>';
     $_SESSION['special_ins_error'] ="";
      }
    if($_SESSION['rfq_error'] === "error") {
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
        title: "RFQ Number can only be up to 12 characters long."
      })
    });
    </script>';
     $_SESSION['rfq_error'] ="";
      }
    if($_SESSION['rtd_error'] === "error") {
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
        title: "Requested Turn Around Day can only be up to 8 numbers long."
      })
    });
    </script>';
     $_SESSION['rtd_error'] ="";
      }
    if($_SESSION['if_repeat_error'] === "error") {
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
        title: "If Repeat Work, approx days can only be up to 24 characters long."
      })
    });
    </script>';
     $_SESSION['if_repeat_error'] ="";
      }             ?>   
</body>
</html>
