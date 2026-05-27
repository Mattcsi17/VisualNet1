<?php
session_start();
  
// Get the user id 
$seqno = $_REQUEST['seqno'];
  
// Database connection
require_once __DIR__ . '/../../src/handler/customer_settings.php';
  
    $CID = $_SESSION['Customer_ID'];
   
    $sql = "select dimension1, dimension3, dim2_string, pp_part_name, pp_part_descript from process_part where customer_id = ? and seqno = ?";

    $params = array($CID, $seqno);
  
    $result = sqlsrv_query($conn, $sql, $params);

    $row = sqlsrv_fetch_array ($result);

    $size = $row["dimension1"];
    $thick = $row["dimension3"];
    $length = $row["dim2_string"];
    $part_name = $row["pp_part_name"];
    $part_desc = $row["pp_part_descript"];

  
// Store it in a array
$result_array = array("$size", "$thick", trim("$length"), trim("$part_name"),trim("$part_desc"));
  
// Send in JSON encoded form
$myJSON = json_encode($result_array);
echo $myJSON;

?>