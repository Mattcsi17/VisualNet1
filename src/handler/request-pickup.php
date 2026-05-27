
<?php
  
 session_start();

 $Contact = "";
 $RDT = "";
 $ConType = "";
 $ConNumber = "";
 $EWC = "";
 $ConType2 = "";
 $ConNumber2 = "";
 $EWC2 = "";
 $ConType3 = "";
 $ConNumber3 = "";
 $EWC3 = "";
 $PickupIns = "";
 $Comments = "";
 $CID = "";
 $Status = "";
 $RDTdate = "";


if (!isset($_POST['Contact'], $_POST['RDT'], $_POST['ConType'], $_POST['ConNumber'], $_POST['EWC'])) {
  $_SESSION['form_error'] = "error";
     header("Location: /../pages/request-pickup");
    die();
}

if (empty($_POST['Contact']) || empty($_POST['RDT']) || empty($_POST['ConType']) || empty($_POST['ConNumber']) || empty($_POST['EWC'])) {
  $_SESSION['form_error'] = "error";
     header("Location: /../pages/request-pickup");
    die();
}

 $Contact = $_POST['Contact'];
 $RDT = $_POST['RDT'];
 $ConType = $_POST['ConType'];
 $ConNumber = $_POST['ConNumber'];
 $EWC = $_POST['EWC'];
 $ConType2 = $_POST['ConType2'];
 $ConNumber2 = $_POST['ConNumber2'];
 $EWC2 = $_POST['EWC2'];
 $ConType3 = $_POST['ConType3'];
 $ConNumber3 = $_POST['ConNumber3'];
 $EWC3 = $_POST['EWC3'];
 $PickupIns = $_POST['PickupIns'];
 $Comments = $_POST['Comments'];
 $CID = $_SESSION['Customer_ID'];
 $Status = 'o';
 $RDTdate = date('Y-m-d H:i:s', strtotime($RDT));

 if (strlen($Contact) > 40) {
    $_SESSION['contact_name_error'] = "error";
    header("Location: /../pages/request-pickup");
    die();
}

if (strlen($ConType) > 20 or strlen($ConType2) > 20 or strlen($ConType3) > 20) {
   $_SESSION['contype_name_error'] = "error";
   header("Location: /../pages/request-pickup");
   die();
}

if (strlen($ConNumber) > 8 or strlen($ConNumber2) > 8 or strlen($ConNumber3) > 8) {
   $_SESSION['connumber_name_error'] = "error";
   header("Location: /../pages/request-pickup");
   die();
}

if (strlen($EWC) > 8 or strlen($EWC2) > 8 or strlen($EWC3) > 8) {
   $_SESSION['ewc_name_error'] = "error";
   header("Location: /../pages/request-pickup");
   die();
}

if (strlen($PickupIns) > 255 or strlen($Comments) > 255) {
   $_SESSION['textfield_name_error'] = "error";
   header("Location: /../pages/request-pickup");
   die();
}
 
 require_once __DIR__ . '/../../src/handler/customer_settings.php';

  if( $conn === false ) {
      die();
    header("Location: login");
  }

  $sql = "insert into VN_PICKUP (
 customer_id,
 system_date_time,
 requested_pickup_date_time,
 contact,
 comments,
 pickup_instructions,
 container_type1,
 container_number1,
 container_lbs1,
 container_type2,
 container_number2,
 container_lbs2,
 container_type3,
 container_number3,
 container_lbs3,
 status) 
values (
?,
GETDATE(),
?, 
?, 
?,
?,
?,
?,
?,
?,
?,
?,
?,
?,
?,
?)";

$params = array($CID, $RDTdate, $Contact, $Comments, $PickupIns, $ConType, $ConNumber, $EWC, $ConType2, $ConNumber2, $EWC2, $ConType3, $ConNumber3, $EWC3, $Status);

$result = sqlsrv_query( $conn, $sql, $params );

if( $result === false ) {
     die();
$_SESSION['fail'] = "error";
header('Location: /../pages/request-pickup');
  }

sqlsrv_close( $conn );

 $_SESSION['success'] = "success";
 header("Location: /../pages/request-pickup");  

?>

