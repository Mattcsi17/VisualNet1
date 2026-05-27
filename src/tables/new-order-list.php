<?php

  $CID = $_SESSION['Customer_ID'];

  $sql = "select SALESORDER_HEADER.order_id, po_number, entry_date, certs_req, part_id from SALESORDER_HEADER, SALESORDER_PART where part_seqno = 1 and SALESORDER_HEADER.order_id = SALESORDER_PART.order_id and customer_id = ? and order_type = 'V' and order_status = 'R' order by order_id desc";

  $params = array($CID);

  $result = sqlsrv_query( $conn, $sql, $params );

  if (!$result){
    exit("Error in SQL");
  }

  while( $row = sqlsrv_fetch_array( $result, SQLSRV_FETCH_ASSOC) ) {

  $order_id = $row['order_id'];
  $cert = $row['certs_req'];
  $PO = $row['po_number'];
  $entry_date = $row['entry_date']->format('m-d-Y');

  if ($cert === 'N') {
    $cert = 'No';
  }
  elseif ($cert === 'Y') {
    $cert = 'Yes';
  }

  if ($PO === null or 0) {
     $PO = 'N/A';
  }
  if (strlen(trim($PO)) == 0) {
        $PO = 'N/A';
  }

    echo '<tr><td> '.$row['order_id'].'
    </td><td> '.$PO.'
    </td><td> '.$entry_date.'
    </td><td> '.$cert.'
    </td><td> '.$row['part_id'].'
    </td><td style="width:100px"><form action="../handler/view-packing-slip" method="post" enctype="multipart/form-data" target="_blank" name="form2"><button type="submit" value="'.$row['order_id'].'" class="btn btn-primary order" name="packing_slip" id="packing_slip">View</button></form>';
      if ($order_cancel_name === 'Y') {
    echo '</td><td style="width:100px"><button type="button" value="'.$row['order_id'].'" class="btn btn-primary order" id="order" data-toggle="modal" data-target="#modal-default">Cancel</button>'; }
   echo '</td></tr>';
  }

?>