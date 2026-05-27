<?php 

 session_start();

$currentpassword = "";
$newpassword = "";
$confirmpassword = "";

if (!isset($_POST['currentpassword'], $_POST['newpassword'], $_POST['confirmpassword'])) {
  $_SESSION['form_error'] = "error";
     header("Location: /../pages/user-options");
    die();
}

if (empty($_POST['currentpassword']) || empty($_POST['newpassword']) || empty($_POST['confirmpassword'])) {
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

$currentpassword = $_POST['currentpassword'];
$newpassword = $_POST['newpassword'];
$confirmpassword = $_POST['confirmpassword'];

if ($newpassword != $confirmpassword) {
   $_SESSION['pass_match_error'] = "error";
   header("Location: /../pages/user-options");
   die();
}

if (strlen($newpassword) > 10 or strlen($confirmpassword) > 10) {
   $_SESSION['password_len_error'] = "error";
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

$row = sqlsrv_fetch_array( $result, SQLSRV_FETCH_ASSOC);

$row_count = sqlsrv_num_rows( $result );

if($row_count > 0) {

$sql2 = "update 
vn_security 
set 
vn_password = ? 
where 
cust_id = ? and
vn_user_id = ?";

$params2 = array($newpassword, $CID, $vn_id);

$result2 = sqlsrv_query( $conn, $sql2, $params2 );

sqlsrv_close( $conn );
  $_SESSION['success'] = "success";
  header("Location: /../pages/user-options");
exit();
}

elseif ($row_count === 0) {
  sqlsrv_close( $conn );
    $_SESSION['pass_current_error'] = "error";
    header("Location: /../pages/user-options");
    exit();
}

?>