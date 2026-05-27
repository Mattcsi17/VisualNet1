<?php

$CID = $_SESSION['Customer_ID'];
$comp = $_SESSION['company'];
$order = $_POST['order'];

require_once __DIR__ . '/../../src/handler/customer_settings.php';

if ($comp ==='peening') {

 $sql5 = "Select
          order_comments_long
          from
          ORDER_HEADER
          where
          order_id = ?";

  $params = array($order, $order);
  
  $result5 = sqlsrv_query( $conn, $sql5, $params);

  if (!$result5){
    exit("Error in SQL");
  }
  
  while( $row = sqlsrv_fetch_array( $result5, SQLSRV_FETCH_ASSOC) ) {

    $note = $row['order_comments_long'];

    if ($note === null) {
      $note = 'No note for this order.';
    }
   
  echo '<div class="col-md-3">
<div class="card card-success">
<div class="card-header">
<h3 class="card-title">Order Note</h3>
<div class="card-tools">
<button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
</button>
</div>

</div>

<div class="card-body">
'.$note.'
</div>

</div>

</div>';

 }
  }


?>