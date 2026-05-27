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

$sql = "Select file_Name as name, File_Data, vn_Document_Sign.vnDoc_Id, signer_Name, sign_Date from vn_Document, vn_Document_Sign where vn_Document.vnDoc_Id = vn_Document_Sign.vnDoc_Id and cust_Pk = ? and Active = 1 and sign_Date is null order by vn_Document_Sign.vnDoc_Id asc";

$params = array($cust_pk);

$result = sqlsrv_query($conn, $sql, $params);

while ($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)) {
   
    $doc_id = $row['vnDoc_Id'];
    $doc_name = $row['name'];    

    echo '<tr><td>' .$doc_name. 
    '</td><td style="width:130px"><form action="/../pages/sign-documents" method="post" enctype="multipart/form-data" name="form2"><button style="width:100px" type="submit" value="'.$doc_id.'" class="btn btn-primary order" name="doc_id" id="doc_id">Sign</button></form>
    </td></tr>';    
}
?>