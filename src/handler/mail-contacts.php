<?php

$CID = $_SESSION['Customer_ID'];
$vn_user_key = $_SESSION['Key'];

$sql2 = "SELECT SECURITY.short_name, 
		   security.op_id
FROM SECURITY, 
		vn_security  
WHERE SECURITY.op_id = vn_security.vnmail1  
		  and vn_security.cust_id = ?

UNION 

SELECT SECURITY.short_name, 
		   security.op_id
FROM SECURITY, 
		vn_security  
WHERE SECURITY.op_id = vn_security.vnmail2  
		  and vn_security.cust_id = ?

UNION

SELECT SECURITY.short_name, 
		   security.op_id
FROM SECURITY, 
		vn_security  
WHERE SECURITY.op_id = vn_security.vnmail3  
		  and vn_security.cust_id = ?

UNION

SELECT SECURITY.short_name, 
		   security.op_id
FROM SECURITY, 
		vn_security  
WHERE SECURITY.op_id = vn_security.vnmail4 
		  and vn_security.cust_id = ?

UNION

SELECT SECURITY.short_name, 
		   security.op_id
FROM SECURITY, 
		vn_security  
WHERE SECURITY.op_id = vn_security.vnmail5  
		  and vn_security.cust_id = ?";

$params2 = array($CID, $CID, $CID, $CID, $CID);

$result2 = sqlsrv_query( $conn, $sql2, $params2 );

$rows = [];

while ($row2 = sqlsrv_fetch_array( $result2 )) {

$rows[] = $row2;

}

$opid = [];
$name = [];

for ($i = 0; $i < count($rows); $i++) {
    $opid[$i] = $rows[$i]['op_id'];
    $name[$i] = $rows[$i]['short_name'];
}

$sql = "select note_group1_yn, note_group2_yn, note_group3_yn, note_group4_yn, note_group5_yn from vn_security where vn_user_key = ?";

$params = array($vn_user_key);

$result = sqlsrv_query($conn, $sql, $params);

$row = sqlsrv_fetch_array($result);

$group1_access = $row['note_group1_yn'];
$group2_access = $row['note_group2_yn'];
$group3_access = $row['note_group3_yn'];
$group4_access = $row['note_group4_yn'];
$group5_access = $row['note_group5_yn'];

$sql = "SELECT profile_name,
       MAX(CASE WHEN key_name = 'group1_name' THEN key_value END) AS group1_value,
       MAX(CASE WHEN key_name = 'group2_name' THEN key_value END) AS group2_value,
       MAX(CASE WHEN key_name = 'group3_name' THEN key_value END) AS group3_value,
       MAX(CASE WHEN key_name = 'group4_name' THEN key_value END) AS group4_value,
       MAX(CASE WHEN key_name = 'group5_name' THEN key_value END) AS group5_value
FROM INIprofile
WHERE section = 'notes'
  AND profile_name = 'ht.ini'
  AND key_name IN ('group1_name', 'group2_name', 'group3_name', 'group4_name', 'group5_name')
GROUP BY profile_name;";

$result = sqlsrv_query($conn, $sql);

$row3 = sqlsrv_fetch_array($result);

$group1_name = $row3['group1_value'];
$group2_name = $row3['group2_value'];
$group3_name = $row3['group3_value'];
$group4_name = $row3['group4_value'];
$group5_name = $row3['group5_value'];

if (empty($group1_name)) {
	$group1_name = "Mail Group 1";
}

if (empty($group2_name)) {
	$group2_name = "Mail Group 2";
}

if (empty($group3_name)) {
	$group3_name = "Mail Group 3";
}

if (empty($group4_name)) {
	$group4_name = "Mail Group 4";
}

if (empty($group5_name)) {
	$group5_name = "Mail Group 5";
}


?>