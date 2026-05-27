<?php

 require_once __DIR__ . '/../../src/handler/customer_settings.php';

  if( $conn === false ) {
      die();
    header("Location: login");
  }

$CID = $_SESSION['Customer_ID'];

$sql = "select cust_Pk from customer where Customer_ID = ?";

$params = array($CID);

$result = sqlsrv_query($conn, $sql, $params);

$row = sqlsrv_fetch_array( $result, SQLSRV_FETCH_ASSOC);

   $cust_pk = $row['cust_Pk'];

$sql = "Select file_Name as name, File_Data, vn_Document_Sign.vnDoc_Id, signer_Name, sign_Date from vn_Document, vn_Document_Sign where vn_Document.vnDoc_Id = vn_Document_Sign.vnDoc_Id and cust_Pk = ? and Active = 1 and archived_on is null and sign_Date is not null order by vn_Document_Sign.vnDoc_Id asc";

$params = array($cust_pk);

$result = sqlsrv_query($conn, $sql, $params);

while ($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)) {
   
    $file_data = $row['File_Data'];
    $doc_id = $row['vnDoc_Id'];
    $doc_name = $row['name'];
    $sign_date = $row['sign_Date']->format('m-d-Y');
    $signer_name = $row['signer_Name'];

    echo '<tr><td>' .$doc_name.
    '</td><td>' .$signer_name.
    '</td><td>' .$sign_date.
    '</td><td style="width:130px"><form action="/../handler/view-document" target="_blank" method="post" enctype="multipart/form-data" name="form2"><button style="width:100px" type="submit" value="' .$doc_id. '" class="btn btn-primary order" name="doc_id" id="doc_id">View</button></form>
    </td></tr>';    
}
?>