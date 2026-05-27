<?php require_once __DIR__ . '/../../src/handler/configuration.php'; 
      require_once __DIR__ . '/../../src/handler/customer_settings.php';
      require_once __DIR__ . '/../../src/handler/cards.php'; 
      require_once __DIR__ . '/../../src/handler/tracking.php';
      require_once __DIR__ . '/../../src/handler/new-order-entry.php'; ?>

<!DOCTYPE html>

<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Visual Net | New Order Entry</title>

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
  <link rel="stylesheet" href="../plugins/select2/css/select2.min.css">
  <link rel="stylesheet" href="../dist/css/adminlte.min.css?v=3.2.0">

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
 <div class="col-md-8">
  <div class="card card-primary">
   <div class="card-header">
    <h3 class="card-title" style="font-size: 25px;"><strong>New Order</strong></h3>
   </div>
   <div class="overlay-wrapper">
    <div id="PleaseWait" style="display: none;" class="overlay"><i class="fas fa-3x fa-sync-alt fa-spin"></i><div class="text-bold pt-2">Loading...</div></div>
   </div>
    <div class="card-body">
      <h4>Order Requirements</h4>
       <p>Fields with a <span style="color:red">*</span> are required</p>
       <p>Fields with a <span style="color:blue">*</span> are required for Non-Verified parts</p>
        <div class="row">
         <div class="col-3">
          <form action="/../handler/new-order-entry-handler" method="post" enctype="multipart/form-data" name="myForm" id="myForm">
           <label for="PartNumber">PO Number</label>
           <input type="text" class="form-control" id="ponum" name="ponum" placeholder="PO Number" maxlength="30">
          </div>
          <div class="col-2">
           <label for="Cert">Certification</label>
              <select class="form-control" id="cert" name="cert">
               <option value="N">No</option>
               <option value="Y">Yes</option>
              </select>
              <p style="color: red;">Additional charge for Certification</p>
          </div>
          <div class="col-2">
           <label for="Cert">Container <span style="color:red">*</span></label>
              <select class="form-control" id="container" name="container" required>
                <option value=""></option>
                <?php foreach ($containers as $row) {
                      $container = $row['container_id'];
               echo '<option value="'.$container.'">'.$container.'</option>';
             } ?>
              </select>
          </div>
          <div class="col-2">
           <label for="PartNumber">Number of Containers</label>
           <input type="number" class="form-control" id="numcon" name="numcon" placeholder="Number of Containers" value="1" min="1" max="99999">
          </div>
        </div>
        <br>
        <h4>Part Requirements</h4>
        <p>Click on Part Number and you can select from the Verified Part List. You can click on Add Row to add a new row and complete the part information.</p>
        <br>
<div id="row1">
  <div class="row">
    <div class="col-2">
      <label for="Quantity">Quantity <span style="color:red">*</span></label>
      <input type="number" class="form-control" id="quantity" name="quantity[]" placeholder="Quantity" min="1" max="9999999999" required>
    </div>
      <div class="col-3">
        <label for="Part Number">Part Number <span style="color:red">*</span></label>
        <input type="text" class="form-control" id="part_number" name="part_number[]" placeholder="Part Number" list="verifiedparts" value="" maxlength="40" required>
        <datalist id="verifiedparts">
           <?php array_map(function ($part, $seqno) {
          echo '<option data-value="'.$seqno.'" value="'.trim($part).'"></option>';
        }, $parts, $seqnos);
      
         ?>
          </datalist>
          <input hidden type="text" name="seqno[]" id="seqno" onkeyup="GetDetail(this.value)">
      </div>
        <div class="col-2">
          <label style="font-size: 14px;" for="Size: Width/Diameter"><span style="font-size: 16px;">Size:</span> Width/Diameter <span style="color:blue">*</span></label>
          <input type="number" step="any" class="form-control" id="size" name="size[]" placeholder="Size: Width/Diameter" value="" onchange="readonly();" max="9999999999" required>
        </div>
          <div class="col-2">
            <label for="Thick">Thick</label>
            <input type="number" step="any" class="form-control" id="thick" name="thick[]" placeholder="Thick" value="" max="9999999999">
          </div>
          <div class="col-2">
            <label for="Length">Length <span style="color:blue">*</span></label>
            <input type="number" step="any" class="form-control" id="length" name="length[]" placeholder="Length" value="" max="9999999999" required>
          </div>
            <div class="col-2">
              <label for="Job Number">Job Number</label>
              <input type="text" class="form-control" id="job_number" name="job_number[]" placeholder="Job Number" maxlength="50" value="">
            </div>
              <div class="col-2">
                <label for="Description">Description</label>
                <input type="text" class="form-control" id="description" name="description[]" placeholder="Description" maxlength="90" value="">
              </div>
                <div class="col-3">
                  <div class="form-check">
                  <br>  
                  <input class="form-check-input" id="repeating_part" name="repeating_part[]" value="Y" type="checkbox">
                  <label class="form-check-label">Check if repeating part number. (part to be added to verified part list)</label>
                </div>
                </div>
                <div class="col-1">
                  <label for="verified">Verified?</label>
                  <input style="color: blue;" class="form-control" type="text" id="verified" name="verified[]" value="No" readonly >
                </div>
                <div class="col-2"> 
                  <hr style="visibility:hidden;" />
                  <button type="button" id="enable2" class="delete btn btn-primary">Add Row</button>
                  <button type="button" id="clear" class="delete btn btn-danger">Clear Row</button>
                </div>
              </div>
              <br> 
            </div>

<div id="row2">
  <div class="row">
   <div class="col-2">
      <label for="Quantity">Quantity <span style="color:red">*</span></label>
      <input type="number" class="form-control" id="quantity2" name="quantity[]" placeholder="Quantity" min="1" max="9999999999" required>
    </div>
      <div class="col-3">
        <label for="Part Number">Part Number <span style="color:red">*</span></label>
        <input type="text" class="form-control" id="part_number2" name="part_number[]" placeholder="Part Number" list="verifiedparts" value="" maxlength="40" required>
        <datalist id="verifiedparts">
           <?php array_map(function ($part, $seqno) {
          echo '<option data-value="'.$seqno.'" value="'.trim($part).'"></option>';
        }, $parts, $seqnos);
         ?>
          </datalist>
          <input type="text" name="seqno[]" id="seqno2" onkeyup="GetDetail2(this.value)">
      </div>
        <div class="col-2">
          <label style="font-size: 14px;" for="Size: Width/Diameter"><span style="font-size: 16px;">Size:</span> Width/Diameter <span style="color:blue">*</span></label>
          <input type="number" step="any" class="form-control" id="size2" name="size[]" placeholder="Size: Width/Diameter" value="" max="9999999999" required>
        </div>
          <div class="col-2">
            <label for="Thick">Thick</label>
            <input type="number" step="any" class="form-control" id="thick2" name="thick[]" placeholder="Thick" value="" max="9999999999">
          </div>
          <div class="col-2">
            <label for="Length">Length <span style="color:blue">*</span></label>
            <input type="number" step="any" class="form-control" id="length2" name="length[]" placeholder="Length" value="" max="9999999999" required>
          </div>
            <div class="col-2">
              <label for="Job Number">Job Number</label>
              <input type="text" class="form-control" id="job_number2" name="job_number[]" placeholder="Job Number" maxlength="50" value="">
            </div>
              <div class="col-2">
                <label for="Description">Description</label>
                <input type="text" class="form-control" id="description2" name="description[]" placeholder="Description" maxlength="90" value="">
              </div>
                 <div class="col-3">
                  <div class="form-check">
                  <br>  
                  <input class="form-check-input" id="repeating_part2" name="repeating_part[]" value="Y" type="checkbox">
                  <label class="form-check-label">Check if repeating part number. (part to be added to verified part list)</label>
                </div>
                </div>
                <div class="col-1">
                  <label for="verified">Verified?</label>
                  <input style="color: blue;" class="form-control" type="text" id="verified2" name="verified[]" value="" readonly>
                </div>
                <div class="col-2"> 
                  <hr style="visibility:hidden;" />
                  <button type="button" id="enable3" class="delete btn btn-primary">Add Row</button>
                  <button type="button" id="disable2" class="delete btn btn-danger">Delete Row</button>
                </div>
              </div>
              <br> 
            </div>
<div id="row3">
  <div class="row">
   <div class="col-2">
      <label for="Quantity">Quantity <span style="color:red">*</span></label>
      <input type="number" class="form-control" id="quantity3" name="quantity[]" placeholder="Quantity" min="1" max="9999999999" required>
    </div>
      <div class="col-3">
        <label for="Part Number">Part Number <span style="color:red">*</span></label>
        <input type="text" class="form-control" id="part_number3" name="part_number[]" placeholder="Part Number" list="verifiedparts" value="" maxlength="40" required>
        <datalist id="verifiedparts">
           <?php array_map(function ($part, $seqno) {
          echo '<option data-value="'.$seqno.'" value="'.trim($part).'"></option>';
        }, $parts, $seqnos);
         ?>
          </datalist>
          <input type="text" name="seqno[]" id="seqno3" onkeyup="GetDetail3(this.value)">
      </div>
        <div class="col-2">
          <label style="font-size: 14px;" for="Size: Width/Diameter"><span style="font-size: 16px;">Size:</span> Width/Diameter <span style="color:blue">*</span></label>
          <input type="number" step="any" class="form-control" id="size3" name="size[]" placeholder="Size: Width/Diameter" value="" max="9999999999" required>
        </div>
          <div class="col-2">
            <label for="Thick">Thick</label>
            <input type="number" step="any" class="form-control" id="thick3" name="thick[]" placeholder="Thick" value="" max="9999999999">
          </div>
          <div class="col-2">
            <label for="Length">Length <span style="color:blue">*</span></label>
            <input type="number" step="any" class="form-control" id="length3" name="length[]" placeholder="Length" value="" max="9999999999" required>
          </div>
            <div class="col-2">
              <label for="Job Number">Job Number</label>
              <input type="text" class="form-control" id="job_number3" name="job_number[]" placeholder="Job Number" maxlength="50" value="">
            </div>
              <div class="col-2">
                <label for="Description">Description</label>
                <input type="text" class="form-control" id="description3" name="description[]" placeholder="Description" maxlength="90" value="">
              </div>
                <div class="col-3">
                  <div class="form-check">
                  <br>  
                  <input class="form-check-input" id="repeating_part3" name="repeating_part[]" value="Y" type="checkbox">
                  <label class="form-check-label">Check if repeating part number. (part to be added to verified part list)</label>
                </div>
                </div>
                <div class="col-1">
                  <label for="verified">Verified?</label>
                  <input style="color: blue;" class="form-control" type="text" id="verified3" name="verified[]" value="" readonly>
                </div>
                <div class="col-2"> 
                  <hr style="visibility:hidden;" />
                  <button type="button" id="enable4" class="delete btn btn-primary">Add Row</button>
                  <button type="button" id="disable3" class="delete btn btn-danger">Delete Row</button>
                </div>
              </div>
              <br> 
            </div>
  <div id="row4">
  <div class="row">
   <div class="col-2">
      <label for="Quantity">Quantity <span style="color:red">*</span></label>
      <input type="number" class="form-control" id="quantity4" name="quantity[]" placeholder="Quantity" min="1" max="9999999999" required>
    </div>
      <div class="col-3">
        <label for="Part Number">Part Number <span style="color:red">*</span></label>
        <input type="text" class="form-control" id="part_number4" name="part_number[]" placeholder="Part Number" list="verifiedparts" value="" maxlength="40" required>
        <datalist id="verifiedparts">
           <?php array_map(function ($part, $seqno) {
          echo '<option data-value="'.$seqno.'" value="'.trim($part).'"></option>';
        }, $parts, $seqnos);
         ?>
          </datalist>
          <input type="text" name="seqno[]" id="seqno4" onkeyup="GetDetail4(this.value)">
      </div>
        <div class="col-2">
          <label style="font-size: 14px;" for="Size: Width/Diameter"><span style="font-size: 16px;">Size:</span> Width/Diameter <span style="color:blue">*</span></label>
          <input type="number" step="any" class="form-control" id="size4" name="size[]" placeholder="Size: Width/Diameter" value="" max="9999999999" required>
        </div>
          <div class="col-2">
            <label for="Thick">Thick</label>
            <input type="number" step="any" class="form-control" id="thick4" name="thick[]" placeholder="Thick" value="" max="9999999999">
          </div>
          <div class="col-2">
            <label for="Length">Length <span style="color:blue">*</span></label>
            <input type="number" step="any" class="form-control" id="length4" name="length[]" placeholder="Length" value="" max="9999999999" required>
          </div>
            <div class="col-2">
              <label for="Job Number">Job Number</label>
              <input type="text" class="form-control" id="job_number4" name="job_number[]" placeholder="Job Number" maxlength="50" value="">
            </div>
              <div class="col-2">
                <label for="Description">Description</label>
                <input type="text" class="form-control" id="description4" name="description[]" placeholder="Description" maxlength="90" value="">
              </div>
                <div class="col-3">
                  <div class="form-check">
                  <br>  
                  <input class="form-check-input" id="repeating_part4" name="repeating_part[]" value="Y" type="checkbox">
                  <label class="form-check-label">Check if repeating part number. (part to be added to verified part list)</label>
                </div>
                </div>
                <div class="col-1">
                  <label for="verified">Verified?</label>
                  <input style="color: blue;" class="form-control" type="text" id="verified4" name="verified[]" value="" readonly>
                </div>
                <div class="col-2"> 
                  <hr style="visibility:hidden;" />
                  <button type="button" id="enable5" class="delete btn btn-primary">Add Row</button>
                  <button type="button" id="disable4" class="delete btn btn-danger">Delete Row</button>
                </div>
              </div>
              <br> 
            </div>
    <div id="row5">
  <div class="row">
   <div class="col-2">
      <label for="Quantity">Quantity <span style="color:red">*</span></label>
      <input type="number" class="form-control" id="quantity5" name="quantity[]" placeholder="Quantity" min="1" max="9999999999" required>
    </div>
      <div class="col-3">
        <label for="Part Number">Part Number <span style="color:red">*</span></label>
        <input type="text" class="form-control" id="part_number5" name="part_number[]" placeholder="Part Number" list="verifiedparts" value="" maxlength="40" required>
        <datalist id="verifiedparts">
           <?php array_map(function ($part, $seqno) {
          echo '<option data-value="'.$seqno.'" value="'.trim($part).'"></option>';
        }, $parts, $seqnos);
         ?>
          </datalist>
          <input type="text" name="seqno[]" id="seqno5" onkeyup="GetDetail5(this.value)">
      </div>
        <div class="col-2">
          <label style="font-size: 14px;" for="Size: Width/Diameter"><span style="font-size: 16px;">Size:</span> Width/Diameter <span style="color:blue">*</span></label>
          <input type="number" step="any" class="form-control" id="size5" name="size[]" placeholder="Size: Width/Diameter" value="" max="9999999999" required>
        </div>
          <div class="col-2">
            <label for="Thick">Thick</label>
            <input type="number" step="any" class="form-control" id="thick5" name="thick[]" placeholder="Thick" value="" max="9999999999">
          </div>
          <div class="col-2">
            <label for="Length">Length <span style="color:blue">*</span></label>
            <input type="number" step="any" class="form-control" id="length5" name="length[]" placeholder="Length" value="" max="9999999999" required>
          </div>
            <div class="col-2">
              <label for="Job Number">Job Number</label>
              <input type="text" class="form-control" id="job_number5" name="job_number[]" placeholder="Job Number" maxlength="50" value="">
            </div>
              <div class="col-2">
                <label for="Description">Description</label>
                <input type="text" class="form-control" id="description5" name="description[]" placeholder="Description" maxlength="90" value="">
              </div>
                <div class="col-3">
                  <div class="form-check">
                  <br>  
                  <input class="form-check-input" id="repeating_part5" name="repeating_part[]" value="Y" type="checkbox">
                  <label class="form-check-label">Check if repeating part number. (part to be added to verified part list)</label>
                </div>
                </div>
                <div class="col-1">
                  <label for="verified">Verified?</label>
                  <input style="color: blue;" class="form-control" type="text" id="verified5" name="verified[]" value="" readonly>
                </div>
                <div class="col-2"> 
                  <hr style="visibility:hidden;" />
                  <button type="button" id="enable6" class="delete btn btn-primary">Add Row</button>
                  <button type="button" id="disable5" class="delete btn btn-danger">Delete Row</button>
                </div>
              </div>
              <br> 
            </div>
    <div id="row6">
  <div class="row">
   <div class="col-2">
      <label for="Quantity">Quantity <span style="color:red">*</span></label>
      <input type="number" class="form-control" id="quantity6" name="quantity[]" placeholder="Quantity" min="1" max="9999999999" required>
    </div>
      <div class="col-3">
        <label for="Part Number">Part Number <span style="color:red">*</span></label>
        <input type="text" class="form-control" id="part_number6" name="part_number[]" placeholder="Part Number" list="verifiedparts" value="" maxlength="40" required>
        <datalist id="verifiedparts">
           <?php array_map(function ($part, $seqno) {
          echo '<option data-value="'.$seqno.'" value="'.trim($part).'"></option>';
        }, $parts, $seqnos);
         ?>
          </datalist>
          <input type="text" name="seqno[]" id="seqno6" onkeyup="GetDetail6(this.value)">
      </div>
        <div class="col-2">
          <label style="font-size: 14px;" for="Size: Width/Diameter"><span style="font-size: 16px;">Size:</span> Width/Diameter <span style="color:blue">*</span></label>
          <input type="number" step="any" class="form-control" id="size6" name="size[]" placeholder="Size: Width/Diameter" value="" max="9999999999" required>
        </div>
          <div class="col-2">
            <label for="Thick">Thick</label>
            <input type="number" step="any" class="form-control" id="thick6" name="thick[]" placeholder="Thick" value="" max="9999999999">
          </div>
          <div class="col-2">
            <label for="Length">Length <span style="color:blue">*</span></label>
            <input type="number" step="any" class="form-control" id="length6" name="length[]" placeholder="Length" value="" max="9999999999" required>
          </div>
            <div class="col-2">
              <label for="Job Number">Job Number</label>
              <input type="text" class="form-control" id="job_number6" name="job_number[]" placeholder="Job Number" maxlength="50" value="">
            </div>
              <div class="col-2">
                <label for="Description">Description</label>
                <input type="text" class="form-control" id="description6" name="description[]" placeholder="Description" maxlength="90" value="">
              </div>
                <div class="col-3">
                  <div class="form-check">
                  <br>  
                  <input class="form-check-input" id="repeating_part6" name="repeating_part[]" value="Y" type="checkbox">
                  <label class="form-check-label">Check if repeating part number. (part to be added to verified part list)</label>
                </div>
                </div>
                <div class="col-1">
                  <label for="verified">Verified?</label>
                  <input style="color: blue;" class="form-control" type="text" id="verified6" name="verified[]" value="" readonly>
                </div>
                <div class="col-2"> 
                  <hr style="visibility:hidden;" />
                  <button type="button" id="enable7" class="delete btn btn-primary">Add Row</button>
                  <button type="button" id="disable6" class="delete btn btn-danger">Delete Row</button>
                </div>
              </div>
              <br> 
            </div> 
    <div id="row7">
  <div class="row">
   <div class="col-2">
      <label for="Quantity">Quantity <span style="color:red">*</span></label>
      <input type="number" class="form-control" id="quantity7" name="quantity[]" placeholder="Quantity" min="1" max="9999999999" required>
    </div>
      <div class="col-3">
        <label for="Part Number">Part Number <span style="color:red">*</span></label>
        <input type="text" class="form-control" id="part_number7" name="part_number[]" placeholder="Part Number" list="verifiedparts" value="" maxlength="40" required>
        <datalist id="verifiedparts">
           <?php array_map(function ($part, $seqno) {
          echo '<option data-value="'.$seqno.'" value="'.trim($part).'"></option>';
        }, $parts, $seqnos);
         ?>
          </datalist>
          <input type="text" name="seqno[]" id="seqno7" onkeyup="GetDetail7(this.value)">
      </div>
        <div class="col-2">
          <label style="font-size: 14px;" for="Size: Width/Diameter"><span style="font-size: 16px;">Size:</span> Width/Diameter <span style="color:blue">*</span></label>
          <input type="number" step="any" class="form-control" id="size7" name="size[]" placeholder="Size: Width/Diameter" value="" max="9999999999" required>
        </div>
          <div class="col-2">
            <label for="Thick">Thick</label>
            <input type="number" step="any" class="form-control" id="thick7" name="thick[]" placeholder="Thick" value="" max="9999999999">
          </div>
          <div class="col-2">
            <label for="Length">Length <span style="color:blue">*</span></label>
            <input type="number" step="any" class="form-control" id="length7" name="length[]" placeholder="Length" value="" max="9999999999" required>
          </div>
            <div class="col-2">
              <label for="Job Number">Job Number</label>
              <input type="text" class="form-control" id="job_number7" name="job_number[]" placeholder="Job Number" maxlength="50" value="">
            </div>
              <div class="col-2">
                <label for="Description">Description</label>
                <input type="text" class="form-control" id="description7" name="description[]" placeholder="Description" maxlength="90" value="">
              </div>
                <div class="col-3">
                  <div class="form-check">
                  <br>  
                  <input class="form-check-input" id="repeating_part7" name="repeating_part[]" value="Y" type="checkbox">
                  <label class="form-check-label">Check if repeating part number. (part to be added to verified part list)</label>
                </div>
                </div>
                <div class="col-1">
                  <label for="verified">Verified?</label>
                  <input style="color: blue;" class="form-control" type="text" id="verified7" name="verified[]" value="" readonly>
                </div>
                <div class="col-2"> 
                  <hr style="visibility:hidden;" />
                  <button type="button" id="enable8" class="delete btn btn-primary">Add Row</button>
                  <button type="button" id="disable7" class="delete btn btn-danger">Delete Row</button>
                </div>
              </div>
              <br> 
            </div>
    <div id="row8">
  <div class="row">
   <div class="col-2">
      <label for="Quantity">Quantity <span style="color:red">*</span></label>
      <input type="number" class="form-control" id="quantity8" name="quantity[]" placeholder="Quantity" min="1" max="9999999999" required>
    </div>
      <div class="col-3">
        <label for="Part Number">Part Number <span style="color:red">*</span></label>
        <input type="text" class="form-control" id="part_number8" name="part_number[]" placeholder="Part Number" list="verifiedparts" value="" maxlength="40" required>
        <datalist id="verifiedparts">
           <?php array_map(function ($part, $seqno) {
          echo '<option data-value="'.$seqno.'" value="'.trim($part).'"></option>';
        }, $parts, $seqnos);
         ?>
          </datalist>
          <input type="text" name="seqno[]" id="seqno8" onkeyup="GetDetail8(this.value)">
      </div>
        <div class="col-2">
          <label style="font-size: 14px;" for="Size: Width/Diameter"><span style="font-size: 16px;">Size:</span> Width/Diameter <span style="color:blue">*</span></label>
          <input type="number" step="any" class="form-control" id="size8" name="size[]" placeholder="Size: Width/Diameter" value="" max="9999999999" required>
        </div>
          <div class="col-2">
            <label for="Thick">Thick</label>
            <input type="number" step="any" class="form-control" id="thick8" name="thick[]" placeholder="Thick" value="" max="9999999999">
          </div>
          <div class="col-2">
            <label for="Length">Length <span style="color:blue">*</span></label>
            <input type="number" step="any" class="form-control" id="length8" name="length[]" placeholder="Length" value="" max="9999999999" required>
          </div>
            <div class="col-2">
              <label for="Job Number">Job Number</label>
              <input type="text" class="form-control" id="job_number8" name="job_number[]" placeholder="Job Number" maxlength="50" value="">
            </div>
              <div class="col-2">
                <label for="Description">Description</label>
                <input type="text" class="form-control" id="description8" name="description[]" placeholder="Description" maxlength="90" value="">
              </div>
                <div class="col-3">
                  <div class="form-check">
                  <br>  
                  <input class="form-check-input" id="repeating_part8" name="repeating_part[]" value="Y" type="checkbox">
                  <label class="form-check-label">Check if repeating part number. (part to be added to verified part list)</label>
                </div>
                </div>
                <div class="col-1">
                  <label for="verified">Verified?</label>
                  <input style="color: blue;" class="form-control" type="text" id="verified8" name="verified[]" value="" readonly>
                </div>
                <div class="col-2"> 
                  <hr style="visibility:hidden;" />
                  <button type="button" id="enable9" class="delete btn btn-primary">Add Row</button>
                  <button type="button" id="disable8" class="delete btn btn-danger">Delete Row</button>
                </div>
              </div>
              <br> 
            </div>
    <div id="row9">
  <div class="row">
   <div class="col-2">
      <label for="Quantity">Quantity <span style="color:red">*</span></label>
      <input type="number" class="form-control" id="quantity9" name="quantity[]" placeholder="Quantity" min="1" max="9999999999" required>
    </div>
      <div class="col-3">
        <label for="Part Number">Part Number <span style="color:red">*</span></label>
        <input type="text" class="form-control" id="part_number9" name="part_number[]" placeholder="Part Number" list="verifiedparts" value="" maxlength="40" required>
        <datalist id="verifiedparts">
           <?php array_map(function ($part, $seqno) {
          echo '<option data-value="'.$seqno.'" value="'.trim($part).'"></option>';
        }, $parts, $seqnos);
         ?>
          </datalist>
          <input type="text" name="seqno[]" id="seqno9" onkeyup="GetDetail9(this.value)">
      </div>
        <div class="col-2">
          <label style="font-size: 14px;" for="Size: Width/Diameter"><span style="font-size: 16px;">Size:</span> Width/Diameter <span style="color:blue">*</span></label>
          <input type="number" step="any" class="form-control" id="size9" name="size[]" placeholder="Size: Width/Diameter" value="" max="9999999999" required>
        </div>
          <div class="col-2">
            <label for="Thick">Thick</label>
            <input type="number" step="any" class="form-control" id="thick9" name="thick[]" placeholder="Thick" value="" max="9999999999">
          </div>
          <div class="col-2">
            <label for="Length">Length <span style="color:blue">*</span></label>
            <input type="number" step="any" class="form-control" id="length9" name="length[]" placeholder="Length" value="" max="9999999999" required>
          </div>
            <div class="col-2">
              <label for="Job Number">Job Number</label>
              <input type="text" class="form-control" id="job_number9" name="job_number[]" placeholder="Job Number" maxlength="50" value="">
            </div>
              <div class="col-2">
                <label for="Description">Description</label>
                <input type="text" class="form-control" id="description9" name="description[]" placeholder="Description" maxlength="90" value="">
              </div>
                <div class="col-3">
                  <div class="form-check">
                  <br>  
                  <input class="form-check-input" id="repeating_part9" name="repeating_part[]" value="Y" type="checkbox">
                  <label class="form-check-label">Check if repeating part number. (part to be added to verified part list)</label>
                </div>
                </div>
                <div class="col-1">
                  <label for="verified">Verified?</label>
                  <input style="color: blue;" class="form-control" type="text" id="verified9" name="verified[]" value="" readonly>
                </div>
                <div class="col-2"> 
                  <hr style="visibility:hidden;" />
                  <button type="button" id="enable10" class="delete btn btn-primary">Add Row</button>
                  <button type="button" id="disable9" class="delete btn btn-danger">Delete Row</button>
                </div>
              </div>
              <br> 
            </div>
