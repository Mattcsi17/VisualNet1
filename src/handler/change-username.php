<?php 

session_start();

$currentpassword = "";
$newusername = "";

if (!isset($_POST['currentpassword'], $_POST['newusername'])) {
  $_SESSION['form_error'] = "error";
     header("Location: /../pages/user-options");
    die();
}

if (empty($_POST['currentpassword']) || empty($_POST['newusername'])) {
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
$username = $_SESSION['username'];
$vn_id = $_SESSION['vn_user_id'];
$currentpassword = $_POST['currentpassword'];
$newusername = $_POST['newusername'];

if (strlen($newusername) > 40) {
   $_SESSION['username_len_error'] = "error";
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
user_name = ? 
where cust_id = ? and
vn_user_id = ? and 
user_name = ?";

$params = array($newusername, $CID, $vn_id, $username);

$result = sqlsrv_query( $conn, $sql, $params );

$_SESSION['username'] = $newusername;

sqlsrv_close( $conn );
$_SESSION['success_username'] = "success";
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