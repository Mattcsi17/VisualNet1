 <?php

  session_start();

  require_once __DIR__ . '/../../src/handler/customer_settings.php';

  if( $conn === false ) {
      die();
    header("Location: login");
  }

$doc_id = $_POST['doc_id'];

$sql = "Select file_Name as name, file_data from vn_Document where vnDoc_Id = ?";

$params = array($doc_id);

$result = sqlsrv_query($conn, $sql, $params);

$row = sqlsrv_fetch_array( $result, SQLSRV_FETCH_ASSOC);

   $document = $row['file_data'];
   $document_name = $row['name'];

  
header("Cache-Control: maxage=1");

header("Pragma: public");

header('Content-type: application/pdf');
  
header('Content-Disposition: inline; filename="' . trim($document_name) . '"');

header("Content-Description: PHP Generated Data");
  
header('Content-Transfer-Encoding: binary');
  
header('Accept-Ranges: bytes');

ob_clean();

flush();
  
echo $document;
   
sqlsrv_close ($conn);

	?>