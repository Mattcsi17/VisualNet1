<?php 

  require_once __DIR__ . '/../../src/handler/customer_settings.php';

  if( $conn === false ) {
      die();
    header("Location: login");
  }

$CID = $_SESSION['Customer_ID'];

$sql = "select container_id from CONTAINER_TYPE";

$result = sqlsrv_query($conn, $sql);
  
  if (!$result){
    exit("Error in SQL");
  }

  while( $row = sqlsrv_fetch_array ($result) ) {

    $containers[] = $row;

  }

$sql2 = "select pp_part_id from PROCESS_PART where customer_id = ? and (IsNull(PROCESS_PART.inactive, 'N') <> 'Y') order by pp_part_id asc";

$params = array($CID);

$result2 = sqlsrv_query($conn, $sql2, $params);
  
  if (!$result2){
    exit("Error in SQL");
  }

  while( $row2 = sqlsrv_fetch_array ($result2) ) {

    $parts[] = $row2['pp_part_id'];


  }

$sql3 = "select process_code, pc_name from process_code where visualnet1_yn = 'Y'";

$result3 = sqlsrv_query($conn, $sql3);

if (!$result3){
    exit("Error in SQL");
  }

  while( $row3 = sqlsrv_fetch_array ($result3) ) {

    $processes[] = $row3['pc_name'];
    $codes[] = $row3['process_code'];

  } 

$sql4 = "select process_code, pc_name from process_code where visualnet2_yn = 'Y'";

$result4 = sqlsrv_query($conn, $sql4);

if (!$result4){
    exit("Error in SQL");
  }

  while( $row4 = sqlsrv_fetch_array ($result4) ) {

    $cases[] = $row4['pc_name'];
    $codes2[] = $row4['process_code'];

  }   

$sql5 = "select pc_name, process_code from process_code where visualnet3_yn = 'Y'";

$result5 = sqlsrv_query($conn, $sql5);

if (!$result5){
    exit("Error in SQL");
  }

  while( $row5 = sqlsrv_fetch_array ($result5) ) {


    $special_processes[] = $row5['pc_name'];
    $codes3[] = $row5['process_code'];


  } 

$sql6 = "select seqno from PROCESS_PART where customer_id = ? and (IsNull(PROCESS_PART.inactive, 'N') <> 'Y') order by pp_part_id asc";

$params6 = array($CID);

$result6 = sqlsrv_query($conn, $sql6, $params6);
  
  if (!$result6){
    exit("Error in SQL");
  }

  while( $row6 = sqlsrv_fetch_array ($result6) ) {

    $seqnos[] = $row6['seqno'];

  }   
?>