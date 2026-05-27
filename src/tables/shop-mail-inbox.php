<?php

  $key = $_SESSION['Key'];

  $sql = "SELECT NOTE.note_id, NOTE.author_id, NOTE.date_sent, NOTE.subject, NOTE.urgent, NOTE.post_note_on, NOTE.leave_note_open, NOTE.autoread, NOTE.date_first_read, NOTE.read_by_operator, NOTE.message, NOTE.picture_id, NOTE.comments_from_reader, NOTE.comments_date, NOTE.post_note_for, NOTE.documentid, NOTE.customerid, NOTE.documenttype, NOTE.email_list, SEND_NOTE_TO.receiver_id, first_name, last_name, security.job_title,
send_note_to.note_read FROM NOTE, SEND_NOTE_TO, SECURITY WHERE ( NOTE.note_id = SEND_NOTE_TO.note_id ) and ( NOTE.author_id = SECURITY.op_id ) and ( SEND_NOTE_TO.send_type = 'I') and (( SEND_NOTE_TO.receiver_id = ? ))";

  $params = array($key);

  $result = sqlsrv_query( $conn, $sql, $params );

  if (!$result){
    exit("Error in SQL");
  }

while ($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)) {
    $note_date = $row['date_sent']->format('m-d-Y');
    $message = $row['message'];
    $read = $row['note_read'];

    if ($read === 'Y') {
      $read = 'Yes';
    }
    elseif ($read === 'N') {
      $read = 'No';
    }

    echo '<tr><td>' . $note_date . 
    '</td><td>' . $row['first_name'] . ' ' . $row['last_name'] . 
    '</td><td>' . $row['job_title'] . 
    '</td><td>' . $row['subject'] . 
    '</td><td>' . $read . 
    '</td><td style="width:100px"><form action="/../pages/shop-mail-message-inbox" method="post" enctype="multipart/form-data" name="form2"><button type="submit" value="' .$row['note_id']. '" class="btn btn-primary order" name="note" id="note">View</button></form>
    </td></tr>';    
}
?>