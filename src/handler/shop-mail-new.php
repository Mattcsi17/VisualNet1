<?php 

 session_start();


if (!isset($_POST['subject']) || empty($_POST['subject'])) {
   $_SESSION['no_subject_error'] = "error";
    header("Location: /../pages/shop-mail-new");
    die();
}

if (!isset($_POST['message']) || empty($_POST['message'])) {
   $_SESSION['no_message_error'] = "error";
    header("Location: /../pages/shop-mail-new");
    die();
}


if (strlen($_POST['subject']) > 50) {
    $_SESSION['subject_len_error'] = "error";
    header("Location: /../pages/shop-mail-new");
    die();
  }

if (strlen($_POST['message']) > 8000) {
    $_SESSION['message_len_error'] = "error";
    header("Location: /../pages/shop-mail-new");
    die();
  }    

if (isset($_POST['name1']) || isset($_POST['name2']) || isset($_POST['name3']) || isset($_POST['name4']) || isset($_POST['name5']) || isset($_POST['group1']) || isset($_POST['group2']) || isset($_POST['group3']) || isset($_POST['group4']) || isset($_POST['group5'])) {

  $vn_user_key = $_SESSION['Key'];
  $subject = $_POST['subject'];
  $message = $_POST['message'];

  require_once __DIR__ . '/../../src/handler/customer_settings.php';

  if( $conn === false ) {
      die();
    header("Location: login");
  }

  $sql = "select notes from seqno where seqkey = 1";

  $result = sqlsrv_query($conn, $sql);

  if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/shop-mail-new");
 die();
}

  $row = sqlsrv_fetch_array ($result);

  $notes_key = $row['notes'];
    
  $sql = "update SEQNO SET notes = notes + 1 WHERE SEQNO.seqkey = 1";
  
  $result = sqlsrv_query($conn, $sql);

  if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/shop-mail-new");
 die();
}  

  $sql = "INSERT INTO NOTE (note_id, author_id, date_sent, subject, urgent, leave_note_open, autoread, message, picture_id, post_note_for, documentid, documenttype) VALUES (?, ?, getdate(), ?, 'K', 'Y', 'N', ?, '0', '0', '0', 'I')";

  $params = array($notes_key, $vn_user_key, $subject, $message);

  $result = sqlsrv_query($conn, $sql, $params);

  if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/shop-mail-new");
 die();
}

  $seqno = 0;  
   
  if (isset($_POST['name1'])) {
   
  $name = $_POST['name1'];
  $seqno++;  

  $sql = "insert into send_note_to (send_seqno, note_id, receiver_id, note_read, save_note, leave_open, forward_to) values (?, ?, ?, 'N', 'N', 'Y', 0)";

  $params = array($seqno, $notes_key, $name);

  $result = sqlsrv_query($conn, $sql, $params);

  if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/shop-mail-new");
 die();
}

}

  if (isset($_POST['name2'])) {
   
  $name = $_POST['name2'];
  $seqno++;   

  $sql = "insert into send_note_to (send_seqno, note_id, receiver_id, note_read, save_note, leave_open, forward_to) values (?, ?, ?, 'N', 'N', 'Y', 0)";

  $params = array($seqno, $notes_key, $name);

  $result = sqlsrv_query($conn, $sql, $params);

  if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/shop-mail-new");
 die();
}

}

  if (isset($_POST['name3'])) {
   
  $name = $_POST['name3'];
  $seqno++;   

  $sql = "insert into send_note_to (send_seqno, note_id, receiver_id, note_read, save_note, leave_open, forward_to) values (?, ?, ?, 'N', 'N', 'Y', 0)";

  $params = array($seqno, $notes_key, $name);

  $result = sqlsrv_query($conn, $sql, $params);

  if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/shop-mail-new");
 die();
}

}

  if (isset($_POST['name4'])) {
   
  $name = $_POST['name4'];
  $seqno++;   

  $sql = "insert into send_note_to (send_seqno, note_id, receiver_id, note_read, save_note, leave_open, forward_to) values (?, ?, ?, 'N', 'N', 'Y', 0)";

  $params = array($seqno, $notes_key, $name);

  $result = sqlsrv_query($conn, $sql, $params);

  if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/shop-mail-new");
 die();
}

}

  if (isset($_POST['name5'])) {
   
  $name = $_POST['name5'];
  $seqno++;  

  $sql = "insert into send_note_to (send_seqno, note_id, receiver_id, note_read, save_note, leave_open, forward_to) values (?, ?, ?, 'N', 'N', 'Y', 0)";

  $params = array($seqno, $notes_key, $name);

  $result = sqlsrv_query($conn, $sql, $params);

  if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/shop-mail-new");
 die();
}

}

