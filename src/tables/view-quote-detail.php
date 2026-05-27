<?php

$CID = $_SESSION['Customer_ID'];


  $sql= "select
quote_id,
effective_date,
expiration_date,
rfq
from
QUOTE_HEADER
where
cust_id = ?";

  $params = array($CID);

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
   
   
   echo '<tr><td> '.$row['quote_id'].'
 </td><td> '.$row['rfq'].'
 </td><td> '.$effective.'
 </td><td> '.$expiration.'
  </td><td style="width:100px"> <form action="quote-information" method="post" enctype="multipart/form-data" name="form2"><button type="submit" class="btn btn-block btn-primary link" id="quote" value="'.$row['quote_id'].'" name="quote"> View </button></form>
 </td></tr>';

  }
?>