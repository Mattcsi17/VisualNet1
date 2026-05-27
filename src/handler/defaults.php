<?php

$sql2 = "select key_name, key_value from INIprofile where key_name = 'cancelled_orders_notify'";

$result2 = sqlsrv_query( $conn, $sql2 );

$row2 = sqlsrv_fetch_array( $result2 );


if (trim($row2['key_name']) === 'cancelled_orders_notify') {
	$order_cancel_name = 'Y';
}
else {
	$order_cancel_name = 'N';
}
?>