if (isset($_POST['group1'])) {

  $sql = "select note_group1_yn, op_id from security where note_group1_yn = 'Y'";

  $result = sqlsrv_query($conn, $sql);

  if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/shop-mail-new");
 die();
}

  while ($row = sqlsrv_fetch_array($result)) {
   
   $op_ids[] = $row['op_id'];
 }

  foreach ($op_ids as $op_id) {

  $seqno++;  

  $sql = "insert into send_note_to (send_seqno, note_id, receiver_id, note_read, save_note, leave_open, forward_to) values (?, ?, ?, 'N', 'N', 'Y', 0)";

  $params = array($seqno, $notes_key, $op_id);

  $result = sqlsrv_query($conn, $sql, $params);

  if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/shop-mail-new");
 die();
}
  }
 }

if (isset($_POST['group2'])) {

  $sql = "select note_group2_yn, op_id from security where note_group2_yn = 'Y'";

  $result = sqlsrv_query($conn, $sql);

  while ($row = sqlsrv_fetch_array($result)) {
   
   $op_ids[] = $row['op_id'];
 }

  foreach ($op_ids as $op_id) {

  $seqno++;  

  $sql = "insert into send_note_to (send_seqno, note_id, receiver_id, note_read, save_note, leave_open, forward_to) values (?, ?, ?, 'N', 'N', 'Y', 0)";

  $params = array($seqno, $notes_key, $op_id);

  $result = sqlsrv_query($conn, $sql, $params);

  if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/shop-mail-new");
 die();
}
  }
 }

 if (isset($_POST['group3'])) {

  $sql = "select note_group3_yn, op_id from security where note_group3_yn = 'Y'";

  $result = sqlsrv_query($conn, $sql);

  if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/shop-mail-new");
 die();
}

  while ($row = sqlsrv_fetch_array($result)) {
   
   $op_ids[] = $row['op_id'];
 }

  foreach ($op_ids as $op_id) {

  $seqno++;  

  $sql = "insert into send_note_to (send_seqno, note_id, receiver_id, note_read, save_note, leave_open, forward_to) values (?, ?, ?, 'N', 'N', 'Y', 0)";

  $params = array($seqno, $notes_key, $op_id);

  $result = sqlsrv_query($conn, $sql, $params);

  if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/shop-mail-new");
 die();
}
  }
 }

 if (isset($_POST['group4'])) {

  $sql = "select note_group4_yn, op_id from security where note_group4_yn = 'Y'";

  $result = sqlsrv_query($conn, $sql);

  if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/shop-mail-new");
 die();
}

  while ($row = sqlsrv_fetch_array($result)) {
   
   $op_ids[] = $row['op_id'];
 }

  foreach ($op_ids as $op_id) {

  $seqno++;  

  $sql = "insert into send_note_to (send_seqno, note_id, receiver_id, note_read, save_note, leave_open, forward_to) values (?, ?, ?, 'N', 'N', 'Y', 0)";

  $params = array($seqno, $notes_key, $op_id);

  $result = sqlsrv_query($conn, $sql, $params);

  if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/shop-mail-new");
 die();
}
  }
 }

 if (isset($_POST['group5'])) {

  $sql = "select note_group5_yn, op_id from security where note_group5_yn = 'Y'";

  $result = sqlsrv_query($conn, $sql);

  if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/shop-mail-new");
 die();
}

  while ($row = sqlsrv_fetch_array($result)) {
   
   $op_ids[] = $row['op_id'];
 }

  foreach ($op_ids as $op_id) {

  $seqno++;  

  $sql = "insert into send_note_to (send_seqno, note_id, receiver_id, note_read, save_note, leave_open, forward_to) values (?, ?, ?, 'N', 'N', 'Y', 0)";

  $params = array($seqno, $notes_key, $op_id);

  $result = sqlsrv_query($conn, $sql, $params);

  if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/shop-mail-new");
 die();
}
  }
 }

$_SESSION['success'] = "success";
    header("Location: /../pages/shop-mail-new");
    die();

}

else {
    $_SESSION['check_box_error'] = "error";
    header("Location: /../pages/shop-mail-new");
    die();
}
?>