<div id="row10">
  <div class="row">
   <div class="col-2">
      <label for="Quantity">Quantity <span style="color:red">*</span></label>
      <input type="number" class="form-control" id="quantity10" name="quantity[]" placeholder="Quantity" min="1" max="9999999999" required>
    </div>
      <div class="col-3">
        <label for="Part Number">Part Number <span style="color:red">*</span></label>
        <input type="text" class="form-control" id="part_number10" name="part_number[]" placeholder="Part Number" list="verifiedparts" value="" maxlength="40" required>
        <datalist id="verifiedparts">
           <?php array_map(function ($part, $seqno) {
          echo '<option data-value="'.$seqno.'" value="'.trim($part).'"></option>';
        }, $parts, $seqnos);
         ?>
          </datalist>
          <input type="text" name="seqno[]" id="seqno10" onkeyup="GetDetail10(this.value)">
      </div>
        <div class="col-2">
          <label style="font-size: 14px;" for="Size: Width/Diameter"><span style="font-size: 16px;">Size:</span> Width/Diameter <span style="color:blue">*</span></label>
          <input type="number" step="any" class="form-control" id="size10" name="size[]" placeholder="Size: Width/Diameter" value="" max="9999999999" required>
        </div>
          <div class="col-2">
            <label for="Thick">Thick</label>
            <input type="number" step="any" class="form-control" id="thick10" name="thick[]" placeholder="Thick" value="" max="9999999999">
          </div>
          <div class="col-2">
            <label for="Length">Length <span style="color:blue">*</span></label>
            <input type="number" step="any" class="form-control" id="length10" name="length[]" placeholder="Length" value="" max="9999999999" required>
          </div>
            <div class="col-2">
              <label for="Job Number">Job Number</label>
              <input type="text" class="form-control" id="job_number10" name="job_number[]" placeholder="Job Number" maxlength="50" value="">
            </div>
              <div class="col-2">
                <label for="Description">Description</label>
                <input type="text" class="form-control" id="description10" name="description[]" placeholder="Description" maxlength="90" value="">
              </div>
                <div class="col-3">
                  <div class="form-check">
                  <br>  
                  <input class="form-check-input" id="repeating_part10" name="repeating_part[]" value="Y" type="checkbox">
                  <label class="form-check-label">Check if repeating part number. (part to be added to verified part list)</label>
                </div>
                </div>
                <div class="col-1">
                  <label for="verified">Verified?</label>
                  <input style="color: blue;" class="form-control" type="text" id="verified10" name="verified[]" value="" readonly>
                </div>
                <div class="col-2"> 
                  <hr style="visibility:hidden;" />
                  <button type="button" id="enable11" class="delete btn btn-primary">Add Row</button>
                  <button type="button" id="disable10" class="delete btn btn-danger">Delete Row</button>
                </div>
              </div>
              <br> 
            </div> 
<div id="row11">
  <div class="row">
   <div class="col-2">
      <label for="Quantity">Quantity <span style="color:red">*</span></label>
      <input type="number" class="form-control" id="quantity11" name="quantity[]" placeholder="Quantity" min="1" max="9999999999" required>
    </div>
      <div class="col-3">
        <label for="Part Number">Part Number <span style="color:red">*</span></label>
        <input type="text" class="form-control" id="part_number11" name="part_number[]" placeholder="Part Number" list="verifiedparts" value="" maxlength="40" required>
        <datalist id="verifiedparts">
           <?php array_map(function ($part, $seqno) {
          echo '<option data-value="'.$seqno.'" value="'.trim($part).'"></option>';
        }, $parts, $seqnos);
         ?>
          </datalist>
          <input type="text" name="seqno[]" id="seqno11" onkeyup="GetDetail11(this.value)">
      </div>
        <div class="col-2">
          <label style="font-size: 14px;" for="Size: Width/Diameter"><span style="font-size: 16px;">Size:</span> Width/Diameter <span style="color:blue">*</span></label>
          <input type="number" step="any" class="form-control" id="size11" name="size[]" placeholder="Size: Width/Diameter" value="" max="9999999999" required>
        </div>
          <div class="col-2">
            <label for="Thick">Thick</label>
            <input type="number" step="any" class="form-control" id="thick11" name="thick[]" placeholder="Thick" value="" max="9999999999">
          </div>
          <div class="col-2">
            <label for="Length">Length <span style="color:blue">*</span></label>
            <input type="number" step="any" class="form-control" id="length11" name="length[]" placeholder="Length" value="" max="9999999999" required>
          </div>
            <div class="col-2">
              <label for="Job Number">Job Number</label>
              <input type="text" class="form-control" id="job_number11" name="job_number[]" placeholder="Job Number" maxlength="50" value="">
            </div>
              <div class="col-2">
                <label for="Description">Description</label>
                <input type="text" class="form-control" id="description11" name="description[]" placeholder="Description" maxlength="90" value="">
              </div>
                <div class="col-3">
                  <div class="form-check">
                  <br>  
                  <input class="form-check-input" id="repeating_part11" name="repeating_part[]" value="Y" type="checkbox">
                  <label class="form-check-label">Check if repeating part number. (part to be added to verified part list)</label>
                </div>
                </div>
                <div class="col-1">
                  <label for="verified">Verified?</label>
                  <input style="color: blue;" class="form-control" type="text" id="verified11" name="verified[]" value="" readonly>
                </div>
                <div class="col-2"> 
                  <hr style="visibility:hidden;" />
                  <button type="button" id="enable12" class="delete btn btn-primary">Add Row</button>
                  <button type="button" id="disable11" class="delete btn btn-danger">Delete Row</button>
                </div>
              </div>
              <br> 
            </div>
<div id="row12">
  <div class="row">
   <div class="col-2">
      <label for="Quantity">Quantity <span style="color:red">*</span></label>
      <input type="number" class="form-control" id="quantity12" name="quantity[]" placeholder="Quantity" min="1" max="9999999999" required>
    </div>
      <div class="col-3">
        <label for="Part Number">Part Number <span style="color:red">*</span></label>
        <input type="text" class="form-control" id="part_number12" name="part_number[]" placeholder="Part Number" list="verifiedparts" value="" maxlength="40" required>
        <datalist id="verifiedparts">
           <?php array_map(function ($part, $seqno) {
          echo '<option data-value="'.$seqno.'" value="'.trim($part).'"></option>';
        }, $parts, $seqnos);
         ?>
          </datalist>
          <input type="text" name="seqno[]" id="seqno12" onkeyup="GetDetail12(this.value)">
      </div>
        <div class="col-2">
          <label style="font-size: 14px;" for="Size: Width/Diameter"><span style="font-size: 16px;">Size:</span> Width/Diameter <span style="color:blue">*</span></label>
          <input type="number" step="any" class="form-control" id="size12" name="size[]" placeholder="Size: Width/Diameter" value="" max="9999999999" required>
        </div>
          <div class="col-2">
            <label for="Thick">Thick</label>
            <input type="number" step="any" class="form-control" id="thick12" name="thick[]" placeholder="Thick" value="" max="9999999999">
          </div>
          <div class="col-2">
            <label for="Length">Length <span style="color:blue">*</span></label>
            <input type="number" step="any" class="form-control" id="length12" name="length[]" placeholder="Length" value="" max="9999999999" required>
          </div>
            <div class="col-2">
              <label for="Job Number">Job Number</label>
              <input type="text" class="form-control" id="job_number12" name="job_number[]" placeholder="Job Number" maxlength="50" value="">
            </div>
              <div class="col-2">
                <label for="Description">Description</label>
                <input type="text" class="form-control" id="description12" name="description[]" placeholder="Description" maxlength="90" value="">
              </div>
                <div class="col-3">
                  <div class="form-check">
                  <br>  
                  <input class="form-check-input" id="repeating_part12" name="repeating_part[]" value="Y" type="checkbox">
                  <label class="form-check-label">Check if repeating part number. (part to be added to verified part list)</label>
                </div>
                </div>
                <div class="col-1">
                  <label for="verified">Verified?</label>
                  <input style="color: blue;" class="form-control" type="text" id="verified12" name="verified[]" value="" readonly>
                </div>
                <div class="col-2"> 
                  <hr style="visibility:hidden;" />
                  <button type="button" id="enable13" class="delete btn btn-primary">Add Row</button>
                  <button type="button" id="disable12" class="delete btn btn-danger">Delete Row</button>
                </div>
              </div>
              <br> 
            </div>  
<div id="row13">
  <div class="row">
   <div class="col-2">
      <label for="Quantity">Quantity <span style="color:red">*</span></label>
      <input type="number" class="form-control" id="quantity13" name="quantity[]" placeholder="Quantity" min="1" max="9999999999" required>
    </div>
      <div class="col-3">
        <label for="Part Number">Part Number <span style="color:red">*</span></label>
        <input type="text" class="form-control" id="part_number13" name="part_number[]" placeholder="Part Number" list="verifiedparts" value="" maxlength="40" required>
        <datalist id="verifiedparts">
           <?php array_map(function ($part, $seqno) {
          echo '<option data-value="'.$seqno.'" value="'.trim($part).'"></option>';
        }, $parts, $seqnos);
         ?>
          </datalist>
          <input type="text" name="seqno[]" id="seqno13" onkeyup="GetDetail13(this.value)">
      </div>
        <div class="col-2">
          <label style="font-size: 14px;" for="Size: Width/Diameter"><span style="font-size: 16px;">Size:</span> Width/Diameter <span style="color:blue">*</span></label>
          <input type="number" step="any" class="form-control" id="size13" name="size[]" placeholder="Size: Width/Diameter" value="" max="9999999999" required>
        </div>
          <div class="col-2">
            <label for="Thick">Thick</label>
            <input type="number" step="any" class="form-control" id="thick13" name="thick[]" placeholder="Thick" value="" max="9999999999">
          </div>
          <div class="col-2">
            <label for="Length">Length <span style="color:blue">*</span></label>
            <input type="number" step="any" class="form-control" id="length13" name="length[]" placeholder="Length" value="" max="9999999999" required>
          </div>
            <div class="col-2">
              <label for="Job Number">Job Number</label>
              <input type="text" class="form-control" id="job_number13" name="job_number[]" placeholder="Job Number" maxlength="50" value="">
            </div>
              <div class="col-2">
                <label for="Description">Description</label>
                <input type="text" class="form-control" id="description13" name="description[]" placeholder="Description" maxlength="90" value="">
              </div>
                <div class="col-3">
                  <div class="form-check">
                  <br>  
                  <input class="form-check-input" id="repeating_part13" name="repeating_part[]" value="Y" type="checkbox">
                  <label class="form-check-label">Check if repeating part number. (part to be added to verified part list)</label>
                </div>
                </div>
                <div class="col-1">
                  <label for="verified">Verified?</label>
                  <input style="color: blue;" class="form-control" type="text" id="verified13" name="verified[]" value="" readonly>
                </div>
                <div class="col-2"> 
                  <hr style="visibility:hidden;" />
                  <button type="button" id="enable14" class="delete btn btn-primary">Add Row</button>
                  <button type="button" id="disable13" class="delete btn btn-danger">Delete Row</button>
                </div>
              </div>
              <br> 
            </div>
