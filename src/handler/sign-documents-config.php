<?php

require_once __DIR__ . '/../../src/handler/customer_settings.php';

  if( $conn === false ) {
      die();
    header("Location: login");
  }

$CID = $_SESSION['Customer_ID'];
$username = $_SESSION['username'];
$vn_user_key = $_SESSION['Key'];

$sql = "select cust_Pk from customer where Customer_ID = ?";

$params = array($CID);

$result = sqlsrv_query($conn, $sql, $params);

$row = sqlsrv_fetch_array( $result, SQLSRV_FETCH_ASSOC);

   $cust_pk = $row['cust_Pk'];

$doc_id = $_POST['doc_id'];   

$sql = "Select file_Name as name, file_data from vn_Document where vnDoc_Id = ?";

$params = array($doc_id);

$result = sqlsrv_query($conn, $sql, $params);

$row = sqlsrv_fetch_array( $result, SQLSRV_FETCH_ASSOC);

$file_data = base64_encode($row['file_data']);



?>