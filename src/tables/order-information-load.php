<?php

 $sql6= "select
customer_id
order_id,
load_id,
last_activity_date,
cp_total_net,
cp_total_qty,
load_status
from ORDER_LOAD,
ORDER_HEADER
where
ORDER_HEADER.order_id = ? and
ORDER_LOAD.order_id = ?";

  $params2 = array($order, $order);
  
  $result6 = sqlsrv_query( $conn, $sql6, $params2);

  if (!$result6){
    exit("Error in SQL");
  }

  $rowcheck = sqlsrv_has_rows( $result6 );

  
  while( $row = sqlsrv_fetch_array( $result6, SQLSRV_FETCH_ASSOC) ) {

    $status = $row['load_status'];
    $activity = $row['last_activity_date'];

    if ($status == "S"):
$load = 'Shipped Complete';

    elseif ($status == "I"):
$load = 'Invoiced';

    elseif ($status == "O"):
$load = 'Processing';

    elseif ($status == "D"):
$load = 'Processing Complete';

    elseif ($status == "H"):
$load = 'On Hold';

    elseif ($status == "P"):
$load = 'Shipped Partial';

    elseif ($status == "R"):
$load = 'Rework';

 endif;

 if ($activity != null) {
$activity = $row['last_activity_date']->format('m-d-Y');
    }
elseif ($activity === null) {
$activity = 'N/A';
    }

    echo '<tr><td> '.$row['load_id'].'
    </td><td> '.$row['cp_total_qty'].'
    </td><td> '.$row['cp_total_net'].'
    </td><td> '.$activity.' 
    </td><td> '.$load.'
    </td></tr>';

  }

?>