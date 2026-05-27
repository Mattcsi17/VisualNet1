<?php
  
$secure = false;
$httponly = true;
$samesite = 'lax';
$maxlifetime = time()+3600;

session_set_cookie_params([
            'lifetime' => $maxlifetime,
            'path' => '/',
            'domain' => $_SERVER['HTTP_HOST'],
            'secure' => $secure,
            'httponly' => $httponly,
            'samesite' => $samesite
        ]);


session_start();

 if  (!isset ($_SESSION["company"], $_SESSION["logout"])) {
   $_SESSION['landing_error'] = "error";
   header("Location: login");
   exit();
 }

 $company = $_SESSION["company"];
 $logout = $_SESSION["logout"];


require_once __DIR__ . '/customer_settings.php';


  if( $conn === false ) {
    $_SESSION['sql_con_error'] = "error";
    header("Location: login");
      die();
  }

if ( !isset($_POST['username'], $_POST['password']) ) {
   $_SESSION['form_error'] = "error";
    header("Location: login");
      die();
}
  
  $username = $_POST['username'];
  $password = $_POST['password'];
       
  $sql = "SELECT user_name, vn_password, cust_id, vn_user_key, email_address, vn_user_id, active FROM vn_security where user_name = ? and vn_password = ? or vn_user_id = ? and vn_password = ?";

  $params = array($username, $password, $username, $password);

  $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );

  $result = sqlsrv_query( $conn, $sql, $params, $options );

  $row = sqlsrv_fetch_array( $result, SQLSRV_FETCH_ASSOC);

  $active = $row['active'];
  $cust_id = $row['cust_id'];
  $vn_user_key = $row['vn_user_key'];
  $email_address = $row['email_address'];
  $vn_id = $row['vn_user_id'];
  $username = $row['user_name'];

  $row_count = sqlsrv_num_rows( $result );

  if ($active == 'N') {
    $_SESSION['deactive'] = "error";
    header("Location: login");
    exit();
  }

  if ($row_count > 0) {
    session_regenerate_id();
    $_SESSION['loggedin'] = TRUE;
    $_SESSION['username'] = $username;
    $_SESSION['Customer_ID'] = $cust_id;
    $_SESSION['Key'] = $vn_user_key;
    $_SESSION['email_address'] = $email_address;
    $_SESSION['vn_user_id'] = $vn_id;

    header('Location: dashboard');
  }
  else {
    $_SESSION['form_error'] = "error";
    header("Location: login");
    exit();   
  }

$value = 'Login';
setcookie("Login", $value, [
    'expires' => time()+3600,
    'path' => '/',
    'domain' => null,
    'secure' => false,
    'httponly' => true,
    'samesite' => 'lax',
]);

sqlsrv_close( $conn );

?>