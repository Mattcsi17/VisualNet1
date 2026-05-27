<?php

 $CID = $_SESSION['Customer_ID'];

$order = $_POST['order'];

  $sql5= "select
customer_id,
ORDER_PART.order_id,
ORDER_HEADER.order_id,
part_id,
part_name,
part_description,
part_total_qty,
part_total_weight
from
ORDER_PART,
ORDER_HEADER
where ORDER_HEADER.order_id = ORDER_PART.order_id and
ORDER_HEADER.order_id = ? and
ORDER_PART.order_id = ?";

  $params = array($order, $order);
  
  $result5 = sqlsrv_query( $conn, $sql5, $params);

  if (!$result5){
    exit("Error in SQL");
  }
  
  while( $row = sqlsrv_fetch_array( $result5, SQLSRV_FETCH_ASSOC) ) {
   
    echo '<tr><td> '.$row['part_id'].'
    </td><td> '.$row['part_name'].'
    </td><td> '.$row['part_description'].'
    </td><td> '.$row['part_total_qty'].' 
    </td><td> '.$row['part_total_weight'].' 
    </td></tr>';

  }

?>