<div id="row14">
  <div class="row">
   <div class="col-2">
      <label for="Quantity">Quantity <span style="color:red">*</span></label>
      <input type="number" class="form-control" id="quantity14" name="quantity[]" placeholder="Quantity" min="1" max="9999999999" required>
    </div>
      <div class="col-3">
        <label for="Part Number">Part Number <span style="color:red">*</span></label>
        <input type="text" class="form-control" id="part_number14" name="part_number[]" placeholder="Part Number" list="verifiedparts" value="" maxlength="40" required>
        <datalist id="verifiedparts">
           <?php array_map(function ($part, $seqno) {
          echo '<option data-value="'.$seqno.'" value="'.trim($part).'"></option>';
        }, $parts, $seqnos);
         ?>
          </datalist>
          <input type="text" name="seqno[]" id="seqno14" onkeyup="GetDetail14(this.value)">
      </div>
        <div class="col-2">
          <label style="font-size: 14px;" for="Size: Width/Diameter"><span style="font-size: 16px;">Size:</span> Width/Diameter <span style="color:blue">*</span></label>
          <input type="number" step="any" class="form-control" id="size14" name="size[]" placeholder="Size: Width/Diameter" value="" max="9999999999" required>
        </div>
          <div class="col-2">
            <label for="Thick">Thick</label>
            <input type="number" step="any" class="form-control" id="thick14" name="thick[]" placeholder="Thick" value="" max="9999999999">
          </div>
          <div class="col-2">
            <label for="Length">Length <span style="color:blue">*</span></label>
            <input type="number" step="any" class="form-control" id="length14" name="length[]" placeholder="Length" value="" max="9999999999" required>
          </div>
            <div class="col-2">
              <label for="Job Number">Job Number</label>
              <input type="text" class="form-control" id="job_number14" name="job_number[]" placeholder="Job Number" maxlength="50" value="">
            </div>
              <div class="col-2">
                <label for="Description">Description</label>
                <input type="text" class="form-control" id="description14" name="description[]" placeholder="Description" maxlength="90" value="">
              </div>
                <div class="col-3">
                  <div class="form-check">
                  <br>  
                  <input class="form-check-input" id="repeating_part14" name="repeating_part[]" value="Y" type="checkbox">
                  <label class="form-check-label">Check if repeating part number. (part to be added to verified part list)</label>
                </div>
                </div>
                <div class="col-1">
                  <label for="verified">Verified?</label>
                  <input style="color: blue;" class="form-control" type="text" id="verified14" name="verified[]" value="" readonly>
                </div>
                <div class="col-2"> 
                  <hr style="visibility:hidden;" />
                  <button type="button" id="enable15" class="delete btn btn-primary">Add Row</button>
                  <button type="button" id="disable14" class="delete btn btn-danger">Delete Row</button>
                </div>
              </div>
              <br> 
            </div>
<div id="row15">
  <div class="row">
   <div class="col-2">
      <label for="Quantity">Quantity <span style="color:red">*</span></label>
      <input type="number" class="form-control" id="quantity15" name="quantity[]" placeholder="Quantity" min="1" max="9999999999" required>
    </div>
      <div class="col-3">
        <label for="Part Number">Part Number <span style="color:red">*</span></label>
        <input type="text" class="form-control" id="part_number15" name="part_number[]" placeholder="Part Number" list="verifiedparts" value="" maxlength="40" required>
        <datalist id="verifiedparts">
           <?php array_map(function ($part, $seqno) {
          echo '<option data-value="'.$seqno.'" value="'.trim($part).'"></option>';
        }, $parts, $seqnos);
         ?>
          </datalist>
          <input type="text" name="seqno[]" id="seqno15" onkeyup="GetDetail15(this.value)">
      </div>
        <div class="col-2">
          <label style="font-size: 14px;" for="Size: Width/Diameter"><span style="font-size: 16px;">Size:</span> Width/Diameter <span style="color:blue">*</span></label>
          <input type="number" step="any" class="form-control" id="size15" name="size[]" placeholder="Size: Width/Diameter" value="" max="9999999999" required>
        </div>
          <div class="col-2">
            <label for="Thick">Thick</label>
            <input type="number" step="any" class="form-control" id="thick15" name="thick[]" placeholder="Thick" value="" max="9999999999">
          </div>
          <div class="col-2">
            <label for="Length">Length <span style="color:blue">*</span></label>
            <input type="number" step="any" class="form-control" id="length15" name="length[]" placeholder="Length" value="" max="9999999999" required>
          </div>
            <div class="col-2">
              <label for="Job Number">Job Number</label>
              <input type="text" class="form-control" id="job_number15" name="job_number[]" placeholder="Job Number" maxlength="50" value="">
            </div>
              <div class="col-2">
                <label for="Description">Description</label>
                <input type="text" class="form-control" id="description15" name="description[]" placeholder="Description" maxlength="90" value="">
              </div>
                <div class="col-3">
                  <div class="form-check">
                  <br>  
                  <input class="form-check-input" id="repeating_part15" name="repeating_part[]" value="Y" type="checkbox">
                  <label class="form-check-label">Check if repeating part number. (part to be added to verified part list)</label>
                </div>
                </div>
                <div class="col-1">
                  <label for="verified">Verified?</label>
                  <input style="color: blue;" class="form-control" type="text" id="verified15" name="verified[]" value="" readonly>
                </div>
                <div class="col-2"> 
                  <hr style="visibility:hidden;" />
                  <button type="button" id="enable16" class="delete btn btn-primary">Add Row</button>
                  <button type="button" id="disable15" class="delete btn btn-danger">Delete Row</button>
                </div>
              </div>
              <br> 
            </div>
<div id="row16">
  <div class="row">
   <div class="col-2">
      <label for="Quantity">Quantity <span style="color:red">*</span></label>
      <input type="number" class="form-control" id="quantity16" name="quantity[]" placeholder="Quantity" min="1" max="9999999999" required>
    </div>
      <div class="col-3">
        <label for="Part Number">Part Number <span style="color:red">*</span></label>
        <input type="text" class="form-control" id="part_number16" name="part_number[]" placeholder="Part Number" list="verifiedparts" value="" maxlength="40" required>
        <datalist id="verifiedparts">
           <?php array_map(function ($part, $seqno) {
          echo '<option data-value="'.$seqno.'" value="'.trim($part).'"></option>';
        }, $parts, $seqnos);
         ?>
          </datalist>
          <input type="text" name="seqno[]" id="seqno16" onkeyup="GetDetail16(this.value)">
      </div>
        <div class="col-2">
          <label style="font-size: 14px;" for="Size: Width/Diameter"><span style="font-size: 16px;">Size:</span> Width/Diameter <span style="color:blue">*</span></label>
          <input type="number" step="any" class="form-control" id="size16" name="size[]" placeholder="Size: Width/Diameter" value="" max="9999999999" required>
        </div>
          <div class="col-2">
            <label for="Thick">Thick</label>
            <input type="number" step="any" class="form-control" id="thick16" name="thick[]" placeholder="Thick" value="" max="9999999999">
          </div>
          <div class="col-2">
            <label for="Length">Length <span style="color:blue">*</span></label>
            <input type="number" step="any" class="form-control" id="length16" name="length[]" placeholder="Length" value="" max="9999999999" required>
          </div>
            <div class="col-2">
              <label for="Job Number">Job Number</label>
              <input type="text" class="form-control" id="job_number16" name="job_number[]" placeholder="Job Number" maxlength="50" value="">
            </div>
              <div class="col-2">
                <label for="Description">Description</label>
                <input type="text" class="form-control" id="description16" name="description[]" placeholder="Description" maxlength="90" value="">
              </div>
                <div class="col-3">
                  <div class="form-check">
                  <br>  
                  <input class="form-check-input" id="repeating_part16" name="repeating_part[]" value="Y" type="checkbox">
                  <label class="form-check-label">Check if repeating part number. (part to be added to verified part list)</label>
                </div>
                </div>
                <div class="col-1">
                  <label for="verified">Verified?</label>
                  <input style="color: blue;" class="form-control" type="text" id="verified16" name="verified[]" value="" readonly>
                </div>
                <div class="col-2"> 
                  <hr style="visibility:hidden;" />
                  <button type="button" id="enable17" class="delete btn btn-primary">Add Row</button>
                  <button type="button" id="disable16" class="delete btn btn-danger">Delete Row</button>
                </div>
              </div>
              <br> 
            </div>
<div id="row17">
  <div class="row">
   <div class="col-2">
      <label for="Quantity">Quantity <span style="color:red">*</span></label>
      <input type="number" class="form-control" id="quantity17" name="quantity[]" placeholder="Quantity" min="1" max="9999999999" required>
    </div>
      <div class="col-3">
        <label for="Part Number">Part Number <span style="color:red">*</span></label>
        <input type="text" class="form-control" id="part_number17" name="part_number[]" placeholder="Part Number" list="verifiedparts" value="" maxlength="40" required>
        <datalist id="verifiedparts">
           <?php array_map(function ($part, $seqno) {
          echo '<option data-value="'.$seqno.'" value="'.trim($part).'"></option>';
        }, $parts, $seqnos);
         ?>
          </datalist>
          <input type="text" name="seqno[]" id="seqno17" onkeyup="GetDetail17(this.value)">
      </div>
        <div class="col-2">
          <label style="font-size: 14px;" for="Size: Width/Diameter"><span style="font-size: 16px;">Size:</span> Width/Diameter <span style="color:blue">*</span></label>
          <input type="number" step="any" class="form-control" id="size17" name="size[]" placeholder="Size: Width/Diameter" value="" max="9999999999" required>
        </div>
          <div class="col-2">
            <label for="Thick">Thick</label>
            <input type="number" step="any" class="form-control" id="thick17" name="thick[]" placeholder="Thick" value="" max="9999999999">
          </div>
          <div class="col-2">
            <label for="Length">Length <span style="color:blue">*</span></label>
            <input type="number" step="any" class="form-control" id="length17" name="length[]" placeholder="Length" value="" max="9999999999" required>
          </div>
            <div class="col-2">
              <label for="Job Number">Job Number</label>
              <input type="text" class="form-control" id="job_number17" name="job_number[]" placeholder="Job Number" maxlength="50" value="">
            </div>
              <div class="col-2">
                <label for="Description">Description</label>
                <input type="text" class="form-control" id="description17" name="description[]" placeholder="Description" maxlength="90" value="">
              </div>
                <div class="col-3">
                  <div class="form-check">
                  <br>  
                  <input class="form-check-input" id="repeating_part17" name="repeating_part[]" value="Y" type="checkbox">
                  <label class="form-check-label">Check if repeating part number. (part to be added to verified part list)</label>
                </div>
                </div>
                <div class="col-1">
                  <label for="verified">Verified?</label>
                  <input style="color: blue;" class="form-control" type="text" id="verified17" name="verified[]" value="" readonly>
                </div>
                <div class="col-2"> 
                  <hr style="visibility:hidden;" />
                  <button type="button" id="enable18" class="delete btn btn-primary">Add Row</button>
                  <button type="button" id="disable17" class="delete btn btn-danger">Delete Row</button>
                </div>
              </div>
              <br> 
            </div>
<div id="row18">
  <div class="row">
   <div class="col-2">
      <label for="Quantity">Quantity <span style="color:red">*</span></label>
      <input type="number" class="form-control" id="quantity18" name="quantity[]" placeholder="Quantity" min="1" max="9999999999" required>
    </div>
      <div class="col-3">
        <label for="Part Number">Part Number <span style="color:red">*</span></label>
        <input type="text" class="form-control" id="part_number18" name="part_number[]" placeholder="Part Number" list="verifiedparts" value="" maxlength="40" required>
        <datalist id="verifiedparts">
           <?php array_map(function ($part, $seqno) {
          echo '<option data-value="'.$seqno.'" value="'.trim($part).'"></option>';
        }, $parts, $seqnos);
         ?>
          </datalist>
          <input type="text" name="seqno[]" id="seqno18" onkeyup="GetDetail18(this.value)">
      </div>
        <div class="col-2">
          <label style="font-size: 14px;" for="Size: Width/Diameter"><span style="font-size: 16px;">Size:</span> Width/Diameter <span style="color:blue">*</span></label>
          <input type="number" step="any" class="form-control" id="size18" name="size[]" placeholder="Size: Width/Diameter" value="" max="9999999999" required>
        </div>
          <div class="col-2">
            <label for="Thick">Thick</label>
            <input type="number" step="any" class="form-control" id="thick18" name="thick[]" placeholder="Thick" value="" max="9999999999">
          </div>
          <div class="col-2">
            <label for="Length">Length <span style="color:blue">*</span></label>
            <input type="number" step="any" class="form-control" id="length18" name="length[]" placeholder="Length" value="" max="9999999999" required>
          </div>
            <div class="col-2">
              <label for="Job Number">Job Number</label>
              <input type="text" class="form-control" id="job_number18" name="job_number[]" placeholder="Job Number" maxlength="50" value="">
            </div>
              <div class="col-2">
                <label for="Description">Description</label>
                <input type="text" class="form-control" id="description18" name="description[]" placeholder="Description" maxlength="90" value="">
              </div>
                <div class="col-3">
                  <div class="form-check">
                  <br>  
                  <input class="form-check-input" id="repeating_part18" name="repeating_part[]" value="Y" type="checkbox">
                  <label class="form-check-label">Check if repeating part number. (part to be added to verified part list)</label>
                </div>
                </div>
                <div class="col-1">
                  <label for="verified">Verified?</label>
                  <input style="color: blue;" class="form-control" type="text" id="verified18" name="verified[]" value="" readonly>
                </div>
                <div class="col-2"> 
                  <hr style="visibility:hidden;" />
                  <button type="button" id="enable19" class="delete btn btn-primary">Add Row</button>
                  <button type="button" id="disable18" class="delete btn btn-danger">Delete Row</button>
                </div>
              </div>
              <br> 
            </div>
<div id="row19">
  <div class="row">
   <div class="col-2">
      <label for="Quantity">Quantity <span style="color:red">*</span></label>
      <input type="number" class="form-control" id="quantity19" name="quantity[]" placeholder="Quantity" min="1" max="9999999999" required>
    </div>
      <div class="col-3">
        <label for="Part Number">Part Number <span style="color:red">*</span></label>
        <input type="text" class="form-control" id="part_number19" name="part_number[]" placeholder="Part Number" list="verifiedparts" value="" maxlength="40" required>
        <datalist id="verifiedparts">
           <?php array_map(function ($part, $seqno) {
          echo '<option data-value="'.$seqno.'" value="'.trim($part).'"></option>';
        }, $parts, $seqnos);
         ?>
          </datalist>
          <input type="text" name="seqno[]" id="seqno19" onkeyup="GetDetail19(this.value)">
      </div>
        <div class="col-2">
          <label style="font-size: 14px;" for="Size: Width/Diameter"><span style="font-size: 16px;">Size:</span> Width/Diameter <span style="color:blue">*</span></label>
          <input type="number" step="any" class="form-control" id="size19" name="size[]" placeholder="Size: Width/Diameter" value="" max="9999999999" required>
        </div>
          <div class="col-2">
            <label for="Thick">Thick</label>
            <input type="number" step="any" class="form-control" id="thick19" name="thick[]" placeholder="Thick" value="" max="9999999999">
          </div>
          <div class="col-2">
            <label for="Length">Length <span style="color:blue">*</span></label>
            <input type="number" step="any" class="form-control" id="length19" name="length[]" placeholder="Length" value="" max="9999999999" required>
          </div>
            <div class="col-2">
              <label for="Job Number">Job Number</label>
              <input type="text" class="form-control" id="job_number19" name="job_number[]" placeholder="Job Number" maxlength="50" value="">
            </div>
              <div class="col-2">
                <label for="Description">Description</label>
                <input type="text" class="form-control" id="description19" name="description[]" placeholder="Description" maxlength="90" value="">
              </div>
                <div class="col-3">
                  <div class="form-check">
                  <br>  
                  <input class="form-check-input" id="repeating_part19" name="repeating_part[]" value="Y" type="checkbox">
                  <label class="form-check-label">Check if repeating part number. (part to be added to verified part list)</label>
                </div>
                </div>
                <div class="col-1">
                  <label for="verified">Verified?</label>
                  <input style="color: blue;" class="form-control" type="text" id="verified19" name="verified[]" value="" readonly>
                </div>
                <div class="col-2"> 
                  <hr style="visibility:hidden;" />
                  <button type="button" id="enable20" class="delete btn btn-primary">Add Row</button>
                  <button type="button" id="disable19" class="delete btn btn-danger">Delete Row</button>
                </div>
              </div>
              <br> 
            </div> 
<div id="row20">
  <div class="row">
   <div class="col-2">
      <label for="Quantity">Quantity <span style="color:red">*</span></label>
      <input type="number" class="form-control" id="quantity20" name="quantity[]" placeholder="Quantity" min="1" max="9999999999" required>
    </div>
      <div class="col-3">
        <label for="Part Number">Part Number <span style="color:red">*</span></label>
        <input type="text" class="form-control" id="part_number20" name="part_number[]" placeholder="Part Number" list="verifiedparts" value="" maxlength="40" required>
        <datalist id="verifiedparts">
           <?php array_map(function ($part, $seqno) {
          echo '<option data-value="'.$seqno.'" value="'.trim($part).'"></option>';
        }, $parts, $seqnos);
         ?>
          </datalist>
          <input type="text" name="seqno[]" id="seqno20" onkeyup="GetDetail20(this.value)">
      </div>
        <div class="col-2">
          <label style="font-size: 14px;" for="Size: Width/Diameter"><span style="font-size: 16px;">Size:</span> Width/Diameter <span style="color:blue">*</span></label>
          <input type="number" step="any" class="form-control" id="size20" name="size[]" placeholder="Size: Width/Diameter" value="" max="9999999999" required>
        </div>
          <div class="col-2">
            <label for="Thick">Thick</label>
            <input type="number" step="any" class="form-control" id="thick20" name="thick[]" placeholder="Thick" value="" max="9999999999">
          </div>
          <div class="col-2">
            <label for="Length">Length <span style="color:blue">*</span></label>
            <input type="number" step="any" class="form-control" id="length20" name="length[]" placeholder="Length" value="" max="9999999999" required>
          </div>
            <div class="col-2">
              <label for="Job Number">Job Number</label>
              <input type="text" class="form-control" id="job_number20" name="job_number[]" placeholder="Job Number" maxlength="50" value="">
            </div>
              <div class="col-2">
                <label for="Description">Description</label>
                <input type="text" class="form-control" id="description20" name="description[]" placeholder="Description" maxlength="90" value="">
              </div>
                <div class="col-3">
                  <div class="form-check">
                  <br>  
                  <input class="form-check-input" id="repeating_part20" name="repeating_part[]" value="Y" type="checkbox">
                  <label class="form-check-label">Check if repeating part number. (part to be added to verified part list)</label>
                </div>
                </div>
                <div class="col-1">
                  <label for="verified">Verified?</label>
                  <input style="color: blue;" class="form-control" type="text" id="verified20" name="verified[]" value="" readonly>
                </div>
                <div class="col-2"> 
                  <hr style="visibility:hidden;" />
                  <button type="button" id="enable21" class="delete btn btn-primary">Add Row</button>
                  <button type="button" id="disable20" class="delete btn btn-danger">Delete Row</button>
                </div>
              </div>
              <br> 
            </div>
