<?php
  
session_start();

$full_name = "";
$imgdata = "";
$doc_id = "";

if (isset($_POST['signatureimg']) && !empty($_POST['signatureimg'])) {
  $imgdata = $_POST['signatureimg'];
}

if (isset($_POST['typesignatureimg']) && !empty($_POST['typesignatureimg'])) {
  $imgdata = $_POST['typesignatureimg'];
}

if (!isset($_POST['full_name'])) {
  $_SESSION['form_error'] = "error";
 header("Location: /../tables/sign-documents-list");
 die();
}

if (!isset($_POST['doc_id'], $imgdata)) {
  $_SESSION['fail'] = "error";
 header("Location: /../tables/sign-documents-list");
 die();
}

$doc_id = $_POST['doc_id'];
$full_name = $_POST['full_name'];

if (strlen($full_name) > 50) {
    $_SESSION['full_name_error'] = "error";
    header("Location: /../tables/sign-documents-list");
    die();
}

$imgdata = str_replace('data:image/png;base64,', '', $imgdata);
$imgdata = str_replace(' ', '+', $imgdata);


require_once __DIR__ . '/../../src/handler/customer_settings.php';

  if( $conn === false ) {
      die();
    header("Location: login");
  }

 $CID = $_SESSION['Customer_ID'];

 $sql = "Update vn_Document_Sign set signer_Name = ?, sign_Date = GETDATE(), sign_Signature = Convert(varbinary(max), ?) where vnDoc_Id = ?";

 $params = array($full_name, $imgdata, $doc_id);

 $result = sqlsrv_query($conn, $sql, $params);

 $_SESSION['success'] = "success";
 header("Location: /../tables/sign-documents-list");  

 
  
?>