<?php

$CID = $_SESSION['Customer_ID'];
$username = $_SESSION['username'];

$sql2 = "select
show_tracking
from
vn_security
where
cust_id = ? and
user_name = ?";

$params2 = array($CID, $username);

$result2 = sqlsrv_query( $conn, $sql2, $params2 );

$row2 = sqlsrv_fetch_array( $result2 );

$tracking = $row2['show_tracking'];

?>