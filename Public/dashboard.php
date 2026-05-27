<?php require_once __DIR__ . '/../src/handler/configuration.php'; 
      require_once __DIR__ . '/../src/handler/customer_settings.php';
      require_once __DIR__ . '/../src/handler/dashboard.php';   
      require_once __DIR__ . '/../src/handler/connection-close.php'; ?>

<!DOCTYPE html>

<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Visual Net | Dashboard</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Tempusdominus Bootstrap 4 -->
  <link rel="stylesheet" href="plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
  <!-- iCheck -->
  <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- JQVMap -->
  <link rel="stylesheet" href="plugins/jqvmap/jqvmap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
  <!-- Daterange picker -->
  <link rel="stylesheet" href="plugins/daterangepicker/daterangepicker.css">
  <!-- summernote -->
  <link rel="stylesheet" href="plugins/summernote/summernote-bs4.min.css">
</head>
<body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed">
<div class="wrapper">


  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <?php if ($useroptions === 1) { 
      echo '<li class="nav-item d-none d-sm-inline-block">
        <a href="pages/user-options" class="nav-link">User Options</a>
      </li>'; }
      elseif ($useroptions === 0) {
                  echo '';
                } ?>         
       <li class="nav-item d-none d-sm-inline-block">
        <a href="Logout" class="nav-link">Logout</a>
      </li>
    </ul>
<ul class="navbar-nav ml-auto">
<li class="nav-item dropdown left">
<a class="nav-link" data-toggle="dropdown" href="#">
<i class="far fa-bell"></i>
<?php if (!empty($num_of_docs) && $showsigndocuments === 1) {
        echo '<span class="badge badge-danger navbar-badge">'.$num_of_docs.'</span>
         </a>
          <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
           <span class="dropdown-item dropdown-header">Notifications</span>
            <div class="dropdown-divider"></div>
             <a href="/../tables/sign-documents-list" class="dropdown-item">
              <i class="fas fa-file-signature mr-2"></i> '.$num_of_docs.' Documents to Sign'; }
            echo '</a>'; ?>
          </li>
        </ul>
  </nav>

  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="dashboard" class="brand-link">
      <img src="images/csi54x70.gif" alt="CSI Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light"><strong> Visual Net </strong></span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="images/user.png" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a><?php echo $_SESSION["username"]; ?></a>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-chart-pie"></i>
              <p>
                Orders
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <?php if ($showopen ==='1') {
              echo '<li class="nav-item">
                <a href="tables/open-orders" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Open Orders</p>
                </a>
              </li>'; }
              elseif ($showopen === '0') {
              echo ''; } ?>
              <li class="nav-item">
                <a href="tables/past-orders" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Past Orders</p>
                </a>
              </li>
              <?php if ($addorder === '1' & $neworder === '0') {
               echo '<li class="nav-item">
                <a href="pages/new-order" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>New Order</p>
                </a>
              </li>'; }

              elseif ($neworder === '1' & $addorder === '0') {
                echo '<li class="nav-item">
                <a href="tables/new-order-list" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Order Entry</p>
                </a>
              </li>';
              }

              if ($addorder === '1' & $neworder === '1') {
               echo '<li class="nav-item">
                <a href="pages/new-order" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>New Order</p>
                </a>
              </li>'; }

              elseif ($addorder === '0' & $neworder === '0') {
            echo ''; } ?>
            </ul>
          <?php if ($viewar === '1') {
           echo '<li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-file-invoice-dollar"></i>
              <p>
                Invoices
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
             <li class="nav-item">
                <a href="tables/open-invoices" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Open Invoces</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="tables/closed-invoices" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Closed Invoces</p>
                </a>
              </li>
             </ul>'; }
               elseif ($viewar === '0') {
                   echo ''; } ?>
            
             <?php if ($enterquote === '1') {
              echo '<li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-file-alt"></i>
              <p>
                Quotes
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="tables/view-quotes" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>View Quotes</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="pages/request-quote" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Request Quote</p>
                </a>
              </li>
             </ul>'; }
               elseif ($enterquote === '0') {
              echo ''; } ?>
          
           <?php if ( $showshipped === '1') {
            echo '<li class="nav-item">
            <a href="tables/shipments" class="nav-link">
              <i class="nav-icon fas fa-truck"></i>
              <p>
                Shipments
              </p>
            </a>
          </li>'; }
          elseif ($showshipped === '0') {
            echo ''; } ?>

            <?php if ($enterpickup === '1') {
            echo '<li class="nav-item">
            <a href="pages/request-pickup" class="nav-link">
              <i class="nav-icon fas fa-truck-loading"></i>
              <p>
                Request Pickup
              </p>
            </a>
          </li>'; }

          elseif ($enterpickup === '0') {
          echo ''; } ?>
          <?php if ($shopmail === '1') {
         echo '<li class="nav-item">
            <a href="tables/shop-mail-inbox" class="nav-link">
              <i class="nav-icon  fas fa-envelope-open-text"></i>
              <p>
                Shop Mail
              </p>
            </a>
          </li>'; } ?>
          <?php if ($showsigndocuments === 1) {
           echo '<li class="nav-item">
            <a href="tables/sign-documents-list" class="nav-link">
              <i class="nav-icon  fas fa-file-signature"></i>
              <p>
                Sign Documents
              </p>
            </a>
          </li>'; } ?>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
          </div><!-- /.col -->
          <div class="col-sm-6">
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
           echo '<a href="tables/open-orders">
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
          echo '<a href="tables/view-quotes"> 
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
          echo '<a href="tables/shipments">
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
          echo '<a href="tables/open-invoices">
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

     <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        
         <div class="row" style="display: flex; align-items: center; justify-content: center;">
           <?php if ($showopen === '1' & $showshipped === '1') {
          echo '<div class="col-md-6">
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">Order Information</h3>

                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                  <button type="button" class="btn btn-tool" data-card-widget="remove">
                    <i class="fas fa-times"></i>
                  </button>
                </div>
              </div>
              <div class="card-body">
                <div class="chart">
                  <canvas id="PieChart" style="min-height: 350px; height: 500px; max-height: 100%; max-width: 100%;"></canvas>
                </div>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>'; } ?>
          <!-- /.col (LEFT) -->
          <?php if ($viewar === '1') {
         echo '<div class="col-md-6">
            <!-- LINE CHART -->
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">Invoice Information</h3>

                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                  <button type="button" class="btn btn-tool" data-card-widget="remove">
                    <i class="fas fa-times"></i>
                  </button>
                </div>
              </div>
              <div class="card-body">
                <div class="chart">
                  <canvas id="BarChart" style="min-height: 350px; height: 500px; max-height: 100%; max-width: 100%;"></canvas>
                </div>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>'; } ?>
          <!-- /.col (RIGHT) -->
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
 
 <?php require_once __DIR__ . '/../src/handler/footer.php'; ?>

<!-- jQuery -->
<script src="plugins/jquery/jquery.min.js"></script>
<!-- jQuery UI 1.11.4 -->
<script src="plugins/jquery-ui/jquery-ui.min.js"></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
  $.widget.bridge('uibutton', $.ui.button)
</script>
<!-- Bootstrap 4 -->
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- ChartJS -->
<script src="plugins/chart.js/Chart.min.js"></script>
<!-- Sparkline -->
<script src="plugins/sparklines/sparkline.js"></script>
<!-- JQVMap -->
<script src="plugins/jqvmap/jquery.vmap.min.js"></script>
<script src="plugins/jqvmap/maps/jquery.vmap.usa.js"></script>
<!-- jQuery Knob Chart -->
<script src="plugins/jquery-knob/jquery.knob.min.js"></script>
<!-- daterangepicker -->
<script src="plugins/moment/moment.min.js"></script>
<script src="plugins/daterangepicker/daterangepicker.js"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
<!-- Summernote -->
<script src="plugins/summernote/summernote-bs4.min.js"></script>
<!-- overlayScrollbars -->
<script src="plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<!-- AdminLTE App -->
<script src="dist/js/adminlte.js"></script>
<script>
var ctx=document.getElementById('PieChart').getContext('2d');
            var chart = new Chart(ctx, {
            type: 'pie',
            data: {
            <?php if ($enterpickup === '0') { 
       echo 'labels: ["Open Orders", "Order Shipments in last 30 days"],';
       } 
       else {
        echo 'labels: ["Open Orders", "Order Pickup Requests in last 30 days", "Order Shipments in last 30 days"],';
       } ?> 
            datasets: [{
            label: "Top 5 Processes in Last 30 Days",
           <?php if ($enterpickup === '0') { 
        echo 'backgroundColor: ["#17a2b8", "#20c997"],';
       }
       else {
        echo 'backgroundColor: ["#17a2b8", "#20c997", "#dc3545"],';
      } ?>         
            <?php if ($enterpickup === '0') {
       echo 'data: ['.$row_count.', '.$row_count4.']';
      }
      else {
       echo 'data: ['.$row_count.', '.$row_count5.', '.$row_count4.']';
      } ?>
            }]
            },
            options: {
              responsive: true,
                legend: {
                  align: 'start',
                  position: 'top'
              }
            }
          });
</script>            
<script>
var ctx=document.getElementById('BarChart').getContext('2d');
            var chart = new Chart(ctx, {
            type: 'bar',
            data: {
            labels: ["Total Invoice Amount", "Total Paid Amount", "Last Payment Made"],
            datasets: [{
            label: "Dollars",
            backgroundColor: ['#f56954','#00a65a','#f39c12'],          
            data: [<?php echo $total; ?>, <?php echo $paid; ?>, <?php echo $lastpaid; ?> ],
            }]
            },
            options: {
                    title: {
                      display: true,
                      text: 'All information is in the last 30 days'
                    },

                    scales: {
                        yAxes: [{
                            ticks: {
                                beginAtZero: true
                            }
                        }]
                    },
              responsive: true,
              legend: {
                  display: false
              }
            }
          });
</script>
</body>
</html>
