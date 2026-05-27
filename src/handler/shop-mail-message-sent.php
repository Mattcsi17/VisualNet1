<?php 

 $note = $_POST['note'];
 $name = $_POST['name'];

  $sql = "SELECT NOTE.note_id,   
         NOTE.author_id,   
         NOTE.date_sent,   
         NOTE.subject,       
         SEND_NOTE_TO.receiver_id,
         NOTE.message,   
         first_name + ' ' + last_name as name,
         security.job_title,
         send_note_to.note_read  
         FROM NOTE,   
         SEND_NOTE_TO,   
         SECURITY  
         WHERE ( NOTE.note_id = SEND_NOTE_TO.note_id ) and  
         ( SEND_NOTE_TO.receiver_id = SECURITY.op_id ) and 
          (   NOTE.note_id = ? )";

  $params = array($note);

  $result = sqlsrv_query( $conn, $sql, $params );

  if (!$result){
    exit("Error in SQL");
  }

  while ($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)) {

    $message = $row['message'];
    $subject = $row['subject'];
    $read = $row['note_read'];
    $date = $row['date_sent']->format('m-d-Y');

    if ($read === 'N') {
  
  $sql = "update SEND_NOTE_TO set note_read = 'Y' where note_id = ?";

  $params = array($note);

  $result = sqlsrv_query( $conn, $sql, $params );
 
}
}





?>