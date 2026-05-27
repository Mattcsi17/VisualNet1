<?php

$CID = $_SESSION['Customer_ID'];
$order = $_POST['order'];
$cert = 'Certification';
$i = 1;


require_once __DIR__ . '/../../src/handler/customer_settings_VA.php';

 if ($VA === 'No') {
   echo " ";
 }

else {


 $sql = "Select 
         t_document_index.document_id,
         t_document_index.order_id,
         t_document_index.customer_id,
         t_documents.document_ID,
         t_documents.document_type
         from
         t_document_index,
         t_documents
         where
         image is not null and
         t_document_index.document_ID = t_documents.document_ID and
         document_type = ? and            
         customer_id = ? and
         order_id = ?
         group by
         t_document_index.document_id,
         t_document_index.order_id,
         t_document_index.customer_id,
         t_documents.document_ID,
         t_documents.document_type
         order by t_document_index.document_id desc";         

  
  $params = array($cert, $CID, $order);

  $result = sqlsrv_query( $conn, $sql, $params);

  if (!$result){
    exit("Error in SQL");
  }

  $rowcheck = sqlsrv_has_rows( $result);

  if ($rowcheck === false) {
    echo '<tr><td style="width:120px"> '.$i++.' </td>
     <td style="width:120px">No certification for this order</td></tr>';
  }

  elseif ($rowcheck != false) {

  while( $row = sqlsrv_fetch_array( $result, SQLSRV_FETCH_ASSOC) ) {
   
    echo '<tr><td style="width:120px"> '.$i++.' </td>
     <td style="width:120px"> <form action="../handler/view-certification" target="BLANK_" method="post" enctype="multipart/form-data" name="form2"><button type="submit" class="btn btn-block btn-primary link" id="cert" value="'.$row['document_ID'].'" name="cert"> View </button></form></td></tr>';
  }
 }
}

?>