<div id="row21">
  <div class="row">
   <div class="col-2">
      <label for="Quantity">Quantity <span style="color:red">*</span></label>
      <input type="number" class="form-control" id="quantity21" name="quantity[]" placeholder="Quantity" min="1" max="9999999999" required>
    </div>
      <div class="col-3">
        <label for="Part Number">Part Number <span style="color:red">*</span></label>
        <input type="text" class="form-control" id="part_number21" name="part_number[]" placeholder="Part Number" list="verifiedparts" value="" maxlength="40" required>
        <datalist id="verifiedparts">
           <?php array_map(function ($part, $seqno) {
          echo '<option data-value="'.$seqno.'" value="'.trim($part).'"></option>';
        }, $parts, $seqnos);
         ?>
          </datalist>
          <input type="text" name="seqno[]" id="seqno21" onkeyup="GetDetail21(this.value)">
      </div>
        <div class="col-2">
          <label style="font-size: 14px;" for="Size: Width/Diameter"><span style="font-size: 16px;">Size:</span> Width/Diameter <span style="color:blue">*</span></label>
          <input type="number" step="any" class="form-control" id="size21" name="size[]" placeholder="Size: Width/Diameter" value="" max="9999999999" required>
        </div>
          <div class="col-2">
            <label for="Thick">Thick</label>
            <input type="number" step="any" class="form-control" id="thick21" name="thick[]" placeholder="Thick" value="" max="9999999999">
          </div>
          <div class="col-2">
            <label for="Length">Length <span style="color:blue">*</span></label>
            <input type="number" step="any" class="form-control" id="length21" name="length[]" placeholder="Length" value="" max="9999999999" required>
          </div>
            <div class="col-2">
              <label for="Job Number">Job Number</label>
              <input type="text" class="form-control" id="job_number21" name="job_number[]" placeholder="Job Number" maxlength="50" value="">
            </div>
              <div class="col-2">
                <label for="Description">Description</label>
                <input type="text" class="form-control" id="description21" name="description[]" placeholder="Description" maxlength="90" value="">
              </div>
                <div class="col-3">
                  <div class="form-check">
                  <br>  
                  <input class="form-check-input" id="repeating_part21" name="repeating_part[]" value="Y" type="checkbox">
                  <label class="form-check-label">Check if repeating part number. (part to be added to verified part list)</label>
                </div>
                </div>
                <div class="col-1">
                  <label for="verified">Verified?</label>
                  <input style="color: blue;" class="form-control" type="text" id="verified21" name="verified[]" value="" readonly>
                </div>
                <div class="col-2"> 
                  <hr style="visibility:hidden;" />
                  <button type="button" id="enable22" class="delete btn btn-primary">Add Row</button>
                  <button type="button" id="disable21" class="delete btn btn-danger">Delete Row</button>
                </div>
              </div>
              <br> 
            </div>
<div id="row22">
  <div class="row">
   <div class="col-2">
      <label for="Quantity">Quantity <span style="color:red">*</span></label>
      <input type="number" class="form-control" id="quantity22" name="quantity[]" placeholder="Quantity" min="1" max="9999999999" required>
    </div>
      <div class="col-3">
        <label for="Part Number">Part Number <span style="color:red">*</span></label>
        <input type="text" class="form-control" id="part_number22" name="part_number[]" placeholder="Part Number" list="verifiedparts" value="" maxlength="40" required>
        <datalist id="verifiedparts">
           <?php array_map(function ($part, $seqno) {
          echo '<option data-value="'.$seqno.'" value="'.trim($part).'"></option>';
        }, $parts, $seqnos);
         ?>
          </datalist>
          <input type="text" name="seqno[]" id="seqno22" onkeyup="GetDetail22(this.value)">
      </div>
        <div class="col-2">
          <label style="font-size: 14px;" for="Size: Width/Diameter"><span style="font-size: 16px;">Size:</span> Width/Diameter <span style="color:blue">*</span></label>
          <input type="number" step="any" class="form-control" id="size22" name="size[]" placeholder="Size: Width/Diameter" value="" max="9999999999" required>
        </div>
          <div class="col-2">
            <label for="Thick">Thick</label>
            <input type="number" step="any" class="form-control" id="thick22" name="thick[]" placeholder="Thick" value="" max="9999999999">
          </div>
          <div class="col-2">
            <label for="Length">Length <span style="color:blue">*</span></label>
            <input type="number" step="any" class="form-control" id="length22" name="length[]" placeholder="Length" value="" max="9999999999" required>
          </div>
            <div class="col-2">
              <label for="Job Number">Job Number</label>
              <input type="text" class="form-control" id="job_number22" name="job_number[]" placeholder="Job Number" maxlength="50" value="">
            </div>
              <div class="col-2">
                <label for="Description">Description</label>
                <input type="text" class="form-control" id="description22" name="description[]" placeholder="Description" maxlength="90" value="">
              </div>
                <div class="col-3">
                  <div class="form-check">
                  <br>  
                  <input class="form-check-input" id="repeating_part22" name="repeating_part[]" value="Y" type="checkbox">
                  <label class="form-check-label">Check if repeating part number. (part to be added to verified part list)</label>
                </div>
                </div>
                <div class="col-1">
                  <label for="verified">Verified?</label>
                  <input style="color: blue;" class="form-control" type="text" id="verified22" name="verified[]" value="" readonly>
                </div>
                <div class="col-2"> 
                  <hr style="visibility:hidden;" />
                  <button type="button" id="enable23" class="delete btn btn-primary">Add Row</button>
                  <button type="button" id="disable22" class="delete btn btn-danger">Delete Row</button>
                </div>
              </div>
              <br> 
            </div>
<div id="row23">
  <div class="row">
   <div class="col-2">
      <label for="Quantity">Quantity <span style="color:red">*</span></label>
      <input type="number" class="form-control" id="quantity23" name="quantity[]" placeholder="Quantity" min="1" max="9999999999" required>
    </div>
      <div class="col-3">
        <label for="Part Number">Part Number <span style="color:red">*</span></label>
        <input type="text" class="form-control" id="part_number23" name="part_number[]" placeholder="Part Number" list="verifiedparts" value="" maxlength="40" required>
        <datalist id="verifiedparts">
           <?php array_map(function ($part, $seqno) {
          echo '<option data-value="'.$seqno.'" value="'.trim($part).'"></option>';
        }, $parts, $seqnos);
         ?>
          </datalist>
          <input type="text" name="seqno[]" id="seqno23" onkeyup="GetDetail23(this.value)">
      </div>
        <div class="col-2">
          <label style="font-size: 14px;" for="Size: Width/Diameter"><span style="font-size: 16px;">Size:</span> Width/Diameter <span style="color:blue">*</span></label>
          <input type="number" step="any" class="form-control" id="size23" name="size[]" placeholder="Size: Width/Diameter" value="" max="9999999999" required>
        </div>
          <div class="col-2">
            <label for="Thick">Thick</label>
            <input type="number" step="any" class="form-control" id="thick23" name="thick[]" placeholder="Thick" value="" max="9999999999">
          </div>
          <div class="col-2">
            <label for="Length">Length <span style="color:blue">*</span></label>
            <input type="number" step="any" class="form-control" id="length23" name="length[]" placeholder="Length" value="" max="9999999999" required>
          </div>
            <div class="col-2">
              <label for="Job Number">Job Number</label>
              <input type="text" class="form-control" id="job_number23" name="job_number[]" placeholder="Job Number" maxlength="50" value="">
            </div>
              <div class="col-2">
                <label for="Description">Description</label>
                <input type="text" class="form-control" id="description23" name="description[]" placeholder="Description" maxlength="90" value="">
              </div>
                <div class="col-3">
                  <div class="form-check">
                  <br>  
                  <input class="form-check-input" id="repeating_part23" name="repeating_part[]" value="Y" type="checkbox">
                  <label class="form-check-label">Check if repeating part number. (part to be added to verified part list)</label>
                </div>
                </div>
                <div class="col-1">
                  <label for="verified">Verified?</label>
                  <input style="color: blue;" class="form-control" type="text" id="verified23" name="verified[]" value="" readonly>
                </div>
                <div class="col-2"> 
                  <hr style="visibility:hidden;" />
                  <button type="button" id="enable24" class="delete btn btn-primary">Add Row</button>
                  <button type="button" id="disable23" class="delete btn btn-danger">Delete Row</button>
                </div>
              </div>
              <br> 
            </div>
<div id="row24">
  <div class="row">
   <div class="col-2">
      <label for="Quantity">Quantity <span style="color:red">*</span></label>
      <input type="number" class="form-control" id="quantity24" name="quantity[]" placeholder="Quantity" min="1" max="9999999999" required>
    </div>
      <div class="col-3">
        <label for="Part Number">Part Number <span style="color:red">*</span></label>
        <input type="text" class="form-control" id="part_number24" name="part_number[]" placeholder="Part Number" list="verifiedparts" value="" maxlength="40" required>
        <datalist id="verifiedparts">
           <?php array_map(function ($part, $seqno) {
          echo '<option data-value="'.$seqno.'" value="'.trim($part).'"></option>';
        }, $parts, $seqnos);
         ?>
          </datalist>
          <input type="text" name="seqno[]" id="seqno24" onkeyup="GetDetail24(this.value)">
      </div>
        <div class="col-2">
          <label style="font-size: 14px;" for="Size: Width/Diameter"><span style="font-size: 16px;">Size:</span> Width/Diameter <span style="color:blue">*</span></label>
          <input type="number" step="any" class="form-control" id="size24" name="size[]" placeholder="Size: Width/Diameter" value="" max="9999999999" required>
        </div>
          <div class="col-2">
            <label for="Thick">Thick</label>
            <input type="number" step="any" class="form-control" id="thick24" name="thick[]" placeholder="Thick" value="" max="9999999999">
          </div>
          <div class="col-2">
            <label for="Length">Length <span style="color:blue">*</span></label>
            <input type="number" step="any" class="form-control" id="length24" name="length[]" placeholder="Length" value="" max="9999999999" required>
          </div>
            <div class="col-2">
              <label for="Job Number">Job Number</label>
              <input type="text" class="form-control" id="job_number24" name="job_number[]" placeholder="Job Number" maxlength="50" value="">
            </div>
              <div class="col-2">
                <label for="Description">Description</label>
                <input type="text" class="form-control" id="description24" name="description[]" placeholder="Description" maxlength="90" value="">
              </div>
                <div class="col-3">
                  <div class="form-check">
                  <br>  
                  <input class="form-check-input" id="repeating_part24" name="repeating_part[]" value="Y" type="checkbox">
                  <label class="form-check-label">Check if repeating part number. (part to be added to verified part list)</label>
                </div>
                </div>
                <div class="col-1">
                  <label for="verified">Verified?</label>
                  <input style="color: blue;" class="form-control" type="text" id="verified24" name="verified[]" value="" readonly>
                </div>
                <div class="col-2"> 
                  <hr style="visibility:hidden;" />
                  <button type="button" id="enable25" class="delete btn btn-primary">Add Row</button>
                  <button type="button" id="disable24" class="delete btn btn-danger">Delete Row</button>
                </div>
              </div>
              <br> 
            </div>
<div id="row25">
  <div class="row">
   <div class="col-2">
      <label for="Quantity">Quantity <span style="color:red">*</span></label>
      <input type="number" class="form-control" id="quantity25" name="quantity[]" placeholder="Quantity" min="1" max="9999999999" required>
    </div>
      <div class="col-3">
        <label for="Part Number">Part Number <span style="color:red">*</span></label>
        <input type="text" class="form-control" id="part_number25" name="part_number[]" placeholder="Part Number" list="verifiedparts" value="" maxlength="40" required>
        <datalist id="verifiedparts">
           <?php array_map(function ($part, $seqno) {
          echo '<option data-value="'.$seqno.'" value="'.trim($part).'"></option>';
        }, $parts, $seqnos);
         ?>
          </datalist>
          <input type="text" name="seqno[]" id="seqno25" onkeyup="GetDetail25(this.value)">
      </div>
        <div class="col-2">
          <label style="font-size: 14px;" for="Size: Width/Diameter"><span style="font-size: 16px;">Size:</span> Width/Diameter <span style="color:blue">*</span></label>
          <input type="number" step="any" class="form-control" id="size25" name="size[]" placeholder="Size: Width/Diameter" value="" max="9999999999" required>
        </div>
          <div class="col-2">
            <label for="Thick">Thick</label>
            <input type="number" step="any" class="form-control" id="thick25" name="thick[]" placeholder="Thick" value="" max="9999999999">
          </div>
          <div class="col-2">
            <label for="Length">Length <span style="color:blue">*</span></label>
            <input type="number" step="any" class="form-control" id="length25" name="length[]" placeholder="Length" value="" max="9999999999" required>
          </div>
            <div class="col-2">
              <label for="Job Number">Job Number</label>
              <input type="text" class="form-control" id="job_number25" name="job_number[]" placeholder="Job Number" maxlength="50" value="">
            </div>
              <div class="col-2">
                <label for="Description">Description</label>
                <input type="text" class="form-control" id="description25" name="description[]" placeholder="Description" maxlength="90" value="">
              </div>
                <div class="col-3">
                  <div class="form-check">
                  <br>  
                  <input class="form-check-input" id="repeating_part25" name="repeating_part[]" value="Y" type="checkbox">
                  <label class="form-check-label">Check if repeating part number. (part to be added to verified part list)</label>
                </div>
                </div>
                <div class="col-1">
                  <label for="verified">Verified?</label>
                  <input style="color: blue;" class="form-control" type="text" id="verified25" name="verified[]" value="" readonly>
                </div>
                <div class="col-2"> 
                  <hr style="visibility:hidden;" />
                  <button type="button" id="enable26" class="delete btn btn-primary">Add Row</button>
                  <button type="button" id="disable25" class="delete btn btn-danger">Delete Row</button>
                </div>
              </div>
              <br> 
            </div>
<div id="row26">
  <div class="row">
   <div class="col-2">
      <label for="Quantity">Quantity <span style="color:red">*</span></label>
      <input type="number" class="form-control" id="quantity26" name="quantity[]" placeholder="Quantity" min="1" max="9999999999" required>
    </div>
      <div class="col-3">
        <label for="Part Number">Part Number <span style="color:red">*</span></label>
        <input type="text" class="form-control" id="part_number26" name="part_number[]" placeholder="Part Number" list="verifiedparts" value="" maxlength="40" required>
        <datalist id="verifiedparts">
           <?php array_map(function ($part, $seqno) {
          echo '<option data-value="'.$seqno.'" value="'.trim($part).'"></option>';
        }, $parts, $seqnos);
         ?>
          </datalist>
          <input type="text" name="seqno[]" id="seqno26" onkeyup="GetDetail26(this.value)">
      </div>
        <div class="col-2">
          <label style="font-size: 14px;" for="Size: Width/Diameter"><span style="font-size: 16px;">Size:</span> Width/Diameter <span style="color:blue">*</span></label>
          <input type="number" step="any" class="form-control" id="size26" name="size[]" placeholder="Size: Width/Diameter" value="" max="9999999999" required>
        </div>
          <div class="col-2">
            <label for="Thick">Thick</label>
            <input type="number" step="any" class="form-control" id="thick26" name="thick[]" placeholder="Thick" value="" max="9999999999">
          </div>
          <div class="col-2">
            <label for="Length">Length <span style="color:blue">*</span></label>
            <input type="number" step="any" class="form-control" id="length26" name="length[]" placeholder="Length" value="" max="9999999999" required>
          </div>
            <div class="col-2">
              <label for="Job Number">Job Number</label>
              <input type="text" class="form-control" id="job_number26" name="job_number[]" placeholder="Job Number" maxlength="50" value="">
            </div>
              <div class="col-2">
                <label for="Description">Description</label>
                <input type="text" class="form-control" id="description26" name="description[]" placeholder="Description" maxlength="90" value="">
              </div>
                <div class="col-3">
                  <div class="form-check">
                  <br>  
                  <input class="form-check-input" id="repeating_part26" name="repeating_part[]" value="Y" type="checkbox">
                  <label class="form-check-label">Check if repeating part number. (part to be added to verified part list)</label>
                </div>
                </div>
                <div class="col-1">
                  <label for="verified">Verified?</label>
                  <input style="color: blue;" class="form-control" type="text" id="verified26" name="verified[]" value="" readonly>
                </div>
                <div class="col-2"> 
                  <hr style="visibility:hidden;" />
                  <button type="button" id="enable27" class="delete btn btn-primary">Add Row</button>
                  <button type="button" id="disable26" class="delete btn btn-danger">Delete Row</button>
                </div>
              </div>
              <br> 
            </div>
<div id="row27">
  <div class="row">
   <div class="col-2">
      <label for="Quantity">Quantity <span style="color:red">*</span></label>
      <input type="number" class="form-control" id="quantity27" name="quantity[]" placeholder="Quantity" min="1" max="9999999999" required>
    </div>
      <div class="col-3">
        <label for="Part Number">Part Number <span style="color:red">*</span></label>
        <input type="text" class="form-control" id="part_number27" name="part_number[]" placeholder="Part Number" list="verifiedparts" value="" maxlength="40" required>
        <datalist id="verifiedparts">
           <?php array_map(function ($part, $seqno) {
          echo '<option data-value="'.$seqno.'" value="'.trim($part).'"></option>';
        }, $parts, $seqnos);
         ?>
          </datalist>
          <input type="text" name="seqno[]" id="seqno27" onkeyup="GetDetail27(this.value)">
      </div>
        <div class="col-2">
          <label style="font-size: 14px;" for="Size: Width/Diameter"><span style="font-size: 16px;">Size:</span> Width/Diameter <span style="color:blue">*</span></label>
          <input type="number" step="any" class="form-control" id="size27" name="size[]" placeholder="Size: Width/Diameter" value="" max="9999999999" required>
        </div>
          <div class="col-2">
            <label for="Thick">Thick</label>
            <input type="number" step="any" class="form-control" id="thick27" name="thick[]" placeholder="Thick" value="" max="9999999999">
          </div>
          <div class="col-2">
            <label for="Length">Length <span style="color:blue">*</span></label>
            <input type="number" step="any" class="form-control" id="length27" name="length[]" placeholder="Length" value="" max="9999999999" required>
          </div>
            <div class="col-2">
              <label for="Job Number">Job Number</label>
              <input type="text" class="form-control" id="job_number27" name="job_number[]" placeholder="Job Number" maxlength="50" value="">
            </div>
              <div class="col-2">
                <label for="Description">Description</label>
                <input type="text" class="form-control" id="description27" name="description[]" placeholder="Description" maxlength="90" value="">
              </div>
                <div class="col-3">
                  <div class="form-check">
                  <br>  
                  <input class="form-check-input" id="repeating_part27" name="repeating_part[]" value="Y" type="checkbox">
                  <label class="form-check-label">Check if repeating part number. (part to be added to verified part list)</label>
                </div>
                </div>
                <div class="col-1">
                  <label for="verified">Verified?</label>
                  <input style="color: blue;" class="form-control" type="text" id="verified27" name="verified[]" value="" readonly>
                </div>
                <div class="col-2"> 
                  <hr style="visibility:hidden;" />
                  <button type="button" id="enable28" class="delete btn btn-primary">Add Row</button>
                  <button type="button" id="disable27" class="delete btn btn-danger">Delete Row</button>
                </div>
              </div>
              <br> 
            </div>
