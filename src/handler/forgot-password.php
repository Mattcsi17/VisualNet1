<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

session_start();

if(isset($_POST['password-reset-token']) && $_POST['email'])
{

require_once __DIR__ . '/../../src/handler/customer_settings.php';

  if( $conn === false ) {
      die( print_r( sqlsrv_errors(), true ));
  }
  
  $emailId = $_POST['email'];
  $active = 'Y';
  
       
  $sql="SELECT * FROM vn_security where email_address = ? and active = ?";

  $params = array($emailId, $active);

  $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );

  $result = sqlsrv_query( $conn, $sql, $params, $options );

  $row = sqlsrv_fetch_array( $result, SQLSRV_FETCH_ASSOC);

  $row_count = sqlsrv_num_rows( $result );

  if ($active == 'N') {
    $deactive = htmlspecialchars(urlencode("Your account has been deactivated"));
    header("Location: ../../../login?InvalidLogin=".$deactive);
    exit();
  }

  if ($row_count > 0) {
    
     $token = md5($emailId).rand(10,9999);
     $expFormat = mktime(
     date("H"), date("i"), date("s"), date("m") ,date("d")+1, date("Y")
     );
    $expDate = date("Y-m-d H:i:s", $expFormat);
    $sql="UPDATE vn_security set reset_link_token = ?, exp_date = ? WHERE email_address = ?";
    $params = array( $token, $expDate, $emailId );
    $update = sqlsrv_query($conn, $sql, $params);
    $link = "<a href='https://vn.visualshop.com/pages/forgot-password-reset?key=".$emailId."&token=".$token."'>Click To Reset password</a>";

    require 'PHPMailer-master/src/Exception.php';
    require 'PHPMailer-master/src/PHPMailer.php';
    require 'PHPMailer-master/src/SMTP.php';
    
    $mail = new PHPMailer(true);
    $mail->CharSet =  "utf-8";
    $mail->IsSMTP();
    // enable SMTP authentication
    $mail->SMTPAuth = true;                  
    // GMAIL username
    $mail->Username = "VisualNetNoReply@gmail.com";
    // GMAIL password
    $mail->Password = "dejrgcrbxmbukpqs";
    $mail->SMTPSecure = "ssl";  
    // sets GMAIL as the SMTP server
    $mail->Host = "smtp.gmail.com";
    // set the SMTP port for the GMAIL server
    $mail->Port = "465";
    $mail->From='VisualNetNoReply@gmail.com';
    $mail->FromName='Visual Net';
    $mail->AddAddress($emailId);
    $mail->Subject  =  'Reset Password';
    $mail->IsHTML(true);
    $mail->Body    = 'Click On This Link to Reset Password '.$link.'';
    if($mail->Send())
    {
    $_SESSION['success'] = "success";
    header("Location: /../pages/forgot-password");
    exit();
    }
  }else{
    $_SESSION['email_error'] = "error";
    header("Location: /../pages/forgot-password");
    exit();
  
  }
}


?>