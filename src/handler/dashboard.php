<?php

$CID = $_SESSION['Customer_ID'];
$username = $_SESSION['username'];
$vn_user_key = $_SESSION['Key'];

  $sql = "SELECT * from ORDER_HEADER
where customer_id = ? and
order_status <> 'S' and
order_status <> 'I' and
order_status <> 'D' and
order_status <> 'O'";

  $sql2 = "Select
QUOTE_HEADER.quote_id,
QUOTE_HEADER.cust_id,
VNQuoteRequest.customer_id,
VNQuoteRequest.quote_id
from
QUOTE_HEADER,
VNQuoteRequest
where
VNQuoteRequest.customer_id = QUOTE_HEADER.cust_id and
VNQuoteRequest.customer_id = ? and
QUOTE_HEADER.cust_id = ? and
VNQuoteRequest.system_date_time > dateadd(day, -30, getdate()) and
VNQuoteRequest.quote_id is not null and
QUOTE_HEADER.quote_id = VNQuoteRequest.quote_id";

  $sql3 = "select * from INV_HEADER
where cust_id = ? and
invoice_closed = 'N'";

  $sql4 = "select
ORDER_HEADER.order_id,
ORDER_HEADER.customer_id,
ORDER_SHIP.shipment_date
from
ORDER_HEADER,
ORDER_SHIP,
ORDER_PART
where
ORDER_HEADER.order_id = ORDER_PART.order_id and
ORDER_PART.order_id = ORDER_SHIP.order_id and
ORDER_HEADER.customer_id = ? and
ORDER_SHIP.shipment_date > dateadd(day, -30, getdate())
group by 
ORDER_HEADER.order_id,
ORDER_HEADER.customer_id,
ORDER_SHIP.shipment_date";

  $sql5 = "select
dateadd(day, -30, getdate()),
customer_id,
system_date_time
from 
VN_PICKUP
where
customer_id = ? and
system_date_time > dateadd(day, -30, getdate())";

  $sql6 =" select
sum (total_ar_dollars) as total_ar_dollars,
sum (paid_to_date_dollars) as paid_to_date_dollars
from
INV_HEADER
where
cust_id = ? and
inv_date > dateadd(day, -30, getdate())";

  $sql7 = "select top 1
last_payment_dollars
from 
INV_HEADER
where
cust_id = ? and
last_payment_date > dateadd(day, -30, getdate())
order by last_payment_date desc";

$sql8 = "select *
  from
  vn_security
  where cust_id = ? and
  user_name = ? and
  vn_user_key = ?";

$params = array($CID);
$params2 = array($CID, $CID);
$params3 = array($CID);
$params4 = array($CID);
$params5 = array($CID);
$params6 = array($CID);
$params7 = array($CID);
$params8 = array($CID, $username, $vn_user_key);



$options = array( "Scrollable" => SQLSRV_CURSOR_KEYSET );

  $result = sqlsrv_query( $conn, $sql, $params, $options );
  $result2 = sqlsrv_query( $conn, $sql2, $params2, $options );
  $result3 = sqlsrv_query( $conn, $sql3, $params3, $options );
  $result4 = sqlsrv_query( $conn, $sql4, $params4, $options );
  $result5 = sqlsrv_query( $conn, $sql5, $params5, $options );
  $result6 = sqlsrv_query( $conn, $sql6, $params6 );
  $result7 = sqlsrv_query( $conn, $sql7, $params7 );
  $result8 = sqlsrv_query( $conn, $sql8, $params8 );
  

   $row_count = sqlsrv_num_rows( $result );
   $row_count2 = sqlsrv_num_rows( $result2 );
   $row_count3 = sqlsrv_num_rows( $result3 );
   $row_count4 = sqlsrv_num_rows( $result4 );
   $row_count5 = sqlsrv_num_rows( $result5 );
   
    $row = sqlsrv_fetch_array( $result6 );
    $total = $row['total_ar_dollars'];
    $paid = $row['paid_to_date_dollars'];

    $row2 = sqlsrv_fetch_array( $result7 );
    $lastpaid = $row2['last_payment_dollars'];

    $row3 = sqlsrv_fetch_array( $result8 );
    $showshipped = $row3['show_shipped_orders'];
    $showopen = $row3['show_open_orders'];
    $enterpickup = $row3['enter_pickup_request'];
    $enterquote = $row3['enter_quote_request'];
    $viewar = $row3['view_ar_account'];
    $showtracking = $row3['show_tracking'];
    $neworder = $row3['upload_order_files'];
    $addorder = $row3['allow_order_entry'];
    $useroptions = $row3['show_user_options'];
    $shopmail = $row3['allow_VS_email'];
    $showsigndocuments = $row3['show_sign_documents'];

    if ( !isset($useroptions)) {
        $useroptions = 0;
      }

    if ( !isset($showsigndocuments)) {
        $showsigndocuments = 0;
      }

      if ($showsigndocuments === 1) {

      $sql9 = "select cust_Pk from customer where Customer_ID = ?";

      $params9 = array($CID);

      $result9 = sqlsrv_query($conn, $sql9, $params9);

      $row4 = sqlsrv_fetch_array($result9);

      $cust_pk = $row4['cust_Pk'];  

      $sql10 = "Select file_Name as name, File_Data, vn_Document.vnDoc_Id, vn_Document_Sign.vnDoc_Id, cust_Pk from vn_Document, vn_Document_Sign where vn_Document.vnDoc_Id = vn_Document_Sign.vnDoc_Id and cust_Pk = ? and Active = 1 and sign_Date is null order by vn_Document_Sign.vnDoc_Id asc";

      $params10 = array($cust_pk);

      $result10 = sqlsrv_query($conn, $sql10, $params10, $options);    

    $num_of_docs = sqlsrv_num_rows($result10);

    if (empty($num_of_docs)) {
      $num_of_docs = 0;
    }   

  }
?>