<?php

$CID = $_SESSION['Customer_ID'];
$username = $_SESSION['username'];

$sql2 = "select
		show_certifications
		from
		vn_security
		where
		cust_id = ? and
		user_name = ?";

$params2 = array($CID, $username);

$result2 = sqlsrv_query( $conn, $sql2, $params2 );

if( $result2 === false ) {
    $exists = 'No';
}
else {

while ($row = sqlsrv_fetch_array( $result2, SQLSRV_FETCH_ASSOC)) {

	$certs = $row['show_certifications'];
	$exists = 'Yes';
}
}
?>