<?php 

 session_start();

$currentpassword = "";
$newemail = "";

if (!isset($_POST['currentpassword'], $_POST['newemail'])) {
  $_SESSION['form_error'] = "error";
     header("Location: /../pages/user-options");
    die();
}

if (empty($_POST['currentpassword']) || empty($_POST['newemail'])) {
  $_SESSION['form_error'] = "error";
     header("Location: /../pages/user-options");
    die();
}

 require_once __DIR__ . '/../../src/handler/customer_settings.php';

  if( $conn === false ) {
      die();
    header("Location: login");
  }

$CID = $_SESSION['Customer_ID'];
$email = $_SESSION['email_address'];
$vn_id = $_SESSION['vn_user_id'];
$newemail = $_POST['newemail'];
$currentpassword = $_POST['currentpassword'];

if (strlen($newemail) > 50) {
   $_SESSION['email_len_error'] = "error";
     header("Location: /../pages/user-options");
    die();
}

$sql = "select 
vn_password 
from 
vn_security 
where 
cust_id = ? and 
vn_user_id = ? and 
vn_password = ?";

$params = array($CID, $vn_id, $currentpassword);

$options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );

$result = sqlsrv_query( $conn, $sql, $params, $options );

$row = sqlsrv_fetch_array( $result, SQLSRV_FETCH_ASSOC );

$row_count = sqlsrv_num_rows( $result );

if($row_count > 0) {

$sql = "update 
vn_security 
set 
email_address = ? 
where cust_id = ? and
vn_user_id = ? and 
email_address = ?";

$params = array($newemail, $CID, $vn_id, $email);

$result = sqlsrv_query( $conn, $sql, $params );

$_SESSION['email_address'] = $newemail;

sqlsrv_close( $conn );
$_SESSION['success_email'] = "success";
  header("Location: /../pages/user-options");
exit();
}

elseif ($row_count === 0) {
 sqlsrv_close( $conn );
  $_SESSION['pass_current_error2'] = "error";
  header("Location: /../pages/user-options");
  exit();
}


?>