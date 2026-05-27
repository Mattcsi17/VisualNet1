<?php
            if($_GET['key'] && $_GET['token']) {
  
require_once __DIR__ . '/../../src/handler/customer_settings.php';
              
              $email = $_GET['key'];
              $token = $_GET['token'];
              
              $sql = "SELECT email_address, reset_link_token, exp_date FROM vn_security WHERE reset_link_token = ? and email_address = ?";

              $params = array($token, $email);

              $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );

              $result = sqlsrv_query( $conn, $sql, $params, $options );

              $row = sqlsrv_fetch_array( $result, SQLSRV_FETCH_ASSOC);

              $expdate = $row['exp_date'];

              $row_count = sqlsrv_num_rows( $result );
              
              $curDate = date("Y-m-d H:i:s");
              
              if ($row_count > 0) {
            
              if ($expdate >= $curDate) {


       } } else{
               $_SESSION['link'] = "error";
              }
            }
            ?>  