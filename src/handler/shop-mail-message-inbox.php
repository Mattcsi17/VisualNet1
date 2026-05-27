<?php 

 session_start();

 $note = $_POST['note'];

  $sql = "SELECT NOTE.subject, NOTE.message, date_sent, first_name, last_name, send_note_to.note_read FROM NOTE, SEND_NOTE_TO, SECURITY WHERE ( NOTE.note_id = SEND_NOTE_TO.note_id ) and ( NOTE.author_id = SECURITY.op_id ) and ( SEND_NOTE_TO.send_type = 'I') and (( NOTE.note_id = ? ))";

  $params = array($note);

  $result = sqlsrv_query( $conn, $sql, $params );

  if (!$result){
    exit("Error in SQL");
  }

  $row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC);

    $message = $row['message'];
    $first_name = $row['first_name'];
    $last_name = $row['last_name'];
    $subject = $row['subject'];
    $read = $row['note_read'];
    $date = $row['date_sent']->format('m-d-Y');

    if ($read === 'N') {
  
  $sql = "update SEND_NOTE_TO set note_read = 'Y' where note_id = ?";

  $params = array($note);

  $result = sqlsrv_query( $conn, $sql, $params );
 
}





?>