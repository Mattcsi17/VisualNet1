<?php

$CID = $_SESSION['Customer_ID'];

$sql2= "select
part_name,
system_date_time,
part_number,
part_description,
qty,
each_wt,
total_wt,
respond_by_date,
rfq,
quote_id
from
VNQuoteRequest
where
customer_id = ?";

  $params2 = array($CID);
  
  $result2 = sqlsrv_query( $conn, $sql2, $params2);

  if (!$result2){
    exit("Error in SQL");
  }
  
  while( $row = sqlsrv_fetch_array( $result2, SQLSRV_FETCH_ASSOC) ) {

    $respond = $row['respond_by_date'];
    $SDT = $row['system_date_time']->format('m-d-Y');

    if ($respond !== null):
  $respond = $row['respond_by_date']->format('m-d-Y');
endif;

 if ($row['part_number'] === null or 0 ) {
   $row['part_number'] = 'N/A';
 }

 if (strlen(trim($row['part_number'])) === 0) {
        $row['part_number'] = 'N/A';
 }

 if ($row['part_name'] === null or 0 ) {
   $row['part_name'] = 'N/A';
 }

 if (strlen(trim($row['part_name'])) === 0) {
        $row['part_name'] = 'N/A';
 }

 if ($row['part_description'] === null or 0 ) {
   $row['part_description'] = 'N/A';
 }

 if (strlen(trim($row['part_description'])) === 0) {
        $row['part_description'] = 'N/A';
 }

 if ($row['qty'] === null or 0 ) {
   $row['qty'] = 'N/A';
 }

 if (strlen(trim($row['qty'])) === 0) {
        $row['qty'] = 'N/A';
 }

 if ($row['each_wt'] === null or 0 ) {
   $row['each_wt'] = 'N/A';
 }

 if (strlen(trim($row['each_wt'])) === 0) {
        $row['each_wt'] = 'N/A';
 }

 if ($row['total_wt'] === null or 0 ) {
   $row['total_wt'] = 'N/A';
 }

 if (strlen(trim($row['total_wt'])) === 0) {
        $row['total_wt'] = 'N/A';
 }

 if ($row['rfq'] === null or 0 ) {
   $row['rfq'] = 'N/A';
 }

 if (strlen(trim($row['rfq'])) === 0) {
        $row['rfq'] = 'N/A';
 }

 if ($respond === null or 0 ) {
   $respond = 'N/A';
 }

 if (strlen(trim($respond)) === 0) {
        $respond = 'N/A';
 }

 if ($SDT === null or 0 ) {
   $SDT = 'N/A';
 }

 if (strlen(trim($SDT)) === 0) {
        $SDT = 'N/A';
 }
   
    echo '<tr><td> '.$row['part_number'].'
    </td><td> '.$row['part_name'].'
    </td><td> '.$row['part_description'].'
    </td><td> '.$row['qty'].' 
    </td><td> '.$row['each_wt'].'
    </td><td> '.$row['total_wt'].'
    </td><td> '.$row['rfq'].'
    </td><td> '.$respond.'
    </td><td> '.$SDT.'
    </td></tr>';

  }

?>