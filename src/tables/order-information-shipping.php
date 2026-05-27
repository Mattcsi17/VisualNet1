<?php

 $sql7= "select
order_id,
ship_seqno,
shipto_name,
shipment_date,
shipped_qty,
shipped_lbs,
shipped_containers
from
ORDER_SHIP
where
order_id = ?";


  $params3 = array($order);


  $result7 = sqlsrv_query( $conn, $sql7, $params3);


  if (!$result7){
    exit("Error in SQL");
  }

  $rowcheck = sqlsrv_has_rows( $result7 );

  if ($rowcheck === false) {
     echo '<tr><td> No shipment yet. 
     </td><td> N/A
    </td><td> N/A
    </td><td> N/A
    </td><td> N/A
    </td><td> N/A
    </td></tr>';
   }
   else {
   
  $i = 1;

  while( $row = sqlsrv_fetch_array( $result7, SQLSRV_FETCH_ASSOC) ) {
   
   
    echo '<tr><td>'.$i++.'           
    </td><td> '.$row['shipment_date']->format('m-d-Y').'
    </td><td> '.$row['shipto_name'].'
    </td><td> '.$row['shipped_qty'].' 
    </td><td> '.$row['shipped_lbs'].'
    </td><td> '.$row['shipped_containers'].' 
    </td></tr>';

  }
}

?>