<div id="row28">
  <div class="row">
   <div class="col-2">
      <label for="Quantity">Quantity <span style="color:red">*</span></label>
      <input type="number" class="form-control" id="quantity28" name="quantity[]" placeholder="Quantity" min="1" max="9999999999" required>
    </div>
      <div class="col-3">
        <label for="Part Number">Part Number <span style="color:red">*</span></label>
        <input type="text" class="form-control" id="part_number28" name="part_number[]" placeholder="Part Number" list="verifiedparts" value="" maxlength="40" required>
        <datalist id="verifiedparts">
           <?php array_map(function ($part, $seqno) {
          echo '<option data-value="'.$seqno.'" value="'.trim($part).'"></option>';
        }, $parts, $seqnos);
         ?>
          </datalist>
          <input type="text" name="seqno[]" id="seqno28" onkeyup="GetDetail28(this.value)">
      </div>
        <div class="col-2">
          <label style="font-size: 14px;" for="Size: Width/Diameter"><span style="font-size: 16px;">Size:</span> Width/Diameter <span style="color:blue">*</span></label>
          <input type="number" step="any" class="form-control" id="size28" name="size[]" placeholder="Size: Width/Diameter" value="" max="9999999999" required>
        </div>
          <div class="col-2">
            <label for="Thick">Thick</label>
            <input type="number" step="any" class="form-control" id="thick28" name="thick[]" placeholder="Thick" value="" max="9999999999">
          </div>
          <div class="col-2">
            <label for="Length">Length <span style="color:blue">*</span></label>
            <input type="number" step="any" class="form-control" id="length28" name="length[]" placeholder="Length" value="" max="9999999999" required>
          </div>
            <div class="col-2">
              <label for="Job Number">Job Number</label>
              <input type="text" class="form-control" id="job_number28" name="job_number[]" placeholder="Job Number" maxlength="50" value="">
            </div>
              <div class="col-2">
                <label for="Description">Description</label>
                <input type="text" class="form-control" id="description28" name="description[]" placeholder="Description" maxlength="90" value="">
              </div>
                <div class="col-3">
                  <div class="form-check">
                  <br>  
                  <input class="form-check-input" id="repeating_part28" name="repeating_part[]" value="Y" type="checkbox">
                  <label class="form-check-label">Check if repeating part number. (part to be added to verified part list)</label>
                </div>
                </div>
                <div class="col-1">
                  <label for="verified">Verified?</label>
                  <input style="color: blue;" class="form-control" type="text" id="verified28" name="verified[]" value="" readonly>
                </div>
                <div class="col-2"> 
                  <hr style="visibility:hidden;" />
                  <button type="button" id="enable29" class="delete btn btn-primary">Add Row</button>
                  <button type="button" id="disable28" class="delete btn btn-danger">Delete Row</button>
                </div>
              </div>
              <br> 
            </div>
<div id="row29">
  <div class="row">
   <div class="col-2">
      <label for="Quantity">Quantity <span style="color:red">*</span></label>
      <input type="number" class="form-control" id="quantity29" name="quantity[]" placeholder="Quantity" min="1" max="9999999999" required>
    </div>
      <div class="col-3">
        <label for="Part Number">Part Number <span style="color:red">*</span></label>
        <input type="text" class="form-control" id="part_number29" name="part_number[]" placeholder="Part Number" list="verifiedparts" value="" maxlength="40" required>
        <datalist id="verifiedparts">
           <?php array_map(function ($part, $seqno) {
          echo '<option data-value="'.$seqno.'" value="'.trim($part).'"></option>';
        }, $parts, $seqnos);
         ?>
          </datalist>
          <input type="text" name="seqno[]" id="seqno29" onkeyup="GetDetail29(this.value)">
      </div>
        <div class="col-2">
          <label style="font-size: 14px;" for="Size: Width/Diameter"><span style="font-size: 16px;">Size:</span> Width/Diameter <span style="color:blue">*</span></label>
          <input type="number" step="any" class="form-control" id="size29" name="size[]" placeholder="Size: Width/Diameter" value="" max="9999999999" required>
        </div>
          <div class="col-2">
            <label for="Thick">Thick</label>
            <input type="number" step="any" class="form-control" id="thick29" name="thick[]" placeholder="Thick" value="" max="9999999999">
          </div>
          <div class="col-2">
            <label for="Length">Length <span style="color:blue">*</span></label>
            <input type="number" step="any" class="form-control" id="length29" name="length[]" placeholder="Length" value="" max="9999999999" required>
          </div>
            <div class="col-2">
              <label for="Job Number">Job Number</label>
              <input type="text" class="form-control" id="job_number29" name="job_number[]" placeholder="Job Number" maxlength="50" value="">
            </div>
              <div class="col-2">
                <label for="Description">Description</label>
                <input type="text" class="form-control" id="description29" name="description[]" placeholder="Description" maxlength="90" value="">
              </div>
                <div class="col-3">
                  <div class="form-check">
                  <br>  
                  <input class="form-check-input" id="repeating_part29" name="repeating_part[]" value="Y" type="checkbox">
                  <label class="form-check-label">Check if repeating part number. (part to be added to verified part list)</label>
                </div>
                </div>
                <div class="col-1">
                  <label for="verified">Verified?</label>
                  <input style="color: blue;" class="form-control" type="text" id="verified29" name="verified[]" value="" readonly>
                </div>
                <div class="col-2"> 
                  <hr style="visibility:hidden;" />
                  <button type="button" id="enable30" class="delete btn btn-primary">Add Row</button>
                  <button type="button" id="disable29" class="delete btn btn-danger">Delete Row</button>
                </div>
              </div>
              <br> 
            </div>                                                                                                                                                                                                                                         
  <div id="row30">
  <div class="row">
   <div class="col-2">
      <label for="Quantity">Quantity <span style="color:red">*</span></label>
      <input type="number" class="form-control" id="quantity30" name="quantity[]" placeholder="Quantity" min="1" max="9999999999" required>
    </div>
      <div class="col-3">
        <label for="Part Number">Part Number <span style="color:red">*</span></label>
        <input type="text" class="form-control" id="part_number30" name="part_number[]" placeholder="Part Number" list="verifiedparts" value="" maxlength="40" required>
        <datalist id="verifiedparts">
           <?php array_map(function ($part, $seqno) {
          echo '<option data-value="'.$seqno.'" value="'.trim($part).'"></option>';
        }, $parts, $seqnos);
         ?>
          </datalist>
          <input type="text" name="seqno[]" id="seqno30" onkeyup="GetDetail30(this.value)">
      </div>
        <div class="col-2">
          <label style="font-size: 14px;" for="Size: Width/Diameter"><span style="font-size: 16px;">Size:</span> Width/Diameter <span style="color:blue">*</span></label>
          <input type="number" step="any" class="form-control" id="size30" name="size[]" placeholder="Size: Width/Diameter" value="" max="9999999999" required>
        </div>
          <div class="col-2">
            <label for="Thick">Thick</label>
            <input type="number" step="any" class="form-control" id="thick30" name="thick[]" placeholder="Thick" value="" max="9999999999">
          </div>
          <div class="col-2">
            <label for="Length">Length <span style="color:blue">*</span></label>
            <input type="number" step="any" class="form-control" id="length30" name="length[]" placeholder="Length" value="" max="9999999999" required>
          </div>
            <div class="col-2">
              <label for="Job Number">Job Number</label>
              <input type="text" class="form-control" id="job_number30" name="job_number[]" placeholder="Job Number" maxlength="50" value="">
            </div>
              <div class="col-2">
                <label for="Description">Description</label>
                <input type="text" class="form-control" id="description30" name="description[]" placeholder="Description" maxlength="90" value="">
              </div>
                <div class="col-3">
                  <div class="form-check">
                  <br>  
                  <input class="form-check-input" id="repeating_part30" name="repeating_part[]" value="Y" type="checkbox">
                  <label class="form-check-label">Check if repeating part number. (part to be added to verified part list)</label>
                </div>
                </div>
                <div class="col-1">
                  <label for="verified">Verified?</label>
                  <input style="color: blue;" class="form-control" type="text" id="verified30" name="verified[]" value="" readonly>
                </div>
                <div class="col-2"> 
                  <hr style="visibility:hidden;" />
                  <button type="button" id="disable30" class="delete btn btn-danger">Delete Row</button>
                </div>
              </div>
              <br> 
            </div>
            <h4>Heat Treat Process Requirements</h4> 
            <p>All Un-Verified Parts in this Order will Use the Information Below.  This section is required if Non-Verified Parts are listed above.</p>
            <br>
            <div class="row">
            <div class="col-3">
           <label for="Cert">Process <span style="color:red">*</span></label>
              <select class="form-control" id="process" name="process">
                <option value=""></option>
                <?php if (!empty($processes)) {
                array_map(function ($process, $code) {
          echo '<option value="'.$code.'">'.$process.'</option>';
        }, $processes, $codes); }
         ?>
              </select>
          </div>
          </div>
          <div class="row">
          <div class="col-3">
           <label for="Material Type">Material Type <span style="color:red">*</span></label>
           <input type="text" class="form-control" name="material_type" id="material_type" placeholder="Material Type" value="" maxlength="30">
          </div>
           <div class="col-2">
           <label for="Hardness Range">Hardness Range <span style="color:red">*</span></label>
           <input type="text" class="form-control" name="hardness_range" id="hardness_range" placeholder="Hardness Range" value="" maxlength="25">
           <p style="color: red;">Enter N/A if not required</p>  
          </div>
          <div class="col-2">
           <label for="Hardness Scale">Hardness Scale <span style="color:red">*</span></label>
           <input type="text" class="form-control" name="hardness_scale" id="hadrness_scale" placeholder="Hardness Scale" value="" maxlength="25">
           <p style="color: red;">Enter N/A if not required</p>  
          </div>
          </div>
         <div class="row">
          <div class="col-3">
            <label for="Cert">Case Depth</label>
              <select class="form-control" id="case" name="case_depth">
                <option value=""></option>
                <?php if (!empty($cases)) {
                array_map(function ($case, $code2) {
          echo '<option value="'.$code2.'">'.$case.'</option>';
        }, $cases, $codes2); }
         ?>
              </select>
              <p style="color: blue;">Minimum and Maximum are Required if Case Depth is populated</p>
          </div>
           <div class="col-2">
           <label for="Minimum">Minimum</label>
           <input type="number" step="any" class="form-control" name="minimum" id="minimum" placeholder="Minimum" value="" max="9999999999">
          </div>
           <div class="col-2">
           <label for="Maximum">Maximum</label>
           <input type="number" step="any" class="form-control" name="maximum" id="maximum" placeholder="Maximum" value="" max="9999999999">
          </div>
          </div>
           <div class="row">
            <div class="col-2">
             <label for="Straighten">Straighten</label>
              <select class="form-control" id="straighten" name="straighten">
              <option value="N">No</option>
              <option value="Y">Yes</option>
              </select>
              <p style="color: blue;">Maximum is Required if Straighten is Yes</p>
            </div>
             <div class="col-2">
           <label for="Maximum">Maximum</label>
           <input type="number" step="any" class="form-control" name="s_maximum" id="s_maximum" placeholder="Maximum" value="" max="9999999999">
          </div>
          </div>
           <div class="row">
            <div class="col-3">
             <label for="Straighten">Draw Shank</label>
              <select class="form-control" id="draw" name="draw_shank">
              <option value="No">No</option> 
              <option value="Yes">Yes</option>
              <option value="Both Ends">Both Ends</option>
              </select>
              <p style="color: blue;">Hardness, Scale, Length A and Length B may be required depending on Draw Shank value</p> 
            </div>
             <div class="col-2">
           <label for="Maximum">Hardness Range</label>
           <input type="text" class="form-control" name="draw_hrange" id="draw_hrange" placeholder="Hardness Range">
          </div>
          <div class="col-2">
           <label for="Maximum">Hardness Scale</label>
           <input type="text" class="form-control" name="draw_hscale" id="draw_hscale" placeholder="Hardness Scale">
          </div>
          <div class="col-2">
           <label for="Maximum">Length A</label>
           <input type="text" class="form-control" name="draw_lengtha" id="draw_lengtha" placeholder="Length A">
           <p style="color: red;">Enter N/A if not required</p>  
          </div>
          <div class="col-2">
           <label for="Maximum">Length B</label>
           <input type="text" class="form-control" name="draw_lengthb" id="draw_lengthb" placeholder="Length B">
           <p style="color: red;">Enter N/A if not required</p>  
          </div>
          </div>
          <div class="row">
          <div class="col-3">
            <label for="Cert">Special Process</label>
              <select class="form-control" id="special_process" name="special_process">
                <option value=""></option>
                <?php if (!empty($special_processes)) {
                array_map(function ($special_process, $code3) {
          echo '<option value="'.$code3.'">'.$special_process.'</option>';
        }, $special_processes, $codes3); }
         ?>
              </select>
          </div>
        </div>
          <div class="row">
           <div class="col-7">
            <label>Special Instructions</label>
            <textarea class="form-control" rows="5" name="special_instructions" id="special_instructions" placeholder="Special Instructions ..." maxlength="60000"></textarea>
           </div> 
          </div>
          </div>          
        <div class="card-footer">
          <div style="display: flex;">
        <button type="submit" id="submitBtn" name="submit" value="upload" class="btn btn-primary" onClick="return empty()">Submit</button>
        <div style="margin-left: 150px;">
        <a href="../tables/new-order-list"><button type="button" class="btn btn-primary">Cancel</button></a>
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
<script src="../plugins/select2/js/select2.full.min.js"></script>
<script>
  $(function () {
    //Initialize Select2 Elements
    $('.select2').select2()
  })
