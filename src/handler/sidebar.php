
<?php

echo '<!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>';
       if ($useroptions === 1) { 
      echo '<li class="nav-item d-none d-sm-inline-block">
        <a href="/../pages/user-options" class="nav-link">User Options</a>
      </li>'; }
      elseif ($useroptions === 0) {
                echo '';
                }      
      echo '<li class="nav-item d-none d-sm-inline-block">
        <a href="/../pages/Logout" class="nav-link">Logout</a>
      </li>
    </ul>
    <ul class="navbar-nav ml-auto">
      <li class="nav-item dropdown left">
       <a class="nav-link" data-toggle="dropdown" href="#">
        <i class="far fa-bell"></i>';
          if (!empty($num_of_docs) && $showsigndocuments === 1) {
        echo '<span class="badge badge-danger navbar-badge">'.$num_of_docs.'</span>
         </a>
          <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
           <span class="dropdown-item dropdown-header">Notifications</span>
            <div class="dropdown-divider"></div>
             <a href="/../tables/sign-documents-list" class="dropdown-item">
              <i class="fas fa-file-signature mr-2"></i> '.$num_of_docs.' Documents to Sign'; }
            echo '</a>
          </li>
        </ul>
  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="/../dashboard" class="brand-link">
      <img src="/../images/csi54x70.gif" alt="CSI Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light"><strong> Visual Net </strong></span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="/../images/user.png" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a>'.$_SESSION["username"].'</a>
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
            <ul class="nav nav-treeview">';
              if ($showopen ==='1') {
              echo '<li class="nav-item">
                <a href="/../tables/open-orders" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Open Orders</p>
                </a>
              </li>'; }
              elseif ($showopen === '0') {
              echo ''; }
              echo '<li class="nav-item">
                <a href="/../tables/past-orders" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Past Orders</p>
                </a>
              </li>';
               if ($addorder === '1') {
                echo '<li class="nav-item">
                <a href="/../pages/new-order" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>New Order</p>
                </a>
              </li>'; }

              elseif ($neworder === '1' & $addorder === '0') {
                echo '<li class="nav-item">
                <a href="/../tables/new-order-list" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Order Entry</p>
                </a>
              </li>';
              }

              elseif ($addorder === '0' & $neworder === '0') {
            echo ''; } 
            echo '</ul>';
           if ($viewar === '1') {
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
                <a href="/../tables/open-invoices" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Open Invoces</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="/../tables/closed-invoices" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Closed Invoces</p>
                </a>
              </li>
             </ul>'; }
               elseif ($viewar === '0') {
                   echo ''; }
            
              if ($enterquote === '1') {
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
                <a href="/../tables/view-quotes" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>View Quotes</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="/../pages/request-quote" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Request Quote</p>
                </a>
              </li>
             </ul>'; }
               elseif ($enterquote === '0') {
              echo ''; }
          
           if ( $showshipped === '1') {
            echo '<li class="nav-item">
            <a href="/../tables/shipments" class="nav-link">
              <i class="nav-icon fas fa-truck"></i>
              <p>
                Shipments
              </p>
            </a>
          </li>'; }
          elseif ($showshipped === '0') {
            echo ''; }

             if ($enterpickup === '1') {
            echo '<li class="nav-item">
            <a href="/../pages/request-pickup" class="nav-link">
              <i class="nav-icon fas fa-truck-loading"></i>
              <p>
                Request Pickup
              </p>
            </a>
          </li>'; }

          elseif ($enterpickup === '0') {
          echo ''; }

           if ($shopmail === '1') {
          echo '<li class="nav-item">
            <a href="/../tables/shop-mail-inbox" class="nav-link">
              <i class="nav-icon  fas fa-envelope-open-text"></i>
              <p>
                Shop Mail
              </p>
            </a>
          </li>'; } 
           if ($showsigndocuments === 1) {
           echo '<li class="nav-item">
            <a href="/../tables/sign-documents-list" class="nav-link">
              <i class="nav-icon  fas fa-file-signature"></i>
              <p>
                Sign Documents
              </p>
            </a>
          </li>'; } 
     echo '</nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>';
?>
