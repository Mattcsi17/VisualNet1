<?php

  $CID = $_SESSION['Customer_ID'];
  $INVC = 'n';
  
  $sql= "select top 250
  seqno, 
  order_id,
  inv_flag, 
  inv_date, 
  FORMAT(total_dollars, 'C') AS total_dollars, 
  FORMAT(paid_to_date_dollars, 'C') AS paid_to_date_dollars, 
  FORMAT(last_payment_dollars, 'C') AS last_payment_dollars,
  last_payment_date   
  from 
  INV_HEADER where cust_id = ? and 
  invoice_closed = ?
  order by order_id desc";

  $params = array($CID, $INVC);

  $result = sqlsrv_query( $conn, $sql, $params);

  if (!$result){
    exit("Error in SQL");
  }

  while( $row = sqlsrv_fetch_array( $result, SQLSRV_FETCH_ASSOC) ) {

    $lpddate = $row['last_payment_date'];
    $invdate = $row['inv_date'];


if ($lpddate !== null):
  $lpddate = $row['last_payment_date']->format('m-d-Y');
elseif ($lpddate == null):
  $lpddate = 'N/A';
endif;

if ($invdate !== null):
  $invdate = $row['inv_date']->format('m-d-Y');
elseif ($invdate == null):
  $invdate = 'N/A';
endif;

if ($row['inv_flag'] === "I"):
  $flag = 'Invoice';
elseif($row['inv_flag'] === "C"):
  $flag = 'Credit';
elseif($row['inv_flag'] === "P"):
  $flag = 'Pre-Priced';
endif;
   
   
    echo
    '<tr><td> '.$row['order_id'].'
    </td><td> '.$flag.'
    </td><td> '.$invdate.'
    </td><td> '.$row['total_dollars'].'
    </td><td> '.$row['paid_to_date_dollars'].'
    </td><td> '.$row['last_payment_dollars'].'
    </td><td> '.$lpddate.'
    </td><td style="width:100px"> <form action="order-information" method="post" enctype="multipart/form-data" name="form2"><button type="submit" class="btn btn-block btn-primary link" id="order" value="'.$row['order_id'].'" name="order"> View </button></form>
    </td></tr>';

  } 

?>