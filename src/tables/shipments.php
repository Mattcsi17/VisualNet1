<?php

$CID = $_SESSION['Customer_ID'];
 
  
$sql = "select top 250
        ORDER_HEADER.order_id,
        ORDER_LOAD.load_id,
        packing_list_no,
        po_number,
        shipped_lbs,
        ORDER_LOAD.shipped_qty,
        ORDER_LOAD.shipped_status,
        last_ship,
        part_id,
        part_name,
        part_description
        from
        ORDER_HEADER,
        ORDER_LOAD,
        ORDER_PART
        where
        customer_id = ? and
        ORDER_HEADER.order_id = ORDER_LOAD.order_id and
        ORDER_HEADER.order_id = ORDER_PART.order_id and
        ORDER_LOAD.shipped_status <> 'N' and
        ORDER_LOAD.shipped_status <> ' '
        group by
        ORDER_HEADER.order_id,
        ORDER_LOAD.load_id,
        packing_list_no,
        po_number,
        shipped_lbs,
        ORDER_LOAD.shipped_qty,
        ORDER_LOAD.shipped_status,
        last_ship,
        part_id,
        part_name,
        part_description
        order by last_ship desc";


  $params = array($CID);
 
  $result = sqlsrv_query( $conn, $sql, $params );

  if (!$result){
    exit("Error in SQL");
  }
    
  while( $row = sqlsrv_fetch_array ($result) ) {

  $shipdate = $row['last_ship'];
  $ponum = $row['po_number'];
  $packnum = $row['packing_list_no'];
  $shipstaus = $row['shipped_status'];

if ($shipdate != null) {
  $shipdate = $row['last_ship']->format('m-d-Y');
 }
elseif ($shipdate === null) {
  $shipdate = 'N/A';
 }

 if ($ponum === null or 0) {
   $ponum = 'N/A';
 }
 if (strlen(trim($ponum)) == 0) {
        $ponum = 'N/A';
    }

 if ($packnum === null or 0) {
     $packnum = 'N/A';
 }
 if (strlen(trim($packnum)) == 0) {
        $packnum = 'N/A';
    }
 
 if ($shipstaus === 'C') {
     $shipstaus = 'Shipped Complete';
 }
 if ($shipstaus === 'P') {
     $shipstaus = 'Shipped Partial';
 }
   
    echo
    '<tr><td> '.$ponum.'
    </td><td> '.$packnum.'
    </td><td> '.$row['order_id'].'
    </td><td> '.$shipstaus.'
    </td><td> '.$row['part_id'].'
    </td><td style="word-wrap: break-word; max-width: 200px;"> '.$row['part_name'].'
    </td><td style="word-wrap: break-word; max-width: 200px;"> '.$row['part_description'].'
    </td><td> '.$row['shipped_qty'].'
    </td><td> '.$row['shipped_lbs'].'
    </td><td> '.$shipdate.'
    </td><td style="width:100px"> <form action="order-information" method="post" enctype="multipart/form-data" name="form2"><button type="submit" class="btn btn-block btn-primary link" id="order" value="'.$row['order_id'].'" name="order"> View </button></form>
    </td></tr>';

  }

?>