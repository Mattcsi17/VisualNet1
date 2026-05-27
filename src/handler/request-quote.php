<?php
  
  session_start();

 $PartNumber = "";
 $PartName = "";
 $PartDisc = "";
 $Quanity = "";
 $EachWt = "";
 $TotalWt = "";
 $Material = "";
 $Cert = "";
 $SpecNum = "";
 $Revision = "";
 $ProcessReq = "";
 $SpecialHand = "";
 $SpecialIns = "";
 $RFQNum = "";
 $RTD = "";
 $RepeatWork = "";
 $IfRepeat = "";
 $RespondBy = "";
 $RespondByDate = "";
 $Key = "";
 $CustomerID = "";

 if (!isset($_POST['PartNumber'], $_POST['ProcessReq'])) {
  $_SESSION['form_error'] = "error";
     header("Location: /../pages/request-quote");
    die();
}

 if (empty($_POST['PartNumber']) || empty($_POST['ProcessReq'])) {
  $_SESSION['form_error'] = "error";
     header("Location: /../pages/request-quote");
    die();
}


  require_once __DIR__ . '/../../src/handler/customer_settings.php';


  if( $conn === false ) {
      die();
    header("Location: login");
  }

 if (isset($_POST['submit'])) {
   
 $PartNumber = $_POST['PartNumber'];
 $PartName = $_POST['PartName'];
 $PartDisc = $_POST['PartDisc'];
 $Quanity = $_POST['Quanity'];
 $EachWt = $_POST['EachWt'];
 $TotalWt = $_POST['TotalWt'];
 $Material = $_POST['Material'];
 $Cert = $_POST['Cert'];
 $SpecNum = $_POST['SpecNum'];
 $Revision = $_POST['Revision'];
 $ProcessReq = $_POST['ProcessReq'];
 $SpecialHand = $_POST['SpecialHand'];
 $SpecialIns = $_POST['SpecialIns'];
 $RFQNum = $_POST['RFQNum'];
 $RTD = $_POST['RTD'];
 $RepeatWork = $_POST['RepeatWork'];
 $IfRepeat = $_POST['IfRepeat'];
 $RespondBy = $_POST['RespondBy'];
 $RespondByDate = $_POST['RespondByDate'];
 $Key = $_SESSION['Key'];
 $CustomerID = $_SESSION['Customer_ID'];

 if (strlen($PartNumber) > 40) {
   $_SESSION['part_num_len_error'] = "error";
     header("Location: /../pages/request-quote");
    die();
}

 if (strlen($PartName) > 50) {
   $_SESSION['part_name_len_error'] = "error";
     header("Location: /../pages/request-quote");
    die();
}

 if (strlen($PartDisc) > 90) {
   $_SESSION['part_desc_len_error'] = "error";
     header("Location: /../pages/request-quote");
    die();
}

 if (strlen($Quantity) > 15) {
   $_SESSION['Qty_len_error'] = "error";
     header("Location: /../pages/request-quote");
    die();
}

 if (strlen($EachWt) > 15) {
   $_SESSION['EachWt_len_error'] = "error";
     header("Location: /../pages/request-quote");
    die();
}

 if (strlen($TotalWt) > 15) {
   $_SESSION['TotalWt_error'] = "error";
     header("Location: /../pages/request-quote");
    die();
}

 if (strlen($Material) > 22) {
   $_SESSION['Material_error'] = "error";
     header("Location: /../pages/request-quote");
    die();
}

 if (strlen($SpecNum) > 60) {
   $_SESSION['SpecNum_error'] = "error";
     header("Location: /../pages/request-quote");
    die();
}

 if (strlen($Revision) > 4) {
   $_SESSION['Revision_error'] = "error";
     header("Location: /../pages/request-quote");
    die();
}

 if (strlen($ProcessReq) > 255) {
   $_SESSION['process_error'] = "error";
     header("Location: /../pages/request-quote");
    die();
}

if (strlen($SpecialHand) > 255) {
   $_SESSION['special_hand_error'] = "error";
     header("Location: /../pages/request-quote");
    die();
}

if (strlen($SpecialIns) > 255) {
   $_SESSION['special_ins_error'] = "error";
     header("Location: /../pages/request-quote");
    die();
}

if (strlen($RFQNum) > 12) {
   $_SESSION['rfq_error'] = "error";
     header("Location: /../pages/request-quote");
    die();
}

if (strlen($RTD) > 8) {
   $_SESSION['rtd_error'] = "error";
     header("Location: /../pages/request-quote");
    die();
} 

if (strlen($IfRepeat) > 24) {
   $_SESSION['if_repeat_error'] = "error";
     header("Location: /../pages/request-quote");
    die();
}

if (empty($RespondByDate)) {
     $RespondByDate = null;
 }

 $totalfiles = count($_FILES['file']['name']);

$errorIndex = count(array_filter($_FILES['file']['name']));

print_r($errorIndex);
if ($errorIndex > "0") {
       // Looping over all files
       for($i=0;$i<$totalfiles;$i++){


       $filename = $_FILES['file']['name'][$i];
       

      $tempname = $_FILES['file']['tmp_name'][$i];

      $ext = pathinfo($filename, PATHINFO_EXTENSION);
if ($ext !== 'jpg' && $ext !== 'png' && $ext !== 'jpeg' && $ext !== 'bmp' && $ext !== 'pdf'):
   $Error = urlencode("Error: Attachmnet file type incorrect.");
header("Location: ../layout/request-quote?Error=".$Error);
die();
endif;
}
}    

    $sql = "insert into VNQuoteRequest (
customer_id,
vn_user_key,
system_date_time,
part_number, 
part_name, 
part_description, 
qty, 
each_wt, 
total_wt, 
material, 
certifications, 
spec_number, 
spec_revision, 
process_required, 
special_handling, 
special_instructions, 
rfq, 
turnaround_days_requested, 
repeat_work, 
if_repeat_about_when, 
respond_by_method,
respond_by_date,
request_open) 
values (
?,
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
?,
?,
?,
?,
?,
?,
1)";

