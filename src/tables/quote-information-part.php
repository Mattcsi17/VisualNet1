<?php

$CID = $_SESSION['Customer_ID'];
$quote = $_POST['quote'];


  $sql= "select
PRICE_PART.part_name,
PRICE_PART.part_description,
PRICE_PART.part_id,
PRICE_PART.part_qty,
PRICE_PART.part_each_wt,
PRICE_PART.part_total_wt,
QUOTE_HEADER.effective_date,
QUOTE_HEADER.expiration_date,
QUOTE_HEADER.rfq,
QUOTE_STRUCTURE.quote_id
from
PRICE_PART,
QUOTE_HEADER,
QUOTE_STRUCTURE
where
QUOTE_HEADER.cust_id = ? and
QUOTE_HEADER.quote_id = QUOTE_STRUCTURE.quote_id and
QUOTE_STRUCTURE.price_seqno = PRICE_PART.seqno and
QUOTE_HEADER.quote_id = ?";

  $params = array($CID, $quote);

  $result = sqlsrv_query( $conn, $sql, $params );

  if ($result === false) {
   die();
    header("Location: login");
  }

   
  while( $row = sqlsrv_fetch_array( $result, SQLSRV_FETCH_ASSOC) ) {
   
  $effective = $row['effective_date'];
  $expiration = $row['expiration_date'];


if ($effective !== null) {
  $effective = $row['effective_date']->format('m-d-Y');
}

if ($expiration !== null) {
  $expiration = $row['expiration_date']->format('m-d-Y');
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

if ($row['part_qty'] === null or 0 ) {
   $row['part_qty'] = 'N/A';
 }

if (strlen(trim($row['part_qty'])) === 0) {
   $row['part_qty'] = 'N/A';
 } 

if ($row['part_each_wt'] === null or 0 ) {
   $row['part_each_wt'] = 'N/A';
 }

if (strlen(trim($row['part_each_wt'])) === 0) {
   $row['part_each_wt'] = 'N/A';
 } 

if ($row['part_total_wt'] === null or 0 ) {
   $row['part_total_wt'] = 'N/A';
 }

if (strlen(trim($row['part_total_wt'])) === 0) {
   $row['part_total_wt'] = 'N/A';
 } 

if ($row['rfq'] === null or 0 ) {
   $row['rfq'] = 'N/A';
 }

if (strlen(trim($row['rfq'])) === 0) {
   $row['rfq'] = 'N/A';
 } 

if ($effective === null or 0 ) {
   $effective = 'N/A';
 }

if (strlen(trim($effective)) === 0) {
   $effective = 'N/A';
 }  

if ($expiration === null or 0 ) {
   $expiration = 'N/A';
 }

if (strlen(trim($expiration)) === 0) {
   $expiration = 'N/A';
 }   

   
   echo '<tr><td> '.$row['part_name'].'  
 </td><td> '.$row['part_description'].'
 </td><td> '.$row['part_qty'].'
 </td><td> '.$row['part_each_wt'].'
 </td><td> '.$row['part_total_wt'].'  
 </td><td> '.$row['rfq'].'
 </td><td> '.$effective.'
 </td><td> '.$expiration.'
 </td></tr>';

  }

?>