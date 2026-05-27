 <?php

  session_start();

  require_once __DIR__ . '/../../src/handler/customer_settings_VA.php';

  $CID = $_SESSION['Customer_ID'];
  $invoicenum = $_POST['invoice'];
  $invoice = 'invoice';
  
  $sql = "Select 
t_document_index.document_id,
t_document_index.customer_id,
t_documents.document_ID,
t_documents.document_type,
t_documents.image
from
t_document_index,
t_documents
where
image is not null and
t_document_index.document_ID = t_documents.document_ID and
document_type = ? and            
customer_id = ? and
t_documents.document_ID = ?";

 $params = array($invoice, $CID, $invoicenum);

 $result = sqlsrv_query( $conn, $sql, $params );


 $row = sqlsrv_fetch_array ($result);

 if ($row['image'] == null):
    echo 'No invoice for this order.';
    die();
    endif;

$file = $row['image'];
$filename = 'Invoice.pdf';
  
header("Cache-Control: maxage=1");

header("Pragma: public");

header('Content-type: application/pdf');
  
header('Content-Disposition: inline; filename="' . $filename . '"');

header("Content-Description: PHP Generated Data");
  
header('Content-Transfer-Encoding: binary');
  
header('Accept-Ranges: bytes');

ob_clean();

flush();
  
echo $file;
   
sqlsrv_close ($conn);

	?>