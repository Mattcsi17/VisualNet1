<?php

  $CID = $_SESSION['Customer_ID'];
  $username = $_SESSION['username'];
 
  //SQL Querry
$sql= "SELECT top 250
po_number,
ORDER_HEADER.order_id,
ORDER_HEADER.packing_list_no,
part_id,
part_name,
part_description,
entry_date,
requested_date,
cp_total_qty,
cp_total_gross,
ORDER_LOAD.shipped_qty,
shipped_lbs,
order_status
from 
ORDER_HEADER,
ORDER_PART,
ORDER_LOAD
where 
ORDER_HEADER.order_id = ORDER_PART.order_id and
ORDER_HEADER.order_id = ORDER_LOAD.order_id and
customer_id = ? and 
ORDER_HEADER.order_status <> 'R' and 
ORDER_HEADER.order_status <> 'G' and 
ORDER_HEADER.order_status <> 'N' and
ORDER_HEADER.order_status <> 'C' and 
ORDER_HEADER.order_status <> 'O' and
ORDER_HEADER.order_status <> 'P' and  
ORDER_HEADER.order_status <> 'D'
group by 
po_number,
ORDER_HEADER.order_id,
ORDER_HEADER.packing_list_no,
part_id,
part_name,
part_description,
entry_date,
requested_date,
cp_total_qty,
cp_total_gross,
ORDER_LOAD.shipped_qty,
shipped_lbs,
order_status
order by entry_date desc";


  $params = array($CID);
  
  $result = sqlsrv_query( $conn, $sql, $params );
  

  if (!$result){
    exit("Error in SQL");
  }
   
  
  while( $row = sqlsrv_fetch_array ($result) ) {

    $reqdate = $row['requested_date'];
    $entdate = $row['entry_date'];
    $status = $row['order_status'];
    $ponum = $row['po_number'];
    $packingList = $row['packing_list_no'];

    
    if ($status === 'S') {
$status = 'Shipped Complete';
 }
    if ($status === 'I') {
$status = 'Invoiced';
 }

 if ($ponum === null or 0 ) {
   $ponum = 'N/A';
 }

 if (strlen(trim($ponum)) === 0) {
        $ponum = 'N/A';
 }

 if ($packingList === null or 0 ) {
   $packingList = 'N/A';
 }

 if (strlen(trim($packingList)) === 0) {
        $packingList = 'N/A';
 }


    if ($reqdate !== null):
$reqdate = $row['requested_date']->format('m-d-Y');
elseif ($reqdate == null):
  $reqdate = 'N/A';
endif;

if ($entdate !== null):
  $entdate = $row['entry_date']->format('m-d-Y');
elseif ($entdate == null):
  $entdate = 'N/A';
endif;
   

    echo '<tr><td> '.$ponum.'
    </td><td> '.$row['order_id'].'
    </td><td> '.$packingList.'
    </td><td> '.$status.'
    </td><td> '.$row['part_id'].'
    </td><td style="word-wrap: break-word; max-width: 200px;"> '.$row['part_name'].'
    </td><td style="word-wrap: break-word; max-width: 200px;"> '.$row['part_description'].'
    </td><td> '.$row['cp_total_qty'].'
    </td><td> '.$row['shipped_qty'].' 
    </td><td> '.$row['cp_total_gross'].' lbs
    </td><td> '.$row['shipped_lbs'].' lbs
    </td><td> '.$entdate.' 
    </td><td> '.$reqdate.' 
    </td><td style="width:100px"> <form action="order-information" method="post" enctype="multipart/form-data" name="form2"><button type="submit" class="btn btn-block btn-primary link" id="order" value="'.$row['order_id'].'" name="order"> View </button></form>
    </td></tr>';

  }

?>