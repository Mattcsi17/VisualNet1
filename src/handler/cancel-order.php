<?php 

 session_start();

 $cancel = $_POST['cancel'];
 $username = $_SESSION['username'];
 $vn_key = $_SESSION['Key'];

 require_once __DIR__ . '/../../src/handler/customer_settings.php';

  if( $conn === false ) {
      die();
    header("Location: login");
  }

  $sql = "SELECT key_value from INIprofile where key_name = 'cancelled_orders_notify'";

  $result = sqlsrv_query($conn, $sql);

      if (!$result) { 
    $errors = sqlsrv_errors();
        foreach( $errors as $error ) {
        $_SESSION['sql_error_code'] = $error['message'];
       }
       $_SESSION['sql_error'] = "error";
        header("Location: /../tables/new-order-list");
        die();
    }

  $row = sqlsrv_fetch_array( $result, SQLSRV_FETCH_ASSOC);

  $op_id = $row['key_value'];

 $sql = "update salesorder_header set order_status = 'D' where order_id = ?";

 $params = array($cancel);

 $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
    $errors = sqlsrv_errors();
        foreach( $errors as $error ) {
        $_SESSION['sql_error_code'] = $error['message'];
       }
       $_SESSION['sql_error'] = "error";
        header("Location: /../tables/new-order-list");
        die();
    }

  if (is_numeric($op_id)) { 

  $sql = "SELECT notes FROM SEQNO WHERE seqkey = 1";

  $result = sqlsrv_query($conn, $sql);

  $row = sqlsrv_fetch_array($result);

  $note = $row['notes'] + 1;
  $subject = "Order $cancel has been Cancelled";
  $message = "$username has requested that Order Number: $cancel be Cancelled.";

  $sql = "Insert into NOTE (note_id, author_id, date_sent, subject, message) values (?, ?, GETDATE(), ?, ?)";

  $params = array($note, $vn_key, $subject, $message);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
    $errors = sqlsrv_errors();
        foreach( $errors as $error ) {
        $_SESSION['sql_error_code'] = $error['message'];
       }
       $_SESSION['sql_error'] = "error";
        header("Location: /../tables/new-order-list");
        die();
    }

  $sql = "Insert into send_note_to (send_seqno, note_id, receiver_id, note_read, save_note, leave_open, forward_to)
    values (1, ?, ?, 'N', 'N', 'Y', 0)";

  $params = array($note, $op_id);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
    $errors = sqlsrv_errors();
        foreach( $errors as $error ) {
        $_SESSION['sql_error_code'] = $error['message'];
       }
       $_SESSION['sql_error'] = "error";
        header("Location: /../tables/new-order-list");
        die();
    }
 
  $sql = "update seqno set notes = ? where seqkey = 1";

  $params = array($note);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
    $errors = sqlsrv_errors();
        foreach( $errors as $error ) {
        $_SESSION['sql_error_code'] = $error['message'];
       }
       $_SESSION['sql_error'] = "error";
        header("Location: /../tables/new-order-list");
        die();
    }

     $_SESSION['success'] = "success";
    header("Location: /../tables/new-order-list");

}
else{
     $_SESSION['success'] = "success";
    header("Location: /../tables/new-order-list");
}





?>