$params = array($CustomerID, $Key, $PartNumber, $PartName, $PartDisc, $Quanity, $EachWt, $TotalWt, $Material, $Cert, $SpecNum, $Revision, $ProcessReq, $SpecialHand, $SpecialIns, $RFQNum, $RTD, $RepeatWork, $IfRepeat, $RespondBy, $RespondByDate);

$result = sqlsrv_query($conn, $sql, $params);
 

$totalfiles = count($_FILES['file']['name']);

$errorIndex = count(array_filter($_FILES['file']['name']));

print_r($errorIndex);
if ($errorIndex > "0") {
       // Looping over all files
       for($i=0;$i<$totalfiles;$i++){


       $filename = $_FILES['file']['name'][$i];
       

      $tempname = $_FILES['file']['tmp_name'][$i];

      $ext = pathinfo($filename, PATHINFO_EXTENSION);
if ($ext !== 'jpg' && $ext !== 'png' && $ext !== 'jpeg' && $ext !== 'bmp' && $ext !== 'pdf'):
   $Error = urlencode("Error: Attachmnet file type incorrect.");
header("Location: ../layout/request-quote?Error=".$Error);
die();
endif;
       
      $imgData = ( file_get_contents($_FILES['file']['tmp_name'][$i]));

      $data = unpack("H*hex", $imgData);
        



      $query = "SELECT top 1 qseqno FROM VNQuoteRequest order by qseqno desc";

      $stmt = sqlsrv_query($conn, $query);

      if( sqlsrv_fetch( $stmt ) === false) {
           die();
      }

      $col1 = sqlsrv_get_field( $stmt, 0);
      $col2 = $col1;

      $a2 = $i + 1;

      $insert = "insert into VNQuoteRequest_Files (
      qseqno,
      file_seqno,
      file_name,
      file_image)
      values (
      '$col2',
      '$a2',
      '$filename',
      CONVERT(varbinary(max), 
      0x".$data['hex']."))";



          
      $result2 = sqlsrv_query($conn, $insert);

      
      }
      }
      }

      sqlsrv_close( $conn );

      $_SESSION['success'] = "success";
      header('Location: /../pages/request-quote');
  
?>