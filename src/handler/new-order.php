<?php 

 session_start();

 if (!isset($_POST['PONum'])) {
  $_SESSION['form_error'] = "error";
     header("Location: /../pages/new-order");
    die();
}

if (empty($_POST['PONum'])) {
  $_SESSION['form_error'] = "error";
     header("Location: /../pages/new-order");
    die();
}

  require_once __DIR__ . '/../../src/handler/customer_settings.php';

  if( $conn === false ) {
      die();
    header("Location: login");
  }

$CID = $_SESSION['Customer_ID'];

$PONum = $_POST['PONum'];

if (strlen($PONum) > 9) {
   $_SESSION['po_error'] = "error";
     header("Location: /../pages/new-order");
    die();
}

if(isset($_POST['submit'])){
 // Count total uploaded files
 $totalfiles = count($_FILES['file']['name']);

 // Looping over all files

 for($i=0;$i<$totalfiles;$i++){
 $filename = $_FILES['file']['name'][$i];

 $tempname = $_FILES['file']['tmp_name'][$i];

 $ext = pathinfo($filename, PATHINFO_EXTENSION);
if ($ext !== 'jpg' && $ext !== 'png' && $ext !== 'jpeg' && $ext !== 'bmp' && $ext !== 'pdf' && $ext !== 'csv'):
   $_SESSION['file_type'] = "error";
   header("Location: /../pages/new-order");
die();
endif;

   
$imgData = ( file_get_contents($_FILES['file']['tmp_name'][$i]));
$data = unpack("H*hex", $imgData);

    
    // Image db insert sql
    $insert = "INSERT into 
    vn_purchase_orders (
    po_number,
    entry_date, 
    customer_id, 
    file_name, 
    file_image, 
    file_viewed) 
    values (
    ?,
    getdate(), 
    ?, 
    ?, 
    CONVERT(varbinary(max), 
    0x".$data['hex']."), 
    'N')";

    $params = array($PONum, $CID, $filename);

    
    if(sqlsrv_query($conn, $insert, $params)){
      $_SESSION['success'] = "success";
      header("Location: /../pages/new-order");
 }
 else{
   $_SESSION['fail'] = "error";
   header("Location: /../pages/new-order");;
 }
}
}

?>