</script>
<script>
$('#myForm').submit(function() {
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
  $("#row2 *").prop('disabled', true);
  $("#row2 *").prop('hidden', true);
  $("#row3 *").prop('disabled', true);
  $("#row3 *").prop('hidden', true);
  $("#row4 *").prop('disabled', true);
  $("#row4 *").prop('hidden', true);
  $("#row5 *").prop('disabled', true);
  $("#row5 *").prop('hidden', true);
  $("#row6 *").prop('disabled', true);
  $("#row6 *").prop('hidden', true);
  $("#row7 *").prop('disabled', true);
  $("#row7 *").prop('hidden', true);
  $("#row8 *").prop('disabled', true);
  $("#row8 *").prop('hidden', true);
  $("#row9 *").prop('disabled', true);
  $("#row9 *").prop('hidden', true);
  $("#row10 *").prop('disabled', true);
  $("#row10 *").prop('hidden', true);
  $("#row11 *").prop('disabled', true);
  $("#row11 *").prop('hidden', true);
  $("#row12 *").prop('disabled', true);
  $("#row12 *").prop('hidden', true);
  $("#row13 *").prop('disabled', true);
  $("#row13 *").prop('hidden', true);
  $("#row14 *").prop('disabled', true);
  $("#row14 *").prop('hidden', true);
  $("#row15 *").prop('disabled', true);
  $("#row15 *").prop('hidden', true);
  $("#row16 *").prop('disabled', true);
  $("#row16 *").prop('hidden', true);
  $("#row17 *").prop('disabled', true);
  $("#row17 *").prop('hidden', true);
  $("#row18 *").prop('disabled', true);
  $("#row18 *").prop('hidden', true);
  $("#row19 *").prop('disabled', true);
  $("#row19 *").prop('hidden', true);
  $("#row20 *").prop('disabled', true);
  $("#row20 *").prop('hidden', true);
  $("#row21 *").prop('disabled', true);
  $("#row21 *").prop('hidden', true);
  $("#row22 *").prop('disabled', true);
  $("#row22 *").prop('hidden', true);
  $("#row23 *").prop('disabled', true);
  $("#row23 *").prop('hidden', true);
  $("#row24 *").prop('disabled', true);
  $("#row24 *").prop('hidden', true);
  $("#row25 *").prop('disabled', true);
  $("#row25 *").prop('hidden', true);
  $("#row26 *").prop('disabled', true);
  $("#row26 *").prop('hidden', true);
  $("#row27 *").prop('disabled', true);
  $("#row27 *").prop('hidden', true);
  $("#row28 *").prop('disabled', true);
  $("#row28 *").prop('hidden', true);
  $("#row29 *").prop('disabled', true);
  $("#row29 *").prop('hidden', true);
  $("#row30 *").prop('disabled', true);
  $("#row30 *").prop('hidden', true);

  $('#enable2').click(function(){
    $("#row2 *").prop('disabled', false);
    $("#row2 *").prop('hidden', false);
    $("#seqno2").prop('hidden', true);
    $("#verified2").val("No");
});

  $('#enable3').click(function(){
    $("#row3 *").prop('disabled', false);
    $("#row3 *").prop('hidden', false);
    $("#seqno3").prop('hidden', true);
    $("#verified3").val("No");
});

  $('#enable4').click(function(){
    $("#row4 *").prop('disabled', false);
    $("#row4 *").prop('hidden', false);
    $("#seqno4").prop('hidden', true);
    $("#verified4").val("No");
});

  $('#enable5').click(function(){
    $("#row5 *").prop('disabled', false);
    $("#row5 *").prop('hidden', false);
    $("#seqno5").prop('hidden', true);
    $("#verified5").val("No");
});

  $('#enable6').click(function(){
    $("#row6 *").prop('disabled', false);
    $("#row6 *").prop('hidden', false);
    $("#seqno6").prop('hidden', true);
    $("#verified6").val("No");
});

  $('#enable7').click(function(){
    $("#row7 *").prop('disabled', false);
    $("#row7 *").prop('hidden', false);
    $("#seqno7").prop('hidden', true);
    $("#verified7").val("No");
});

  $('#enable8').click(function(){
    $("#row8 *").prop('disabled', false);
    $("#row8 *").prop('hidden', false);
    $("#seqno8").prop('hidden', true);
    $("#verified8").val("No");
});

  $('#enable9').click(function(){
    $("#row9 *").prop('disabled', false);
    $("#row9 *").prop('hidden', false);
    $("#seqno9").prop('hidden', true);
    $("#verified9").val("No");
});

  $('#enable10').click(function(){
    $("#row10 *").prop('disabled', false);
    $("#row10 *").prop('hidden', false);
    $("#seqno10").prop('hidden', true);
    $("#verified10").val("No");
});

  $('#enable11').click(function(){
    $("#row11 *").prop('disabled', false);
    $("#row11 *").prop('hidden', false);
    $("#seqno11").prop('hidden', true);
    $("#verified11").val("No");
});

  $('#enable12').click(function(){
    $("#row12 *").prop('disabled', false);
    $("#row12 *").prop('hidden', false);
    $("#seqno12").prop('hidden', true);
    $("#verified12").val("No");
});

  $('#enable13').click(function(){
    $("#row13 *").prop('disabled', false);
    $("#row13 *").prop('hidden', false);
    $("#seqno13").prop('hidden', true);
    $("#verified13").val("No");
});

  $('#enable14').click(function(){
    $("#row14 *").prop('disabled', false);
    $("#row14 *").prop('hidden', false);
    $("#seqno14").prop('hidden', true);
    $("#verified14").val("No");
});

  $('#enable15').click(function(){
    $("#row15 *").prop('disabled', false);
    $("#row15 *").prop('hidden', false);
    $("#seqno15").prop('hidden', true);
    $("#verified15").val("No");
});

  $('#enable16').click(function(){
    $("#row16 *").prop('disabled', false);
    $("#row16 *").prop('hidden', false);
    $("#seqno16").prop('hidden', true);
    $("#verified16").val("No");
});

  $('#enable17').click(function(){
    $("#row17 *").prop('disabled', false);
    $("#row17 *").prop('hidden', false);
    $("#seqno17").prop('hidden', true);
    $("#verified17").val("No");
});

  $('#enable18').click(function(){
    $("#row18 *").prop('disabled', false);
    $("#row18 *").prop('hidden', false);
    $("#seqno18").prop('hidden', true);
    $("#verified18").val("No");
});

  $('#enable19').click(function(){
    $("#row19 *").prop('disabled', false);
    $("#row19 *").prop('hidden', false);
    $("#seqno19").prop('hidden', true);
    $("#verified19").val("No");
});

  $('#enable20').click(function(){
    $("#row20 *").prop('disabled', false);
    $("#row20 *").prop('hidden', false);
    $("#seqno20").prop('hidden', true);
    $("#verified20").val("No");
});

  $('#enable21').click(function(){
    $("#row21 *").prop('disabled', false);
    $("#row21 *").prop('hidden', false);
    $("#seqno21").prop('hidden', true);
    $("#verified21").val("No");
});

  $('#enable22').click(function(){
    $("#row22 *").prop('disabled', false);
    $("#row22 *").prop('hidden', false);
    $("#seqno22").prop('hidden', true);
    $("#verified22").val("No");
});

  $('#enable23').click(function(){
    $("#row23 *").prop('disabled', false);
    $("#row23 *").prop('hidden', false);
    $("#seqno23").prop('hidden', true);
    $("#verified23").val("No");
});

  $('#enable24').click(function(){
    $("#row24 *").prop('disabled', false);
    $("#row24 *").prop('hidden', false);
    $("#seqno24").prop('hidden', true);
    $("#verified24").val("No");
});

  $('#enable25').click(function(){
    $("#row25 *").prop('disabled', false);
    $("#row25 *").prop('hidden', false);
    $("#seqno25").prop('hidden', true);
    $("#verified25").val("No");
});

  $('#enable26').click(function(){
    $("#row26 *").prop('disabled', false);
    $("#row26 *").prop('hidden', false);
    $("#seqno26").prop('hidden', true);
    $("#verified26").val("No");
});

  $('#enable27').click(function(){
    $("#row27 *").prop('disabled', false);
    $("#row27 *").prop('hidden', false);
    $("#seqno27").prop('hidden', true);
    $("#verified27").val("No");
});

  $('#enable28').click(function(){
    $("#row28 *").prop('disabled', false);
    $("#row28 *").prop('hidden', false);
    $("#seqno28").prop('hidden', true);
    $("#verified28").val("No");
});

 $('#enable29').click(function(){
    $("#row29 *").prop('disabled', false);
    $("#row29 *").prop('hidden', false);
    $("#seqno29").prop('hidden', true);
    $("#verified29").val("No");
});

 $('#enable30').click(function(){
    $("#row30 *").prop('disabled', false);
    $("#row30 *").prop('hidden', false);
    $("#seqno30").prop('hidden', true);
    $("#verified30").val("No");
});


  $('#clear').click(function(){
    $('#row1 * > input:not("#verified")').prop('readonly', false);
    $('#row1 * > input:not("#verified")').val('');
    $("#verified").val("No");             
});


  $('#disable2').click(function(){
    $("#row2 *").prop('disabled', true);
    $("#row2 *").prop('hidden', true);
    $('#row2 * > input:not("#verified2")').prop('readonly', false);
    $('#row2 * > input:not("#verified2")').val('');
    $("#verified2").val("");             
});

  
  $('#disable3').click(function(){
    $("#row3 *").prop('disabled', true);
    $("#row3 *").prop('hidden', true);
    $('#row3 * > input:not("#verified3")').prop('readonly', false);
    $('#row3 * > input:not("#verified3")').val('');
    $("#verified3").val("");
});  

  $('#disable4').click(function(){
    $("#row4 *").prop('disabled', true);
    $("#row4 *").prop('hidden', true);
    $('#row4 * > input:not("#verified4")').prop('readonly', false);
    $('#row4 * > input:not("#verified4")').val('');
    $("#verified4").val("");
});  

  $('#disable5').click(function(){
    $("#row5 *").prop('disabled', true);
    $("#row5 *").prop('hidden', true);
    $('#row5 * > input:not("#verified5")').prop('readonly', false);
    $('#row5 * > input:not("#verified5")').val('');
    $("#verified5").val("");
});  

  $('#disable6').click(function(){
    $("#row6 *").prop('disabled', true);
    $("#row6 *").prop('hidden', true);
    $('#row6 * > input:not("#verified6")').prop('readonly', false);
    $('#row6 * > input:not("#verified6")').val('');
    $("#verified6").val("");
});  

  $('#disable7').click(function(){
    $("#row7 *").prop('disabled', true);
    $("#row7 *").prop('hidden', true);
    $('#row7 * > input:not("#verified7")').prop('readonly', false);
    $('#row7 * > input:not("#verified7")').val('');
    $("#verified7").val("");
});  

  $('#disable8').click(function(){
    $("#row8 *").prop('disabled', true);
    $("#row8 *").prop('hidden', true);
    $('#row8 * > input:not("#verified8")').prop('readonly', false);
    $('#row8 * > input:not("#verified8")').val('');
    $("#verified8").val("");
});  

  $('#disable9').click(function(){
    $("#row9 *").prop('disabled', true);
    $("#row9 *").prop('hidden', true);
    $('#row9 * > input:not("#verified9")').prop('readonly', false);
    $('#row9 * > input:not("#verified9")').val('');
    $("#verified9").val("");
});  

  $('#disable10').click(function(){
    $("#row10 *").prop('disabled', true);
    $("#row10 *").prop('hidden', true);
    $('#row10 * > input:not("#verified10")').prop('readonly', false);
    $('#row10 * > input:not("#verified10")').val('');
    $("#verified10").val("");
});

  $('#disable11').click(function(){
    $("#row11 *").prop('disabled', true);
    $("#row11 *").prop('hidden', true);
    $('#row11 * > input:not("#verified10")').prop('readonly', false);
    $('#row11 * > input:not("#verified10")').val('');
    $("#verified11").val("");
});

  $('#disable12').click(function(){
    $("#row12 *").prop('disabled', true);
    $("#row12 *").prop('hidden', true);
    $('#row12 * > input:not("#verified10")').prop('readonly', false);
    $('#row12 * > input:not("#verified10")').val('');
    $("#verified12").val("");
});

  $('#disable13').click(function(){
    $("#row13 *").prop('disabled', true);
    $("#row13 *").prop('hidden', true);
    $('#row13 * > input:not("#verified10")').prop('readonly', false);
    $('#row13 * > input:not("#verified10")').val('');
    $("#verified13").val("");
});

  $('#disable14').click(function(){
    $("#row14 *").prop('disabled', true);
    $("#row14 *").prop('hidden', true);
    $('#row14 * > input:not("#verified10")').prop('readonly', false);
    $('#row14 * > input:not("#verified10")').val('');
    $("#verified14").val("");
});

  $('#disable15').click(function(){
    $("#row15 *").prop('disabled', true);
    $("#row15 *").prop('hidden', true);
    $('#row15 * > input:not("#verified10")').prop('readonly', false);
    $('#row15 * > input:not("#verified10")').val('');
    $("#verified15").val("");
});

  $('#disable16').click(function(){
    $("#row16 *").prop('disabled', true);
    $("#row16 *").prop('hidden', true);
    $('#row16 * > input:not("#verified10")').prop('readonly', false);
    $('#row16 * > input:not("#verified10")').val('');
    $("#verified16").val("");
});

  $('#disable17').click(function(){
    $("#row17 *").prop('disabled', true);
    $("#row17 *").prop('hidden', true);
    $('#row17 * > input:not("#verified10")').prop('readonly', false);
    $('#row17 * > input:not("#verified10")').val('');
    $("#verified17").val("");
});

  $('#disable18').click(function(){
    $("#row18 *").prop('disabled', true);
    $("#row18 *").prop('hidden', true);
    $('#row18 * > input:not("#verified10")').prop('readonly', false);
    $('#row18 * > input:not("#verified10")').val('');
    $("#verified18").val("");
});

  $('#disable19').click(function(){
    $("#row19 *").prop('disabled', true);
    $("#row19 *").prop('hidden', true);
    $('#row19 * > input:not("#verified10")').prop('readonly', false);
    $('#row19 * > input:not("#verified10")').val('');
    $("#verified19").val("");
});

  $('#disable20').click(function(){
    $("#row20 *").prop('disabled', true);
    $("#row20 *").prop('hidden', true);
    $('#row20 * > input:not("#verified10")').prop('readonly', false);
    $('#row20 * > input:not("#verified10")').val('');
    $("#verified20").val("");
});
 
  $('#disable21').click(function(){
    $("#row21 *").prop('disabled', true);
    $("#row21 *").prop('hidden', true);
    $('#row21 * > input:not("#verified10")').prop('readonly', false);
    $('#row21 * > input:not("#verified10")').val('');
    $("#verified21").val("");
});

  $('#disable22').click(function(){
    $("#row22 *").prop('disabled', true);
    $("#row22 *").prop('hidden', true);
    $('#row22 * > input:not("#verified10")').prop('readonly', false);
    $('#row22 * > input:not("#verified10")').val('');
    $("#verified22").val("");
});

  $('#disable23').click(function(){
    $("#row23 *").prop('disabled', true);
    $("#row23 *").prop('hidden', true);
    $('#row23 * > input:not("#verified10")').prop('readonly', false);
    $('#row23 * > input:not("#verified10")').val('');
    $("#verified23").val("");
});

  $('#disable24').click(function(){
    $("#row24 *").prop('disabled', true);
    $("#row24 *").prop('hidden', true);
    $('#row24 * > input:not("#verified10")').prop('readonly', false);
    $('#row24 * > input:not("#verified10")').val('');
    $("#verified24").val("");
});

  $('#disable25').click(function(){
    $("#row25 *").prop('disabled', true);
    $("#row25 *").prop('hidden', true);
    $('#row25 * > input:not("#verified10")').prop('readonly', false);
    $('#row25 * > input:not("#verified10")').val('');
    $("#verified25").val("");
});

  $('#disable26').click(function(){
    $("#row26 *").prop('disabled', true);
    $("#row26 *").prop('hidden', true);
    $('#row26 * > input:not("#verified10")').prop('readonly', false);
    $('#row26 * > input:not("#verified10")').val('');
    $("#verified26").val("");
});

  $('#disable27').click(function(){
    $("#row27 *").prop('disabled', true);
    $("#row27 *").prop('hidden', true);
    $('#row27 * > input:not("#verified10")').prop('readonly', false);
    $('#row27 * > input:not("#verified10")').val('');
    $("#verified27").val("");
});

  $('#disable28').click(function(){
    $("#row28 *").prop('disabled', true);
    $("#row28 *").prop('hidden', true);
    $('#row28 * > input:not("#verified10")').prop('readonly', false);
    $('#row28 * > input:not("#verified10")').val('');
    $("#verified28").val("");
});

  $('#disable29').click(function(){
    $("#row29 *").prop('disabled', true);
    $("#row29 *").prop('hidden', true);
    $('#row29 * > input:not("#verified10")').prop('readonly', false);
    $('#row29 * > input:not("#verified10")').val('');
    $("#verified29").val("");
});

  $('#disable30').click(function(){
    $("#row30 *").prop('disabled', true);
    $("#row30 *").prop('hidden', true);
    $('#row30 * > input:not("#verified10")').prop('readonly', false);
    $('#row30 * > input:not("#verified10")').val('');
    $("#verified30").val("");
});
</script>
<script>
  $('#part_number').on('input', function() {
    var value = $(this).val(); 
    var value2 = $('#verifiedparts [value="' + value + '"]').data('value');
    $('#seqno').val(value2).trigger('keyup');
});

   $('#part_number2').on('input', function() {
    var value = $(this).val(); 
    var value2 = $('#verifiedparts [value="' + value + '"]').data('value');
    $('#seqno2').val(value2).trigger('keyup');
    
});

    $('#part_number3').on('input', function() {
    var value = $(this).val(); 
    var value2 = $('#verifiedparts [value="' + value + '"]').data('value');
    $('#seqno3').val(value2).trigger('keyup');
    
}); 

    $('#part_number4').on('input', function() {
    var value = $(this).val(); 
    var value2 = $('#verifiedparts [value="' + value + '"]').data('value');
    $('#seqno4').val(value2).trigger('keyup');
    
});

    $('#part_number5').on('input', function() {
    var value = $(this).val(); 
    var value2 = $('#verifiedparts [value="' + value + '"]').data('value');
    $('#seqno5').val(value2).trigger('keyup');
    
});

    $('#part_number6').on('input', function() {
    var value = $(this).val(); 
    var value2 = $('#verifiedparts [value="' + value + '"]').data('value');
    $('#seqno6').val(value2).trigger('keyup');
    
}); 

    $('#part_number7').on('input', function() {
    var value = $(this).val(); 
    var value2 = $('#verifiedparts [value="' + value + '"]').data('value');
    $('#seqno7').val(value2).trigger('keyup');
    
});

    $('#part_number8').on('input', function() {
    var value = $(this).val(); 
    var value2 = $('#verifiedparts [value="' + value + '"]').data('value');
    $('#seqno8').val(value2).trigger('keyup');
    
});

    $('#part_number9').on('input', function() {
    var value = $(this).val(); 
    var value2 = $('#verifiedparts [value="' + value + '"]').data('value');
    $('#seqno9').val(value2).trigger('keyup');
    
});

    $('#part_number10').on('input', function() {
    var value = $(this).val(); 
    var value2 = $('#verifiedparts [value="' + value + '"]').data('value');
    $('#seqno10').val(value2).trigger('keyup');
    
});

    $('#part_number11').on('input', function() {
    var value = $(this).val(); 
    var value2 = $('#verifiedparts [value="' + value + '"]').data('value');
    $('#seqno11').val(value2).trigger('keyup');
    
});

    $('#part_number12').on('input', function() {
    var value = $(this).val(); 
    var value2 = $('#verifiedparts [value="' + value + '"]').data('value');
    $('#seqno12').val(value2).trigger('keyup');
    
});

    $('#part_number13').on('input', function() {
    var value = $(this).val(); 
    var value2 = $('#verifiedparts [value="' + value + '"]').data('value');
    $('#seqno13').val(value2).trigger('keyup');
    
});

    $('#part_number14').on('input', function() {
    var value = $(this).val(); 
    var value2 = $('#verifiedparts [value="' + value + '"]').data('value');
    $('#seqno14').val(value2).trigger('keyup');
    
});

    $('#part_number15').on('input', function() {
    var value = $(this).val(); 
    var value2 = $('#verifiedparts [value="' + value + '"]').data('value');
    $('#seqno15').val(value2).trigger('keyup');
    
});

    $('#part_number16').on('input', function() {
    var value = $(this).val(); 
    var value2 = $('#verifiedparts [value="' + value + '"]').data('value');
    $('#seqno16').val(value2).trigger('keyup');
    
});

    $('#part_number17').on('input', function() {
    var value = $(this).val(); 
    var value2 = $('#verifiedparts [value="' + value + '"]').data('value');
    $('#seqno17').val(value2).trigger('keyup');
    
});

    $('#part_number18').on('input', function() {
    var value = $(this).val(); 
    var value2 = $('#verifiedparts [value="' + value + '"]').data('value');
    $('#seqno18').val(value2).trigger('keyup');
    
});

    $('#part_number19').on('input', function() {
    var value = $(this).val(); 
    var value2 = $('#verifiedparts [value="' + value + '"]').data('value');
    $('#seqno19').val(value2).trigger('keyup');
    
});

    $('#part_number20').on('input', function() {
    var value = $(this).val(); 
    var value2 = $('#verifiedparts [value="' + value + '"]').data('value');
    $('#seqno20').val(value2).trigger('keyup');
    
});

    $('#part_number21').on('input', function() {
    var value = $(this).val(); 
    var value2 = $('#verifiedparts [value="' + value + '"]').data('value');
    $('#seqno21').val(value2).trigger('keyup');
    
});

    $('#part_number22').on('input', function() {
    var value = $(this).val(); 
    var value2 = $('#verifiedparts [value="' + value + '"]').data('value');
    $('#seqno22').val(value2).trigger('keyup');
    
});

    $('#part_number23').on('input', function() {
    var value = $(this).val(); 
    var value2 = $('#verifiedparts [value="' + value + '"]').data('value');
    $('#seqno23').val(value2).trigger('keyup');
    
});

    $('#part_number24').on('input', function() {
    var value = $(this).val(); 
    var value2 = $('#verifiedparts [value="' + value + '"]').data('value');
    $('#seqno24').val(value2).trigger('keyup');
    
});

    $('#part_number25').on('input', function() {
    var value = $(this).val(); 
    var value2 = $('#verifiedparts [value="' + value + '"]').data('value');
    $('#seqno25').val(value2).trigger('keyup');
    
});

    $('#part_number26').on('input', function() {
    var value = $(this).val(); 
    var value2 = $('#verifiedparts [value="' + value + '"]').data('value');
    $('#seqno26').val(value2).trigger('keyup');
    
});

    $('#part_number27').on('input', function() {
    var value = $(this).val(); 
    var value2 = $('#verifiedparts [value="' + value + '"]').data('value');
    $('#seqno27').val(value2).trigger('keyup');
    
});

    $('#part_number28').on('input', function() {
    var value = $(this).val(); 
    var value2 = $('#verifiedparts [value="' + value + '"]').data('value');
    $('#seqno28').val(value2).trigger('keyup');
    
});

    $('#part_number29').on('input', function() {
    var value = $(this).val(); 
    var value2 = $('#verifiedparts [value="' + value + '"]').data('value');
    $('#seqno29').val(value2).trigger('keyup');
    
});

    $('#part_number30').on('input', function() {
    var value = $(this).val(); 
    var value2 = $('#verifiedparts [value="' + value + '"]').data('value');
    $('#seqno30').val(value2).trigger('keyup');
    
});
</script>
<script>

 function GetDetail(str) {
  if (str.length == 0) {
   document.getElementById("size").value = "";
   document.getElementById("thick").value = "";
   document.getElementById("length").value = "";
   document.getElementById("job_number").value = "";
   document.getElementById("description").value = "";
   document.getElementById("verified").value = "No";


  return;
}
   else {
  
     var xmlhttp = new XMLHttpRequest();
      xmlhttp.onreadystatechange = function () {
  
       if (this.readyState == 4 && 
           this.status == 200) {
                          
            var myObj = JSON.parse(this.responseText);
                          
             document.getElementById
               ("size").value = myObj[0];
               

             document.getElementById
               ("thick").value = myObj[1];
               

             document.getElementById
               ("length").value = myObj[2];
               
             document.getElementById
               ("job_number").value = myObj[3];
               

             document.getElementById
               ("description").value = myObj[4];
               

             document.getElementById
               ("verified").value = "Yes";

              $("#part_number").prop('readonly', true);  

             }
       
           };
  
          xmlhttp.open("GET", "gfg.php?seqno=" + str, true);
                  
          xmlhttp.send();
        }
      }
     

  function GetDetail2(str) {
  if (str.length == 0) {
   document.getElementById("size2").value = "";
   document.getElementById("thick2").value = "";
   document.getElementById("length2").value = "";
   document.getElementById("job_number2").value = "";
   document.getElementById("description2").value = "";
   document.getElementById("verified2").value = "No";
  return;
}
   else {
  
     var xmlhttp = new XMLHttpRequest();
      xmlhttp.onreadystatechange = function () {
  
       if (this.readyState == 4 && 
           this.status == 200) {
                          
            var myObj = JSON.parse(this.responseText);

             document.getElementById
               ("size2").value = myObj[0];
               

             document.getElementById
               ("thick2").value = myObj[1];
               

             document.getElementById
               ("length2").value = myObj[2];
               

             document.getElementById
               ("job_number2").value = myObj[3];
               

             document.getElementById
               ("description2").value = myObj[4];
               

             document.getElementById
               ("verified2").value = "Yes";

             $("#part_number2").prop('readonly', true);                      

             }
           };
  
          xmlhttp.open("GET", "gfg.php?seqno=" + str, true);
                  
          xmlhttp.send();
        }
     }
     
    function GetDetail3(str) {
  if (str.length == 0) {
   document.getElementById("size3").value = "";
   document.getElementById("thick3").value = "";
   document.getElementById("length3").value = "";
   document.getElementById("job_number3").value = "";
   document.getElementById("description3").value = "";
   document.getElementById("verified3").value = "No";
  return;
}
   else {
  
     var xmlhttp = new XMLHttpRequest();
      xmlhttp.onreadystatechange = function () {
  
       if (this.readyState == 4 && 
           this.status == 200) {
                          
            var myObj = JSON.parse(this.responseText);

             document.getElementById
               ("size3").value = myObj[0];
               

             document.getElementById
               ("thick3").value = myObj[1];
               

             document.getElementById
               ("length3").value = myObj[2];
               

             document.getElementById
               ("job_number3").value = myObj[3];
               

             document.getElementById
               ("description3").value = myObj[4];
    

             document.getElementById
               ("verified3").value = "Yes";

             $("#part_number3").prop('readonly', true);                   

             }
           };
  
          xmlhttp.open("GET", "gfg.php?seqno=" + str, true);
                  
          xmlhttp.send();
        }
     }

    function GetDetail4(str) {
  if (str.length == 0) {
   document.getElementById("size4").value = "";
   document.getElementById("thick4").value = "";
   document.getElementById("length4").value = "";
   document.getElementById("job_number4").value = "";
   document.getElementById("description4").value = "";
   document.getElementById("verified4").value = "No";
  return;
}
   else {
  
     var xmlhttp = new XMLHttpRequest();
      xmlhttp.onreadystatechange = function () {
  
       if (this.readyState == 4 && 
           this.status == 200) {
                          
            var myObj = JSON.parse(this.responseText);

             document.getElementById
               ("size4").value = myObj[0];
               

             document.getElementById
               ("thick4").value = myObj[1];
               

             document.getElementById
               ("length4").value = myObj[2];
               

             document.getElementById
               ("job_number4").value = myObj[3];
               

             document.getElementById
               ("description4").value = myObj[4];
               

             document.getElementById
               ("verified4").value = "Yes";

             $("#part_number4").prop('readonly', true);                    

             }
           };
  
          xmlhttp.open("GET", "gfg.php?seqno=" + str, true);
                  
          xmlhttp.send();
        }
     }

    function GetDetail5(str) {
  if (str.length == 0) {
   document.getElementById("size5").value = "";
   document.getElementById("thick5").value = "";
   document.getElementById("length5").value = "";
   document.getElementById("job_number5").value = "";
   document.getElementById("description5").value = "";
   document.getElementById("verified5").value = "No";
  return;
}
   else {
  
     var xmlhttp = new XMLHttpRequest();
      xmlhttp.onreadystatechange = function () {
  
       if (this.readyState == 4 && 
           this.status == 200) {
                          
            var myObj = JSON.parse(this.responseText);

             document.getElementById
               ("size5").value = myObj[0];
               

             document.getElementById
               ("thick5").value = myObj[1];
              

             document.getElementById
               ("length5").value = myObj[2];
               

             document.getElementById
               ("job_number5").value = myObj[3];
               

             document.getElementById
               ("description5").value = myObj[4];
               

             document.getElementById
               ("verified5").value = "Yes";

             $("#part_number5").prop('readonly', true);                     

             }
           };
  
          xmlhttp.open("GET", "gfg.php?seqno=" + str, true);
                  
          xmlhttp.send();
        }
     }   

    function GetDetail6(str) {
  if (str.length == 0) {
   document.getElementById("size6").value = "";
   document.getElementById("thick6").value = "";
   document.getElementById("length6").value = "";
   document.getElementById("job_number6").value = "";
   document.getElementById("description6").value = "";
   document.getElementById("verified6").value = "No";
  return;
}
   else {
  
     var xmlhttp = new XMLHttpRequest();
      xmlhttp.onreadystatechange = function () {
  
       if (this.readyState == 4 && 
           this.status == 200) {
                          
            var myObj = JSON.parse(this.responseText);

             document.getElementById
               ("size6").value = myObj[0];
               

             document.getElementById
               ("thick6").value = myObj[1];
               

             document.getElementById
               ("length6").value = myObj[2];
               

             document.getElementById
               ("job_number6").value = myObj[3];
               

             document.getElementById
               ("description6").value = myObj[4];
               

             document.getElementById
               ("verified6").value = "Yes";

             $("#part_number6").prop('readonly', true);                    

             }
           };
  
          xmlhttp.open("GET", "gfg.php?seqno=" + str, true);
                  
          xmlhttp.send();
        }
     }   

    function GetDetail7(str) {
  if (str.length == 0) {
   document.getElementById("size7").value = "";
   document.getElementById("thick7").value = "";
   document.getElementById("length7").value = "";
   document.getElementById("job_number7").value = "";
   document.getElementById("description7").value = "";
   document.getElementById("verified7").value = "No";
  return;
}
   else {
  
     var xmlhttp = new XMLHttpRequest();
      xmlhttp.onreadystatechange = function () {
  
       if (this.readyState == 4 && 
           this.status == 200) {
                          
            var myObj = JSON.parse(this.responseText);

             document.getElementById
               ("size7").value = myObj[0];
               
             document.getElementById
               ("thick7").value = myObj[1];
               

             document.getElementById
               ("length7").value = myObj[2];
              

             document.getElementById
               ("job_number7").value = myObj[3];
               

             document.getElementById
               ("description7").value = myObj[4];
               

             document.getElementById
               ("verified7").value = "Yes";

             $("#part_number7").prop('readonly', true);                     

             }
           };
  
          xmlhttp.open("GET", "gfg.php?seqno=" + str, true);
                  
          xmlhttp.send();
        }
     }   

    function GetDetail8(str) {
  if (str.length == 0) {
   document.getElementById("size8").value = "";
   document.getElementById("thick8").value = "";
   document.getElementById("length8").value = "";
   document.getElementById("job_number8").value = "";
   document.getElementById("description8").value = "";
   document.getElementById("verified8").value = "No";
  return;
}
   else {
  
     var xmlhttp = new XMLHttpRequest();
      xmlhttp.onreadystatechange = function () {
  
       if (this.readyState == 4 && 
           this.status == 200) {
                          
            var myObj = JSON.parse(this.responseText);

             document.getElementById
               ("size8").value = myObj[0];
               

             document.getElementById
               ("thick8").value = myObj[1];
               

             document.getElementById
               ("length8").value = myObj[2];
               

             document.getElementById
               ("job_number8").value = myObj[3];
               

             document.getElementById
               ("description8").value = myObj[4];
               

             document.getElementById
               ("verified8").value = "Yes";

             $("#part_number8").prop('readonly', true);                     

             }
           };
  
          xmlhttp.open("GET", "gfg.php?seqno=" + str, true);
                  
          xmlhttp.send();
        }
     }    

    function GetDetail9(str) {
  if (str.length == 0) {
   document.getElementById("size9").value = "";
   document.getElementById("thick9").value = "";
   document.getElementById("length9").value = "";
   document.getElementById("job_number9").value = "";
   document.getElementById("description9").value = "";
   document.getElementById("verified9").value = "No";
  return;
}
   else {
  
     var xmlhttp = new XMLHttpRequest();
      xmlhttp.onreadystatechange = function () {
  
       if (this.readyState == 4 && 
           this.status == 200) {
                          
            var myObj = JSON.parse(this.responseText);

             document.getElementById
               ("size9").value = myObj[0];
               

             document.getElementById
               ("thick9").value = myObj[1];
               

             document.getElementById
               ("length9").value = myObj[2];
              

             document.getElementById
               ("job_number9").value = myObj[3];
              

             document.getElementById
               ("description9").value = myObj[4];
               

             document.getElementById
               ("verified9").value = "Yes";

             $("#part_number9").prop('readonly', true);                   

             }
           };
  
          xmlhttp.open("GET", "gfg.php?seqno=" + str, true);
                  
          xmlhttp.send();
        }
     }  

    function GetDetail10(str) {
  if (str.length == 0) {
   document.getElementById("size10").value = "";
   document.getElementById("thick10").value = "";
   document.getElementById("length10").value = "";
   document.getElementById("job_number10").value = "";
   document.getElementById("description10").value = "";
   document.getElementById("verified10").value = "No";
  return;
}
   else {
  
     var xmlhttp = new XMLHttpRequest();
      xmlhttp.onreadystatechange = function () {
  
       if (this.readyState == 4 && 
           this.status == 200) {
                          
            var myObj = JSON.parse(this.responseText);

             document.getElementById
               ("size10").value = myObj[0];
               

             document.getElementById
               ("thick10").value = myObj[1];
              

             document.getElementById
               ("length10").value = myObj[2];
               
             document.getElementById
               ("job_number10").value = myObj[3];
               

             document.getElementById
               ("description10").value = myObj[4];
               

             document.getElementById
               ("verified10").value = "Yes";

             $("#part_number10").prop('readonly', true);                     

             }
           };
  
          xmlhttp.open("GET", "gfg.php?seqno=" + str, true);
                  
          xmlhttp.send();
        }
     }

     function GetDetail11(str) {
  if (str.length == 0) {
   document.getElementById("size11").value = "";
   document.getElementById("thick11").value = "";
   document.getElementById("length11").value = "";
   document.getElementById("job_number11").value = "";
   document.getElementById("description11").value = "";
   document.getElementById("verified11").value = "No";
  return;
}
   else {
  
     var xmlhttp = new XMLHttpRequest();
      xmlhttp.onreadystatechange = function () {
  
       if (this.readyState == 4 && 
           this.status == 200) {
                          
            var myObj = JSON.parse(this.responseText);

             document.getElementById
               ("size11").value = myObj[0];
               

             document.getElementById
               ("thick11").value = myObj[1];
               

             document.getElementById
               ("length11").value = myObj[2];
               

             document.getElementById
               ("job_number11").value = myObj[3];
               

             document.getElementById
               ("description11").value = myObj[4];
               

             document.getElementById
               ("verified11").value = "Yes";

             $("#part_number11").prop('readonly', true);                     

             }
           };
  
          xmlhttp.open("GET", "gfg.php?seqno=" + str, true);
                  
          xmlhttp.send();
        }
     }

     function GetDetail12(str) {
  if (str.length == 0) {
   document.getElementById("size12").value = "";
   document.getElementById("thick12").value = "";
   document.getElementById("length12").value = "";
   document.getElementById("job_number12").value = "";
   document.getElementById("description12").value = "";
   document.getElementById("verified12").value = "No";
  return;
}
   else {
  
     var xmlhttp = new XMLHttpRequest();
      xmlhttp.onreadystatechange = function () {
  
       if (this.readyState == 4 && 
           this.status == 200) {
                          
            var myObj = JSON.parse(this.responseText);

             document.getElementById
               ("size12").value = myObj[0];
               

             document.getElementById
               ("thick12").value = myObj[1];
               

             document.getElementById
               ("length12").value = myObj[2];
               

             document.getElementById
               ("job_number12").value = myObj[3];
               

             document.getElementById
               ("description12").value = myObj[4];
               

             document.getElementById
               ("verified12").value = "Yes";

             $("#part_number12").prop('readonly', true);                     

             }
           };
  
          xmlhttp.open("GET", "gfg.php?seqno=" + str, true);
                  
          xmlhttp.send();
        }
     }

     function GetDetail13(str) {
  if (str.length == 0) {
   document.getElementById("size13").value = "";
   document.getElementById("thick13").value = "";
   document.getElementById("length13").value = "";
   document.getElementById("job_number13").value = "";
   document.getElementById("description13").value = "";
   document.getElementById("verified13").value = "No";
  return;
}
   else {
  
     var xmlhttp = new XMLHttpRequest();
      xmlhttp.onreadystatechange = function () {
  
       if (this.readyState == 4 && 
           this.status == 200) {
                          
            var myObj = JSON.parse(this.responseText);

             document.getElementById
               ("size13").value = myObj[0];
               

             document.getElementById
               ("thick13").value = myObj[1];
               

             document.getElementById
               ("length13").value = myObj[2];
               

             document.getElementById
               ("job_number13").value = myObj[3];
               

             document.getElementById
               ("description13").value = myObj[4];
               

             document.getElementById
               ("verified13").value = "Yes";

             $("#part_number13").prop('readonly', true);                     

             }
           };
  
          xmlhttp.open("GET", "gfg.php?seqno=" + str, true);
                  
          xmlhttp.send();
        }
     }

     function GetDetail14(str) {
  if (str.length == 0) {
   document.getElementById("size14").value = "";
   document.getElementById("thick14").value = "";
   document.getElementById("length14").value = "";
   document.getElementById("job_number14").value = "";
   document.getElementById("description14").value = "";
   document.getElementById("verified14").value = "No";
  return;
}
   else {
  
     var xmlhttp = new XMLHttpRequest();
      xmlhttp.onreadystatechange = function () {
  
       if (this.readyState == 4 && 
           this.status == 200) {
                          
            var myObj = JSON.parse(this.responseText);

             document.getElementById
               ("size14").value = myObj[0];
               
             document.getElementById
               ("thick14").value = myObj[1];
              

             document.getElementById
               ("length14").value = myObj[2];
               

             document.getElementById
               ("job_number14").value = myObj[3];
               

             document.getElementById
               ("description14").value = myObj[4];
               

             document.getElementById
               ("verified14").value = "Yes";

             $("#part_number14").prop('readonly', true);                     

             }
           };
  
          xmlhttp.open("GET", "gfg.php?seqno=" + str, true);
                  
          xmlhttp.send();
        }
     }

     function GetDetail15(str) {
  if (str.length == 0) {
   document.getElementById("size15").value = "";
   document.getElementById("thick15").value = "";
   document.getElementById("length15").value = "";
   document.getElementById("job_number15").value = "";
   document.getElementById("description15").value = "";
   document.getElementById("verified15").value = "No";
  return;
}
   else {
  
     var xmlhttp = new XMLHttpRequest();
      xmlhttp.onreadystatechange = function () {
  
       if (this.readyState == 4 && 
           this.status == 200) {
                          
            var myObj = JSON.parse(this.responseText);

             document.getElementById
               ("size15").value = myObj[0];
               

             document.getElementById
               ("thick15").value = myObj[1];
               

             document.getElementById
               ("length15").value = myObj[2];
               

             document.getElementById
               ("job_number15").value = myObj[3];
               

             document.getElementById
               ("description15").value = myObj[4];
               

             document.getElementById
               ("verified15").value = "Yes";

             $("#part_number15").prop('readonly', true);                     

             }
           };
  
          xmlhttp.open("GET", "gfg.php?seqno=" + str, true);
                  
          xmlhttp.send();
        }
     }

     function GetDetail16(str) {
  if (str.length == 0) {
   document.getElementById("size16").value = "";
   document.getElementById("thick16").value = "";
   document.getElementById("length16").value = "";
   document.getElementById("job_number16").value = "";
   document.getElementById("description16").value = "";
   document.getElementById("verified16").value = "No";
  return;
}
   else {
  
     var xmlhttp = new XMLHttpRequest();
      xmlhttp.onreadystatechange = function () {
  
       if (this.readyState == 4 && 
           this.status == 200) {
                          
            var myObj = JSON.parse(this.responseText);

             document.getElementById
               ("size16").value = myObj[0];
               

             document.getElementById
               ("thick16").value = myObj[1];
               

             document.getElementById
               ("length16").value = myObj[2];
              

             document.getElementById
               ("job_number16").value = myObj[3];
               

             document.getElementById
               ("description16").value = myObj[4];
               

             document.getElementById
               ("verified16").value = "Yes";

             $("#part_number16").prop('readonly', true);                     

             }
           };
  
          xmlhttp.open("GET", "gfg.php?seqno=" + str, true);
                  
          xmlhttp.send();
        }
     }

     function GetDetail17(str) {
  if (str.length == 0) {
   document.getElementById("size17").value = "";
   document.getElementById("thick17").value = "";
   document.getElementById("length17").value = "";
   document.getElementById("job_number17").value = "";
   document.getElementById("description17").value = "";
   document.getElementById("verified17").value = "No";
  return;
}
   else {
  
     var xmlhttp = new XMLHttpRequest();
      xmlhttp.onreadystatechange = function () {
  
       if (this.readyState == 4 && 
           this.status == 200) {
                          
            var myObj = JSON.parse(this.responseText);

             document.getElementById
               ("size17").value = myObj[0];
               

             document.getElementById
               ("thick17").value = myObj[1];
               

             document.getElementById
               ("length17").value = myObj[2];
               
             document.getElementById
               ("job_number17").value = myObj[3];
               

             document.getElementById
               ("description17").value = myObj[4];
               

             document.getElementById
               ("verified17").value = "Yes";

             $("#part_number17").prop('readonly', true);                     

             }
           };
  
          xmlhttp.open("GET", "gfg.php?seqno=" + str, true);
                  
          xmlhttp.send();
        }
     }

     function GetDetail18(str) {
  if (str.length == 0) {
   document.getElementById("size18").value = "";
   document.getElementById("thick18").value = "";
   document.getElementById("length18").value = "";
   document.getElementById("job_number18").value = "";
   document.getElementById("description18").value = "";
   document.getElementById("verified18").value = "No";
  return;
}
   else {
  
     var xmlhttp = new XMLHttpRequest();
      xmlhttp.onreadystatechange = function () {
  
       if (this.readyState == 4 && 
           this.status == 200) {
                          
            var myObj = JSON.parse(this.responseText);

             document.getElementById
               ("size18").value = myObj[0];
               

             document.getElementById
               ("thick18").value = myObj[1];
               

             document.getElementById
               ("length18").value = myObj[2];
               

             document.getElementById
               ("job_number18").value = myObj[3];
               

             document.getElementById
               ("description18").value = myObj[4];
               

             document.getElementById
               ("verified18").value = "Yes";

             $("#part_number18").prop('readonly', true);                     

             }
           };
  
          xmlhttp.open("GET", "gfg.php?seqno=" + str, true);
                  
          xmlhttp.send();
        }
     }

     function GetDetail19(str) {
  if (str.length == 0) {
   document.getElementById("size19").value = "";
   document.getElementById("thick19").value = "";
   document.getElementById("length19").value = "";
   document.getElementById("job_number19").value = "";
   document.getElementById("description19").value = "";
   document.getElementById("verified19").value = "No";
  return;
}
   else {
  
     var xmlhttp = new XMLHttpRequest();
      xmlhttp.onreadystatechange = function () {
  
       if (this.readyState == 4 && 
           this.status == 200) {
                          
            var myObj = JSON.parse(this.responseText);

             document.getElementById
               ("size19").value = myObj[0];
               

             document.getElementById
               ("thick19").value = myObj[1];
               

             document.getElementById
               ("length19").value = myObj[2];
               

             document.getElementById
               ("job_number19").value = myObj[3];
               

             document.getElementById
               ("description19").value = myObj[4];
               

             document.getElementById
               ("verified19").value = "Yes";

             $("#part_number19").prop('readonly', true);                     

             }
           };
  
          xmlhttp.open("GET", "gfg.php?seqno=" + str, true);
                  
          xmlhttp.send();
        }
     }

     function GetDetail20(str) {
  if (str.length == 0) {
   document.getElementById("size20").value = "";
   document.getElementById("thick20").value = "";
   document.getElementById("length20").value = "";
   document.getElementById("job_number20").value = "";
   document.getElementById("description20").value = "";
   document.getElementById("verified20").value = "No";
  return;
}
   else {
  
     var xmlhttp = new XMLHttpRequest();
      xmlhttp.onreadystatechange = function () {
  
       if (this.readyState == 4 && 
           this.status == 200) {
                          
            var myObj = JSON.parse(this.responseText);

             document.getElementById
               ("size20").value = myObj[0];
               

             document.getElementById
               ("thick20").value = myObj[1];
               

             document.getElementById
               ("length20").value = myObj[2];
              

             document.getElementById
               ("job_number20").value = myObj[3];
              

             document.getElementById
               ("description20").value = myObj[4];
               

             document.getElementById
               ("verified20").value = "Yes";

             $("#part_number20").prop('readonly', true);                     

             }
           };
  
          xmlhttp.open("GET", "gfg.php?seqno=" + str, true);
                  
          xmlhttp.send();
        }
     }

          function GetDetail21(str) {
  if (str.length == 0) {
   document.getElementById("size21").value = "";
   document.getElementById("thick12").value = "";
   document.getElementById("length21").value = "";
   document.getElementById("job_number21").value = "";
   document.getElementById("description21").value = "";
   document.getElementById("verified21").value = "No";
  return;
}
   else {
  
     var xmlhttp = new XMLHttpRequest();
      xmlhttp.onreadystatechange = function () {
  
       if (this.readyState == 4 && 
           this.status == 200) {
                          
            var myObj = JSON.parse(this.responseText);

             document.getElementById
               ("size21").value = myObj[0];
              

             document.getElementById
               ("thick21").value = myObj[1];
              
             document.getElementById
               ("length21").value = myObj[2];
             

             document.getElementById
               ("job_number21").value = myObj[3];
              

             document.getElementById
               ("description21").value = myObj[4];
              

             document.getElementById
               ("verified21").value = "Yes";

             $("#part_number21").prop('readonly', true);                     

             }
           };
  
          xmlhttp.open("GET", "gfg.php?seqno=" + str, true);
                  
          xmlhttp.send();
        }
     }

       function GetDetail22(str) {
  if (str.length == 0) {
   document.getElementById("size22").value = "";
   document.getElementById("thick22").value = "";
   document.getElementById("length22").value = "";
   document.getElementById("job_number22").value = "";
   document.getElementById("description22").value = "";
   document.getElementById("verified22").value = "No";
  return;
}
   else {
  
     var xmlhttp = new XMLHttpRequest();
      xmlhttp.onreadystatechange = function () {
  
       if (this.readyState == 4 && 
           this.status == 200) {
                          
            var myObj = JSON.parse(this.responseText);

             document.getElementById
               ("size22").value = myObj[0];
            

             document.getElementById
               ("thick22").value = myObj[1];
             

             document.getElementById
               ("length22").value = myObj[2];
              

             document.getElementById
               ("job_number22").value = myObj[3];
              

             document.getElementById
               ("description22").value = myObj[4];
              

             document.getElementById
               ("verified22").value = "Yes";

             $("#part_number22").prop('readonly', true);                     

             }
           };
  
          xmlhttp.open("GET", "gfg.php?seqno=" + str, true);
                  
          xmlhttp.send();
        }
     }

       function GetDetail23(str) {
  if (str.length == 0) {
   document.getElementById("size23").value = "";
   document.getElementById("thick23").value = "";
   document.getElementById("length23").value = "";
   document.getElementById("job_number23").value = "";
   document.getElementById("description23").value = "";
   document.getElementById("verified23").value = "No";
  return;
}
   else {
  
     var xmlhttp = new XMLHttpRequest();
      xmlhttp.onreadystatechange = function () {
  
       if (this.readyState == 4 && 
           this.status == 200) {
                          
            var myObj = JSON.parse(this.responseText);

             document.getElementById
               ("size23").value = myObj[0];
              

             document.getElementById
               ("thick23").value = myObj[1];
             

             document.getElementById
               ("length23").value = myObj[2];
              

             document.getElementById
               ("job_number23").value = myObj[3];
               

             document.getElementById
               ("description23").value = myObj[4];
              ;

             document.getElementById
               ("verified23").value = "Yes";

             $("#part_number23").prop('readonly', true);                     

             }
           };
  
          xmlhttp.open("GET", "gfg.php?seqno=" + str, true);
                  
          xmlhttp.send();
        }
     }

            function GetDetail24(str) {
  if (str.length == 0) {
   document.getElementById("size24").value = "";
   document.getElementById("thick24").value = "";
   document.getElementById("length24").value = "";
   document.getElementById("job_number24").value = "";
   document.getElementById("description24").value = "";
   document.getElementById("verified24").value = "No";
  return;
}
   else {
  
     var xmlhttp = new XMLHttpRequest();
      xmlhttp.onreadystatechange = function () {
  
       if (this.readyState == 4 && 
           this.status == 200) {
                          
            var myObj = JSON.parse(this.responseText);

             document.getElementById
               ("size24").value = myObj[0];
               
             document.getElementById
               ("thick24").value = myObj[1];
              

             document.getElementById
               ("length24").value = myObj[2];
             

             document.getElementById
               ("job_number24").value = myObj[3];
             

             document.getElementById
               ("description24").value = myObj[4];
        

             document.getElementById
               ("verified24").value = "Yes";

             $("#part_number24").prop('readonly', true);                     

             }
           };
  
          xmlhttp.open("GET", "gfg.php?seqno=" + str, true);
                  
          xmlhttp.send();
        }
     }

            function GetDetail25(str) {
  if (str.length == 0) {
   document.getElementById("size25").value = "";
   document.getElementById("thick25").value = "";
   document.getElementById("length25").value = "";
   document.getElementById("job_number25").value = "";
   document.getElementById("description25").value = "";
   document.getElementById("verified25").value = "No";
  return;
}
   else {
  
     var xmlhttp = new XMLHttpRequest();
      xmlhttp.onreadystatechange = function () {
  
       if (this.readyState == 4 && 
           this.status == 200) {
                          
            var myObj = JSON.parse(this.responseText);

             document.getElementById
               ("size25").value = myObj[0];
              

             document.getElementById
               ("thick25").value = myObj[1];
 

             document.getElementById
               ("length25").value = myObj[2];
           

             document.getElementById
               ("job_number25").value = myObj[3];
               

             document.getElementById
               ("description25").value = myObj[4];
        

             document.getElementById
               ("verified25").value = "Yes";

             $("#part_number25").prop('readonly', true);                     

             }
           };
  
          xmlhttp.open("GET", "gfg.php?seqno=" + str, true);
                  
          xmlhttp.send();
        }
     }

            function GetDetail26(str) {
  if (str.length == 0) {
   document.getElementById("size26").value = "";
   document.getElementById("thick26").value = "";
   document.getElementById("length26").value = "";
   document.getElementById("job_number26").value = "";
   document.getElementById("description26").value = "";
   document.getElementById("verified26").value = "No";
  return;
}
   else {
  
     var xmlhttp = new XMLHttpRequest();
      xmlhttp.onreadystatechange = function () {
  
       if (this.readyState == 4 && 
           this.status == 200) {
                          
            var myObj = JSON.parse(this.responseText);

             document.getElementById
               ("size26").value = myObj[0];
         

             document.getElementById
               ("thick26").value = myObj[1];
            

             document.getElementById
               ("length26").value = myObj[2];
          

             document.getElementById
               ("job_number26").value = myObj[3];
           

             document.getElementById
               ("description26").value = myObj[4];
          

             document.getElementById
               ("verified26").value = "Yes";

             $("#part_number26").prop('readonly', true);                     

             }
           };
  
          xmlhttp.open("GET", "gfg.php?seqno=" + str, true);
                  
          xmlhttp.send();
        }
     }

            function GetDetail27(str) {
  if (str.length == 0) {
   document.getElementById("size27").value = "";
   document.getElementById("thick27").value = "";
   document.getElementById("length27").value = "";
   document.getElementById("job_number27").value = "";
   document.getElementById("description27").value = "";
   document.getElementById("verified27").value = "No";
  return;
}
   else {
  
     var xmlhttp = new XMLHttpRequest();
      xmlhttp.onreadystatechange = function () {
  
       if (this.readyState == 4 && 
           this.status == 200) {
                          
            var myObj = JSON.parse(this.responseText);

             document.getElementById
               ("size27").value = myObj[0];
        

             document.getElementById
               ("thick27").value = myObj[1];
             
             document.getElementById
               ("length27").value = myObj[2];
      

             document.getElementById
               ("job_number27").value = myObj[3];
            

             document.getElementById
               ("description27").value = myObj[4];
         
             document.getElementById
               ("verified27").value = "Yes";

             $("#part_number27").prop('readonly', true);                     

             }
           };
  
          xmlhttp.open("GET", "gfg.php?seqno=" + str, true);
                  
          xmlhttp.send();
        }
     }

            function GetDetail28(str) {
  if (str.length == 0) {
   document.getElementById("size28").value = "";
   document.getElementById("thick28").value = "";
   document.getElementById("length28").value = "";
   document.getElementById("job_number28").value = "";
   document.getElementById("description28").value = "";
   document.getElementById("verified28").value = "No";
  return;
}
   else {
  
     var xmlhttp = new XMLHttpRequest();
      xmlhttp.onreadystatechange = function () {
  
       if (this.readyState == 4 && 
           this.status == 200) {
                          
            var myObj = JSON.parse(this.responseText);

             document.getElementById
               ("size28").value = myObj[0];
              

             document.getElementById
               ("thick28").value = myObj[1];
         

             document.getElementById
               ("length28").value = myObj[2];
           

             document.getElementById
               ("job_number28").value = myObj[3];
            

             document.getElementById
               ("description28").value = myObj[4];
             

             document.getElementById
               ("verified28").value = "Yes";

             $("#part_number28").prop('readonly', true);                     

             }
           };
  
          xmlhttp.open("GET", "gfg.php?seqno=" + str, true);
                  
          xmlhttp.send();
        }
     }

            function GetDetail29(str) {
  if (str.length == 0) {
   document.getElementById("size29").value = "";
   document.getElementById("thick29").value = "";
   document.getElementById("length29").value = "";
   document.getElementById("job_number29").value = "";
   document.getElementById("description29").value = "";
   document.getElementById("verified29").value = "No";
  return;
}
   else {
  
     var xmlhttp = new XMLHttpRequest();
      xmlhttp.onreadystatechange = function () {
  
       if (this.readyState == 4 && 
           this.status == 200) {
                          
            var myObj = JSON.parse(this.responseText);

             document.getElementById
               ("size29").value = myObj[0];
            

             document.getElementById
               ("thick29").value = myObj[1];
          

             document.getElementById
               ("length29").value = myObj[2];
             

             document.getElementById
               ("job_number29").value = myObj[3];
             

             document.getElementById
               ("description29").value = myObj[4];
               

             document.getElementById
               ("verified29").value = "Yes";

             $("#part_number29").prop('readonly', true);                     

             }
           };
  
          xmlhttp.open("GET", "gfg.php?seqno=" + str, true);
                  
          xmlhttp.send();
        }
     }

            function GetDetail30(str) {
  if (str.length == 0) {
   document.getElementById("size30").value = "";
   document.getElementById("thick30").value = "";
   document.getElementById("length30").value = "";
   document.getElementById("job_number30").value = "";
   document.getElementById("description30").value = "";
   document.getElementById("verified30").value = "No";
  return;
}
   else {
  
     var xmlhttp = new XMLHttpRequest();
      xmlhttp.onreadystatechange = function () {
  
       if (this.readyState == 4 && 
           this.status == 200) {
                          
            var myObj = JSON.parse(this.responseText);

             document.getElementById
               ("size30").value = myObj[0];
             

             document.getElementById
               ("thick30").value = myObj[1];
          

             document.getElementById
               ("length30").value = myObj[2];
             

             document.getElementById
               ("job_number30").value = myObj[3];
          

             document.getElementById
               ("description30").value = myObj[4];
          

             document.getElementById
               ("verified30").value = "Yes";

             $("#part_number30").prop('readonly', true);                     

             }
           };
  
          xmlhttp.open("GET", "gfg.php?seqno=" + str, true);
                  
          xmlhttp.send();
        }
     }                     
  </script>
  <script>
function empty() {

    var x;
    var x2;
    var x3;
    var x4;
    var x5;
    var x6;
    var x7;
    var x8;
    var x9;
    var x10;
    var x11;
    var x12;
    var x13;
    var x14;
    var x15;
    var x16;
    var x17;
    var x18;
    var x19;
    var x20;
    var x21;
    var x22;
    var x23;
    var x24;
    var x25;
    var x26;
    var x27;
    var x28;
    var x29;
    var x30;
    var y;
    var z;
    var v;

    x = document.getElementById("verified").value;
    x2 = document.getElementById("verified2").value;
    x3 = document.getElementById("verified3").value;
    x4 = document.getElementById("verified4").value;
    x5 = document.getElementById("verified5").value;
    x6 = document.getElementById("verified6").value;
    x7 = document.getElementById("verified7").value;
    x8 = document.getElementById("verified8").value;
    x9 = document.getElementById("verified9").value;
    x10 = document.getElementById("verified10").value;
    x11 = document.getElementById("verified11").value;
    x12 = document.getElementById("verified12").value;
    x13 = document.getElementById("verified13").value;
    x14 = document.getElementById("verified14").value;
    x15 = document.getElementById("verified15").value;
    x16 = document.getElementById("verified16").value;
    x17 = document.getElementById("verified17").value;
    x18 = document.getElementById("verified18").value;
    x19 = document.getElementById("verified19").value;
    x20 = document.getElementById("verified20").value;
    x21 = document.getElementById("verified21").value;
    x22 = document.getElementById("verified22").value;
    x23 = document.getElementById("verified23").value;
    x24 = document.getElementById("verified24").value;
    x25 = document.getElementById("verified25").value;
    x26 = document.getElementById("verified26").value;
    x27 = document.getElementById("verified27").value;
    x28 = document.getElementById("verified28").value;
    x29 = document.getElementById("verified29").value;
    x30 = document.getElementById("verified30").value;
    y = document.getElementById("case").value;
    z = document.getElementById("straighten").value;
    v = document.getElementById("draw").value;

    if (x == "No" || x2 == "No" || x3 == "No" || x4 == "No" || x5 == "No" || x6 == "No" || x7 == "No" || x8 == "No" || x9 == "No" || x10 == "No" || x11 == "No" || x12 == "No" || x13 == "No" || x14 == "No" || x15 == "No" || x16 == "No" || x17 == "No" || x18 == "No" || x19 == "No" || x20 == "No" || x21 == "No" || x22 == "No" || x23 == "No" || x24 == "No" || x25 == "No" || x26 == "No" || x27 == "No" || x28 == "No" || x29 == "No" || x30 == "No") {
      $("#process").prop('required', true);
      $("#material_type").prop('required', true);
      $("#hardness_range").prop('required', true);
      $("#hardness_scale").prop('required', true);
      $("#size").prop('required', true);
      for (let i = 1; i <= 30; i++) {
  $("#size" + i).prop('required', true);
}
      $("#length").prop('required', true);
      for (let i = 1; i <= 30; i++) {
  $("#length" + i).prop('required', true);
}
    }
    else {
      $("#process").prop('required', false);
      $("#material_type").prop('required', false);
      $("#hadness_range").prop('required', false);
      $("#hadness_scale").prop('required', false);
      $("#size").prop('required', false);
      for (let i = 1; i <= 30; i++) {
  $("#size" + i).prop('required', false);
}
      $("#length").prop('required', false);
      for (let i = 1; i <= 30; i++) {
  $("#length" + i).prop('required', false);
}
    }

    if (y !== "") {
      $("#minimum").prop('required', true);
      $("#maximum").prop('required', true);
    }
    else {
      $("#minimum").prop('required', false);
      $("#maximum").prop('required', false);
    }

    if (z == "Y") {
      $("#s_maximum").prop('required', true);
    }
    else {
      $("#s_maximum").prop('required', false);
    }

    if (v !== "No") {
       $("#draw_hrange").prop('required', true);
       $("#draw_hscale").prop('required', true);
       $("#draw_lengtha").prop('required', true);
       $("#draw_lengthb").prop('required', true);
    }
    else {
       $("#draw_hrange").prop('required', false);
       $("#draw_hscale").prop('required', false);
       $("#draw_lengtha").prop('required', false);
       $("#draw_lengthb").prop('required', false);
    }

}
  </script>

  <script>
if(performance.navigation.type == 2){
   location.reload(true);
}
  </script>

<?php if($_SESSION['success'] === "success") {
     echo '<script>
     $(function(pdf) {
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

    var win = window.open("https://vn.visualshop.com/handler/print-pdf-handler", "_blank");
if (win) {
    //Browser has allowed it to be opened
    win.focus();
} else {
    //Browser has blocked it
    alert("Please allow popups for this website");
}
    </script>';
     $_SESSION['success'] ="";
      }
     if($_SESSION['ponum_error'] === "error") {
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
        title: "PO Number can only be up to 30 characters long."
      })
    });
    </script>';
     $_SESSION['ponum_error'] ="";
      }  
       if($_SESSION['con_number_error'] === "error") {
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
        title: "Number of Containers can only have a max value up to 99999."
      })
    });
    </script>';
     $_SESSION['con_number_error'] ="";
      } 
    if($_SESSION['quantity_error'] === "error") {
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
        title: "Quantity can only have a max value up to 9999999999."
      })
    });
    </script>';
     $_SESSION['quantity_error'] ="";
      }
    if($_SESSION['size_error'] === "error") {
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
        title: "Size: Width/Diameter can only have a max value up to 9999999999."
      })
    });
    </script>';
     $_SESSION['size_error'] ="";
      }
    if($_SESSION['thick_error'] === "error") {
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
        title: "Thick can only have a max value up to 9999999999."
      })
    });
    </script>';
     $_SESSION['thick_error'] ="";
      }
    if($_SESSION['job_number_error'] === "error") {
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
        title: "Job Number can only be up to 50 characters long."
      })
    });
    </script>';
     $_SESSION['job_number_error'] ="";
      }
    if($_SESSION['description_error'] === "error") {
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
        title: "Description can only be up to 90 characters long."
      })
    });
    </script>';
     $_SESSION['description_error'] ="";
      }
    if($_SESSION['material_type_error'] === "error") {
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
        title: "Material can only be up to 30 characters long."
      })
    });
    </script>';
     $_SESSION['material_type_error'] ="";
      }
    if($_SESSION['hardness_range_error'] === "error") {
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
        title: "Material Type Hardness Range can only be up to 25 characters long."
      })
    });
    </script>';
     $_SESSION['hardness_range_error'] ="";
      }
    if($_SESSION['hardness_scale_error'] === "error") {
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
        title: "Material Type Hardness Scale can only be up to 25 characters long."
      })
    });
    </script>';
     $_SESSION['hardness_scale_error'] ="";
      }
    if($_SESSION['minimum_error'] === "error") {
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
        title: "Case Depth Minimum can only have a max value up to 9999999999."
      })
    });
    </script>';
     $_SESSION['minimum_error'] ="";
      }
    if($_SESSION['maximum_error'] === "error") {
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
        title: "Case Depth Maximum can only have a max value up to 9999999999."
      })
    });
    </script>';
     $_SESSION['maximum_error'] ="";
      }
    if($_SESSION['s_maximum_error'] === "error") {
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
        title: "Straighten Maximum can only have a max value up to 9999999999."
      })
    });
    </script>';
     $_SESSION['s_maximum_error'] ="";
      }
    if($_SESSION['draw_hrange_error'] === "error") {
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
        title: "Draw Shank Hardness Range can only have a max value up to 9999999999."
      })
    });
    </script>';
     $_SESSION['draw_hrange_error'] ="";
      }
    if($_SESSION['draw_hscale_error'] === "error") {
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
        title: "Draw Shank Hardness Scale can only have a max value up to 9999999999."
      })
    });
    </script>';
     $_SESSION['draw_hscale_error'] ="";
      }
    if($_SESSION['draw_lengtha_error'] === "error") {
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
        title: "Draw Shank Length A can only have a max value up to 9999999999."
      })
    });
    </script>';
     $_SESSION['draw_lengtha_error'] ="";
      }
    if($_SESSION['draw_lengthb_error'] === "error") {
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
        title: "Draw Shank Length B can only have a max value up to 9999999999."
      })
    });
    </script>';
     $_SESSION['draw_lengthb_error'] ="";
      }
    if($_SESSION['special_instructions'] === "error") {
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
        title: "Special Instructions can only be up to 60000 characters long."
      })
    });
    </script>';
     $_SESSION['special_instructions'] ="";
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
      }             ?>   
</body>
</html>
