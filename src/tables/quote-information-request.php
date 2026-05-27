<?php

$CID = $_SESSION['Customer_ID'];
$quote = $_POST['quote'];

$sql2= "select 
process_id,
rev
from
PRICE_HEADER
where
cust_id = ? and
quote_id = ?";

  $params2 = array($CID, $quote);
  
  $result2 = sqlsrv_query( $conn, $sql2, $params2);

  if (!$result2){
    exit("Error in SQL");
  }
  
  while( $row = sqlsrv_fetch_array( $result2, SQLSRV_FETCH_ASSOC) ) {

    


 if ($row['process_id'] === null or 0 ) {
   $row['process_id'] = 'N/A';
 }

 if (strlen(trim($row['process_id'])) === 0) {
   $row['process_id'] = 'N/A';
 }

 if ($row['rev'] === null or 0 ) {
   $row['rev']= 'N/A';
 }

 if (strlen(trim($row['rev'])) === 0) {
   $row['rev'] = 'N/A';
 }
   
    echo '<tr><td> '.$row['process_id'].'
    </td><td> '.$row['rev'].'
    </td></tr>';

  }

?>