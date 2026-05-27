

<?php

session_start();

if (!isset($_POST['newpassword'], $_POST['confirmpassword'])) {
  $_SESSION['form_error'] = "error";
     header("Location: {$_REQUEST["destination"]}");
    die();
}

if (empty($_POST['newpassword']) || empty($_POST['confirmpassword'])) {
  $_SESSION['form_error'] = "error";
     header("Location: {$_REQUEST["destination"]}");
    die();
}

if (strlen($_POST['newpassword']) > 10 or strlen($_POST['confirmpassword']) > 10) {
   $_SESSION['pass_len_error'] = "error";
     header("Location: {$_REQUEST["destination"]}");
    die();
}

if ($_POST['newpassword'] != $_POST['confirmpassword']) {
  $_SESSION['pass_match_error'] = "error";
     header("Location: {$_REQUEST["destination"]}");
    die();
}


if(isset($_POST['newpassword']) && $_POST['reset_link_token'] && $_POST['email'])
{
 
require_once __DIR__ . '/../../src/handler/customer_settings.php';


  if( $conn === false ) {
      die( print_r( sqlsrv_errors(), true ));
  }
  
  $emailId = $_POST['email'];
  $token = $_POST['reset_link_token'];
  $password = $_POST['newpassword'];
  $expdate = null;

  
  $sql = "SELECT * FROM vn_security WHERE reset_link_token = ? and email_address = ?";

  $params = array($token, $emailId);

  $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );

  $result = sqlsrv_query( $conn, $sql, $params, $options );

  $row = sqlsrv_fetch_array( $result, SQLSRV_FETCH_ASSOC);

  $row_count = sqlsrv_num_rows( $result );
   
   if($row_count > 0){
      
      $sql2 = "UPDATE vn_security set vn_password = ?, reset_link_token = ?, exp_date = ? WHERE email_address = ?";
      $params2 = array($password, $token, $expdate, $emailId);
      $result2 = sqlsrv_query($conn, $sql2, $params2);
       $_SESSION['pass_update_success'] = "success";
       header("Location: /../login");
      exit();
   }

   elseif ($row_count === 0 ) {
    $_SESSION['pass_update_fail'] = "error";
    header("Location: /../pages/forgot-password");
    exit();
      }      

}




?>