<?php 

session_start();

$ponum = $_POST['ponum'];
$cert = $_POST['cert'];
$container = $_POST['container'];
$con_number = $_POST['numcon'];
$process = $_POST['process'];
$material_type = $_POST['material_type'];
$hardness_range = $_POST['hardness_range'];
$hardness_scale = $_POST['hardness_scale'];
$case_depth = $_POST['case_depth'];
$minimum = $_POST['minimum'];
$maximum = $_POST['maximum'];
$straighten = $_POST['straighten'];
$s_maximum = $_POST['s_maximum'];
$draw_shank = $_POST['draw_shank'];
$draw_hrange = $_POST['draw_hrange'];
$draw_hscale = $_POST['draw_hscale'];
$draw_lengtha = $_POST['draw_lengtha'];
$draw_lengthb = $_POST['draw_lengthb'];
$special_process = $_POST['special_process'];
$special_instructions = $_POST['special_instructions'];


if (strlen($ponum) > 30) {
    $_SESSION['ponum_error'] = "error";
    header("Location: /../pages/new-order-entry");
    die();
}

if (strlen($con_number) > 5) {
    $_SESSION['con_number_error'] = "error";
    header("Location: /../pages/new-order-entry");
    die();
}

foreach ($_POST['quantity'] AS $value) {
  if (strlen($value) > 10) {
    $_SESSION['quantity_error'] = "error";
    header("Location: /../pages/new-order-entry");
    die();
}
}

foreach ($_POST['size'] AS $value) {
  if (strlen($value) > 10) {
    $_SESSION['size_error'] = "error";
    header("Location: /../pages/new-order-entry");
    die();
}
}

foreach ($_POST['thick'] AS $value) {
  if (strlen($value) > 10) {
    $_SESSION['thick_error'] = "error";
    header("Location: /../pages/new-order-entry");
    die();
}
}

foreach ($_POST['job_number'] AS $value) {
  if (strlen($value) > 50) {
    $_SESSION['job_number_error'] = "error";
    header("Location: /../pages/new-order-entry");
    die();
}
}

foreach ($_POST['description'] AS $value) {
  if (strlen($value) > 90) {
    $_SESSION['description_error'] = "error";
    header("Location: /../pages/new-order-entry");
    die();
}
}

if (strlen($material_type) > 30) {
    $_SESSION['material_type_error'] = "error";
    header("Location: /../pages/new-order-entry");
    die();
}

if (strlen($hardness_range) > 25) {
    $_SESSION['hardness_range_error'] = "error";
    header("Location: /../pages/new-order-entry");
    die();
}

if (strlen($hardness_scale) > 25) {
    $_SESSION['hardness_scale_error'] = "error";
    header("Location: /../pages/new-order-entry");
    die();
}

if (strlen($minimum) > 10) {
    $_SESSION['minimum_error'] = "error";
    header("Location: /../pages/new-order-entry");
    die();
}

if (strlen($maximum) > 10) {
    $_SESSION['maximum_error'] = "error";
    header("Location: /../pages/new-order-entry");
    die();
}

if (strlen($s_maximum) > 10) {
    $_SESSION['s_maximum_error'] = "error";
    header("Location: /../pages/new-order-entry");
    die();
}

if (strlen($draw_hrange) > 10) {
    $_SESSION['draw_hrange_error'] = "error";
    header("Location: /../pages/new-order-entry");
    die();
}

if (strlen($draw_hscale) > 10) {
    $_SESSION['draw_hscale_error'] = "error";
    header("Location: /../pages/new-order-entry");
    die();
}

if (strlen($draw_lengtha) > 10) {
    $_SESSION['draw_lengtha_error'] = "error";
    header("Location: /../pages/new-order-entry");
    die();
}

if (strlen($draw_lengthb) > 10) {
    $_SESSION['draw_lengthb_error'] = "error";
    header("Location: /../pages/new-order-entry");
    die();
}

if (strlen($special_instructions) > 60000) {
    $_SESSION['special_instructions'] = "error";
    header("Location: /../pages/new-order-entry");
    die();
}

$total_quantity = 0;
foreach($_POST['quantity'] AS $value) {
  $total_quantity += $value;
}

for ($i = 0; $i <= 30; $i++) {
    if (empty($_POST['repeating_part'][$i])) {
      $_POST['repeating_part'][$i] = "N";
    }
  }

$_SESSION['ponum'] = $ponum;
$_SESSION['cert'] = $cert;
$_SESSION['container'] = $container;
$_SESSION['con_number'] = $con_number;


require_once __DIR__ . '/../../src/handler/customer_settings.php';

  if( $conn === false ) {
      die();
    header("Location: login");
  }

 $CID = $_SESSION['Customer_ID'];

 $sql = "SELECT general as con_seqno, tc_number as tc_number from (SELECT general from SEQNOGE where seqkey = 1 ) as con_seqno, (SELECT tc_number from SEQNOOI where seqkey = 1) as tc_number";

 $result = sqlsrv_query($conn, $sql);

  
    if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array ($result);
  $container_seqno = $row['con_seqno'] + 1;
  $order_id = $row['tc_number'] + 1;
  $_SESSION['tc_number'] = $tc_number = $row['tc_number'] + 1;

   $sql = "BEGIN TRANSACTION; update SEQNOGE set general = ? where seqkey = 1; update SEQNOOI set tc_number = ? where seqkey = 1; COMMIT;";

  $params = array($container_seqno, $tc_number);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $sql = "select CUSTOMER.cu_name, CUSTOMER.cu_type, CUSTOMER.cu_active, CUSTOMER.cu_address_1, CUSTOMER.cu_address_2, CUSTOMER.cu_city, CUSTOMER.cu_state, CUSTOMER.cu_zip, CUSTOMER.cu_cod_code, CUSTOMER.cu_cred_status, CUSTOMER.cu_terms,   
    customer.cu_phone_no, customer.cu_cred_limit, customer.customer_notes, CUSTOMER_CONTROL.cc_po_req, CUSTOMER_CONTROL.cc_po_ack_req, CUSTOMER_CONTROL.cc_blue_print_req, CUSTOMER_CONTROL.cc_validate_prcode_ordent,   
    CUSTOMER_CONTROL.cc_def_pack_instr, CUSTOMER_CONTROL.cc_default_route_id, customer_control.cc_certification_id, customer_control.cc_def_unload_instr, customer_control.cc_def_recv_from, customer_control.cc_def_shipto,   
    customer_control.request_days,   customer_control.cc_default_po_number,   customer_control.cc_default_carrier,   customer.credit_hold,   customer.auto_hold_orders     
    from CUSTOMER LEFT OUTER JOIN CUSTOMER_CONTROL ON CUSTOMER.customer_id = CUSTOMER_CONTROL.customer_id WHERE (CUSTOMER.customer_id = ?)";

  $params = array($CID);
  
  $result = sqlsrv_query($conn, $sql, $params);

    if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}
  
  $row = sqlsrv_fetch_array($result);
  $customer_name = $row['cu_name'];
  $type = $row['cu_type'];
  $active = $row['cu_active'];
  $address1 = $row['cu_address_1'];
  $address2 = $row['cu_address_2'];
  $city = $row['cu_city'];
  $state = $row['cu_state'];
  $zip = $row['cu_zip'];
  $order_cod = $row['cu_cod_code'];
  $cred_status = $row['cu_cred_status'];
  $terms = $row['cu_terms'];
  $phone_number = $row['cu_phone_no'];
  $cred_limit = $row['cu_cred_limit'];
  $notes = $row['customer_notes'];
  $po_req = $row['cc_po_req'];
  $po_ack_req = $row['cc_po_ack_req'];
  $blue_print = $row['cc_blue_print_req'];
  $validate_prcode = $row['cc_validate_prcode_ordent'];
  $def_pack_instr = $row['cc_def_pack_instr'];
  $default_route_id = $row['cc_default_route_id'];
  $cert_id = $row['cc_certification_id'];
  $unload_instr = $row['cc_def_unload_instr'];
  $recv_from = $row['cc_def_recv_from'];
  $def_shipto = $row['cc_def_shipto'];
  $request_days = $row['request_days'];
  $default_po = $row['cc_default_po_number'];
  $default_carrier = $row['cc_default_carrier'];
  $credit_hold = $row['credit_hold'];
  $auto_hold_ord = $row['auto_hold_orders'];
  $bc_order_id = '';
  $order_type = 'V';
  $order_staus = 'R';
  $order_entry_status = 'A';
  $order_entry_reason = 'VN SalesOrder - Auto Hold';
  $new_customer = 'N';
  $recv_from_comments = '';
  $recv_customer_name = '';
  $recv_adr_type = '';
  $recv_adr_seqno = 0;
  $shipto_adr_type = '';
  $shipto_adr_seqno = 0;
  $shipto_address1 = $address1;
  $shipto_address2 = $address2;
  $shipto_city = $city;
  $shipto_state = $state;
  $shipto_zip = $zip;
  $shipto_customer_name = $customer_name;
  $shipto_comments = '';

if (!empty($_POST['seqno'][0])) {
  
  $quantity = $_POST['quantity'][0];
  $part_number = $_POST['part_number'][0];
  $seqno = $_POST['seqno'][0];
  $size2 = $_POST['size'][0];
  $thick = $_POST['thick'][0];
  $length = $_POST['length'][0];
  $job_number = $_POST['job_number'][0];
  $description = $_POST['description'][0];
  $repeating_part = $_POST['repeating_part'][0];
 

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category,   
          process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2  WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $part_po_number = $row['po_number'];
  $exp_date = $row['q_exp_date'];
  $work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $finish = $row['finish'];
  $shipto_part_seqno = $row['shipto_address_seqno'];
  
  if (!empty($shipto_part_seqno)) {
    $def_shipto = $shipto_part_seqno;
  }


  if (!empty($recv_from)) {
    
    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($recv_from);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $recv_customer_name = $row['company_name'];
    $address1 = $row['address_1'];
    $address2 = $row['address_2'];
    $city = $row['city'];
    $state = $row['state'];
    $zip = $row['zip_code'];
    $recv_from_comments = $row['comments'];
    $recv_adr_type = 'R';
    $recv_adr_seqno = $recv_from;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';

    if (empty($shipto_adr_seqno)) {

    $shipto_adr_seqno = $def_shipto;
  }
}


  if (empty($ponum)) {
    $ponum = $default_po;
  }

  $sql = "select PROCESS_PART.pp_part_id_comp, PROCESS_PART.process_id, PROCESS_PART.process_rev, PROCESS_PART.pp_part_id, PROCESS_PART.pp_part_name, PROCESS_PART.pp_part_descript, PROCESS_PART.picture_id, PROCESS_PART.pp_part_weight, process_part.request_days, process_part.price, process_part.price_code, process_part.min_value, seqno, process_part.quote_id, process_part.part_specifications, lbs_per_ld, qty_per_ld, containers_per_ld, sq_in_per_ld, material, dimension1, dimension2, dimension3, dimension4, dimension5, dim2_string, thickness from PROCESS_PART WHERE (seqno = ?)";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $part_id_comp = $row['pp_part_id_comp'];
  $process_id = $row['process_id'];
  $process_rev = $row['process_rev'];
  $part_id = $row['pp_part_id'];
  $part_name = $row['pp_part_name'];
  $part_descript = $row['pp_part_descript'];
  $picture_id = $row['picture_id'];
  $part_weight = $row['pp_part_weight'];
  $request_days = $row['request_days'];
  $price = $row['price'];
  $price_code = $row['price_code'];
  $min_value = $row['min_value'];
  $seqno2 = $row['seqno'];
  $quote_id = 0;
  $part_specifications = $row['part_specifications'];
  $lbs_per_ld = $row['lbs_per_ld'];
  $qty_per_ld = $row['qty_per_ld'];
  $containers_per_ld = $row['containers_per_ld'];
  $sq_in_per_ld = $row['sq_in_per_ld'];
  $material = $row['material'];
  $dimension1 = $row['dimension1'];
  $dimension2 = $row['dimension2'];
  $dimension3 = $row['dimension3'];
  $dimension4 = $row['dimension4'];
  $dimension5 = $row['dimension5'];
  $dim2_string = $row['dim2_string'];
  $thickness = $row['thickness'];
  $part_total_weight = 0;

  if ($lbs_per_ld === null) {
    $lbs_per_ld = 0;
  }

  if ($qty_per_ld === null) {
    $qty_per_ld = 0;
  }

  if ($containers_per_ld === null) {
    $containers_per_ld = 0;
  }

  if (empty($process_id)) {
    
  $process_match = "N";

  $sql = "select count(*) as count1 from process_part_process_price where part_seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);

  $count1 = $row['count1'];

  if ($count1 === null) {
    $count1 = 0;
  }

  if ($count1 === 0) {

    $sql = "select count(*) as count2 from process_part_process where part_seqno = ?";

    $params = array($seqno);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);

    $count2 = $row['count2'];

    if ($count2 === null) {
      $count2 = 0;
    }

    if ($count2 > 0) {
      $process_match = "Y";
    }
  }
}
else {
  $process_match = "Y";
}

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category, process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2 WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);
  
  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $po_number = $row['po_number'];
  $q_exp_date = $row['q_exp_date'];
  $q_work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $shipto_address_seqno = $row['shipto_address_seqno'];
  $finish = $row['finish'];
  $freight_bill_id = '';
  $feright_charge = '0';
  $packing_list_num = '';
  $customer_job_num = '';
  $other_cust_num_1 = '';
  $other_cust_num_2 = '';
  $order_contact = '';
  $material_trade_name = '';
  $process_code = '';
  $from_order_id = 0;
  $duped_header = '';
  $total_containers = 0;
  $total_move_tickets = 1;
  $picture_id_num = 0;
  $picture_file = '';
  $order_comments = '';
  $process_dupe = 'Y';
  $current_area = '';
  $cod_dollars = 0;
  $total_dollars = 0;
  $price_ok = 'N';
  $quote_seqno = 0;
  $prepriced = 'N';
  $kanban_yn = 'N';
  $aircraft_num = '';
  $unit_number = '';
  $reference_number = '';
  $finish_ins = '';
  $tracking_num = '';
  $tc_type = 'V';


  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }


  $sql = "INSERT INTO SALESORDER_HEADER ( order_id, bc_order_id, order_type, order_status, order_entry_status, order_entry_reason, customer_id, new_customer, po_number, quote_id, entry_date, customer_name, recv_adr_type, recv_adr_seqno, terms, order_COD, carrier_in, freight_bill_id, freight_charge, in_route_id, requested_carrier_out, out_route_id, recv_from_name, recv_from_address_1, recv_from_address_2, recv_from_city, recv_from_state, recv_from_zip, recv_from_comments, recv_from_handling, shipto_adr_type, shipto_adr_seqno, shipto_name, shipto_address_1, shipto_address_2, shipto_city, shipto_state, shipto_zip, shipto_comments, shipto_packing_instr, packing_list_no, customer_job_no, other_cust_no_1, other_cust_no_2, order_contact, order_phone_no, material_trade_name, process_code, from_order_id, duped_header, total_containers, total_move_tickets, PO_on_file, picture_id, picture_file, order_comments, certs_req, process_dupe, current_area, COD_Dollars, total_dollars, price_ok, quote_seqno, prepriced, kanban_yn, tc_number, aircraft_no, unit_number, reference_number, finish, tracking_no, tc_type ) 
  VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, getdate(), ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

  $params = array($order_id, $bc_order_id, $order_type, $order_staus, $order_entry_status, $order_entry_reason, $CID, $new_customer, $ponum, $quote_id, $customer_name, $recv_adr_type, $recv_from, $terms, $order_cod, $default_carrier, $freight_bill_id, $feright_charge, $default_route_id, $default_carrier, $default_route_id, $recv_customer_name, $address1, $address2, $city, $state, $zip, $recv_from_comments, $unload_instr, $shipto_adr_type, $shipto_adr_seqno, $shipto_customer_name, $shipto_address1, $shipto_address2, $shipto_city, $shipto_state, $shipto_zip, $shipto_comments, $def_pack_instr, $packing_list_num, $customer_job_num, $other_cust_num_1, $other_cust_num_2, $order_contact, $phone_number, $material_trade_name, $process_code, $from_order_id, $duped_header, $total_containers, $total_move_tickets, $po_req, $picture_id_num, $picture_file, $order_comments, $cert, $process_dupe, $current_area, $cod_dollars, $total_dollars, $price_ok, $quote_seqno, $prepriced, $kanban_yn, $tc_number, $aircraft_num, $unit_number, $reference_number, $finish_ins, $tracking_num, $tc_type); 

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $part_seqno = 1;
  $cont_tare = 0;
  $cont_gross_wt = 0;
  $cont_net_wt = 0;
  $container_id_number = '';

  $sql = "INSERT INTO SALESORDER_CONTAINER (order_id, container_seqno, part_seqno, container_id, cont_tare, cont_qty, cont_gross_wt, cont_net_wt, container_number, container_id_number) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

  $params = array($order_id, $container_seqno, $part_seqno, $container, $cont_tare, $total_quantity, $cont_gross_wt, $cont_net_wt, $con_number, $container_id_number);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $load_id = 1;
  $part_seqno_1 = 1;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) 
    VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_id_comp, $part_id, $process_id, $process_rev, $process_match, $add_part_to_process, $job_number, $description, $act_part_qty, $quantity, $part_weight, $part_weight, $part_weight, $act_part_tot_wt, $part_total_weight, $part_total_weight, $act_part_qty, $picture_id, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $type, $size2, $length, $thick, $per, $material, $sq_inches, $cu_inches, $size, $material, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $lbs_per_ld, $qty_per_ld, $containers_per_ld, $seqno2, $sq_in_per_ld, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $outgoing_part_id, $part_type, $part_category, $billing_quote_id, $billing_quote_price_seqno, $part_specifications, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $sql = "update process_part set pp_last_date_used = GETDATE() where seqno = ?";

  $params = array($seqno2);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  }  

 elseif (empty($_POST['seqno'][0])) {
  
  $quantity = $_POST['quantity'][0];
  $part_number = $_POST['part_number'][0];
  $seqno = $_POST['seqno'][0];
  $size2 = $_POST['size'][0];
  $thick = $_POST['thick'][0];
  $length = $_POST['length'][0];
  $job_number = $_POST['job_number'][0];
  $description = $_POST['description'][0];
  $repeating_part = $_POST['repeating_part'][0];
  
  $part_number_compress = str_replace(' ', '', $part_number);


  if (!empty($recv_from)) {
    
    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($recv_from);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $recv_customer_name = $row['company_name'];
    $address1 = $row['address_1'];
    $address2 = $row['address_2'];
    $city = $row['city'];
    $state = $row['state'];
    $zip = $row['zip_code'];
    $recv_from_comments = $row['comments'];
    $recv_adr_type = 'R';
    $recv_adr_seqno = $recv_from;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';

    if (empty($shipto_adr_seqno)) {

    $shipto_adr_seqno = $def_shipto;
  }
}

  if (empty($ponum)) {
    $ponum = $default_po;
  }

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $freight_bill_id = '';
  $feright_charge = '0';
  $packing_list_num = '';
  $customer_job_num = '';
  $other_cust_num_1 = '';
  $other_cust_num_2 = '';
  $order_contact = '';
  $material_trade_name = '';
  $process_code = '';
  $from_order_id = 0;
  $duped_header = '';
  $total_containers = 0;
  $total_move_tickets = 1;
  $picture_id_num = 0;
  $picture_file = '';
  $order_comments = '';
  $process_dupe = 'Y';
  $current_area = '';
  $cod_dollars = 0;
  $total_dollars = 0;
  $price_ok = 'N';
  $quote_seqno = 0;
  $prepriced = 'N';
  $kanban_yn = 'N';
  $aircraft_num = '';
  $unit_number = '';
  $reference_number = '';
  $finish_ins = '';
  $tracking_num = '';
  $tc_type = 'V';
  $quote_id = 0;

  $sql = "INSERT INTO SALESORDER_HEADER ( order_id, bc_order_id, order_type, order_status, order_entry_status, order_entry_reason, customer_id, new_customer, po_number, quote_id, entry_date, customer_name, recv_adr_type, recv_adr_seqno, terms, order_COD, carrier_in, freight_bill_id, freight_charge, in_route_id, requested_carrier_out, out_route_id, recv_from_name, recv_from_address_1, recv_from_address_2, recv_from_city, recv_from_state, recv_from_zip, recv_from_comments, recv_from_handling, shipto_adr_type, shipto_adr_seqno, shipto_name, shipto_address_1, shipto_address_2, shipto_city, shipto_state, shipto_zip, shipto_comments, shipto_packing_instr, packing_list_no, customer_job_no, other_cust_no_1, other_cust_no_2, order_contact, order_phone_no, material_trade_name, process_code, from_order_id, duped_header, total_containers, total_move_tickets, PO_on_file, picture_id, picture_file, order_comments, certs_req, process_dupe, current_area, COD_Dollars, total_dollars, price_ok, quote_seqno, prepriced, kanban_yn, tc_number, aircraft_no, unit_number, reference_number, finish, tracking_no, tc_type ) 
  VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, getdate(), ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

  $params = array($order_id, $bc_order_id, $order_type, $order_staus, $order_entry_status, $order_entry_reason, $CID, $new_customer, $ponum, $quote_id, $customer_name, $recv_adr_type, $recv_from, $terms, $order_cod, $default_carrier, $freight_bill_id, $feright_charge, $default_route_id, $default_carrier, $default_route_id, $recv_customer_name, $address1, $address2, $city, $state, $zip, $recv_from_comments, $unload_instr, $shipto_adr_type, $shipto_adr_seqno, $shipto_customer_name, $shipto_address1, $shipto_address2, $shipto_city, $shipto_state, $shipto_zip, $shipto_comments, $def_pack_instr, $packing_list_num, $customer_job_num, $other_cust_num_1, $other_cust_num_2, $order_contact, $phone_number, $material_trade_name, $process_code, $from_order_id, $duped_header, $total_containers, $total_move_tickets, $po_req, $picture_id_num, $picture_file, $order_comments, $cert, $process_dupe, $current_area, $cod_dollars, $total_dollars, $price_ok, $quote_seqno, $prepriced, $kanban_yn, $tc_number, $aircraft_num, $unit_number, $reference_number, $finish_ins, $tracking_num, $tc_type); 

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $part_seqno = 1;
  $cont_tare = 0;
  $cont_gross_wt = 0;
  $cont_net_wt = 0;
  $container_id_number = '';

  $sql = "INSERT INTO SALESORDER_CONTAINER (order_id, container_seqno, part_seqno, container_id, cont_tare, cont_qty, cont_gross_wt, cont_net_wt, container_number, container_id_number) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

  $params = array($order_id, $container_seqno, $part_seqno, $container, $cont_tare, $total_quantity, $cont_gross_wt, $cont_net_wt, $con_number, $container_id_number);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $load_id = 1;
  $part_seqno_1 = 1;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;
  $no_data = '';
  $one = 1;
  $no = 'N';
  $zero = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_number_compress, $part_number, $no_data, $one, $no, $no, $job_number, $description, $act_part_qty, $quantity, $zero, $zero, $zero, $act_part_tot_wt, $zero, $zero, $quantity, $zero, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $no_data, $size2, $length, $thick, $per, $no_data, $zero, $zero, $zero, $no_data, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $zero, $zero, $zero, $zero, $zero, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $no_data, $no_data, $no_data, $billing_quote_id, $billing_quote_price_seqno, $no_data, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  

 }

#-----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

 if (!empty($_POST['seqno'][1]) & !empty($_POST['quantity'][1])) {

  $quantity = $_POST['quantity'][1];
  $part_number = $_POST['part_number'][1];
  $seqno = $_POST['seqno'][1];
  $size2 = $_POST['size'][1];
  $thick = $_POST['thick'][1];
  $length = $_POST['length'][1];
  $job_number = $_POST['job_number'][1];
  $description = $_POST['description'][1];
  $repeating_part = $_POST['repeating_part'][1];
  
  
  

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category,   
          process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2  WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $part_po_number = $row['po_number'];
  $exp_date = $row['q_exp_date'];
  $work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $finish = $row['finish'];
  $shipto_part_seqno = $row['shipto_address_seqno'];
  
  if (!empty($shipto_part_seqno)) {
    $def_shipto = $shipto_part_seqno;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';
    $shipto_adr_seqno = $def_shipto;

    $sql = "update SALESORDER_HEADER set shipto_adr_type = ?, shipto_name = ?, shipto_address_1 = ?, shipto_address_2 = ?, shipto_city = ?, shipto_state = ?, shipto_zip = ?, shipto_comments = ?, shipto_adr_seqno = ? where order_id = ?";

    $params = array($shipto_adr_type, $shipto_customer_name, $shipto_address1, $shipto_address2, $shipto_city, $shipto_state, $shipto_zip, $shipto_comments, $shipto_adr_seqno, $order_id);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}
}


  if (empty($ponum)) {
    $ponum = $default_po;
  }

  $sql = "select PROCESS_PART.pp_part_id_comp, PROCESS_PART.process_id, PROCESS_PART.process_rev, PROCESS_PART.pp_part_id, PROCESS_PART.pp_part_name, PROCESS_PART.pp_part_descript, PROCESS_PART.picture_id, PROCESS_PART.pp_part_weight, process_part.request_days, process_part.price, process_part.price_code, process_part.min_value, seqno, process_part.quote_id, process_part.part_specifications, lbs_per_ld, qty_per_ld, containers_per_ld, sq_in_per_ld, material, dimension1, dimension2, dimension3, dimension4, dimension5, dim2_string, thickness from PROCESS_PART WHERE (seqno = ?)";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $part_id_comp = $row['pp_part_id_comp'];
  $process_id = $row['process_id'];
  $process_rev = $row['process_rev'];
  $part_id = $row['pp_part_id'];
  $part_name = $row['pp_part_name'];
  $part_descript = $row['pp_part_descript'];
  $picture_id = $row['picture_id'];
  $part_weight = $row['pp_part_weight'];
  $request_days = $row['request_days'];
  $price = $row['price'];
  $price_code = $row['price_code'];
  $min_value = $row['min_value'];
  $seqno2 = $row['seqno'];
  $quote_id = 0;
  $part_specifications = $row['part_specifications'];
  $lbs_per_ld = $row['lbs_per_ld'];
  $qty_per_ld = $row['qty_per_ld'];
  $containers_per_ld = $row['containers_per_ld'];
  $sq_in_per_ld = $row['sq_in_per_ld'];
  $material = $row['material'];
  $dimension1 = $row['dimension1'];
  $dimension2 = $row['dimension2'];
  $dimension3 = $row['dimension3'];
  $dimension4 = $row['dimension4'];
  $dimension5 = $row['dimension5'];
  $dim2_string = $row['dim2_string'];
  $thickness = $row['thickness'];
  $part_total_weight = 0;

  if ($lbs_per_ld === null) {
    $lbs_per_ld = 0;
  }

  if ($qty_per_ld === null) {
    $qty_per_ld = 0;
  }

  if ($containers_per_ld === null) {
    $containers_per_ld = 0;
  }

  if (empty($process_id)) {
    
  $process_match = "N";

  $sql = "select count(*) as count1 from process_part_process_price where part_seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);

  $count1 = $row['count1'];

  if ($count1 === null) {
    $count1 = 0;
  }

  if ($count1 === 0) {

    $sql = "select count(*) as count2 from process_part_process where part_seqno = ?";

    $params = array($seqno);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);

    $count2 = $row['count2'];

    if ($count2 === null) {
      $count2 = 0;
    }

    if ($count2 > 0) {
      $process_match = "Y";
    }
  }
}
else {
  $process_match = "Y";
}

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category, process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2 WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);
  
  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $po_number = $row['po_number'];
  $q_exp_date = $row['q_exp_date'];
  $q_work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $shipto_address_seqno = $row['shipto_address_seqno'];
  $finish = $row['finish'];
  $freight_bill_id = '';
  $feright_charge = '0';
  $packing_list_num = '';
  $customer_job_num = '';
  $other_cust_num_1 = '';
  $other_cust_num_2 = '';
  $order_contact = '';
  $material_trade_name = '';
  $process_code = '';
  $from_order_id = 0;
  $duped_header = '';
  $total_containers = 0;
  $total_move_tickets = 1;
  $picture_id_num = 0;
  $picture_file = '';
  $order_comments = '';
  $process_dupe = 'Y';
  $current_area = '';
  $cod_dollars = 0;
  $total_dollars = 0;
  $price_ok = 'N';
  $quote_seqno = 0;
  $prepriced = 'N';
  $kanban_yn = 'N';
  $aircraft_num = '';
  $unit_number = '';
  $reference_number = '';
  $finish_ins = '';
  $tracking_num = '';
  $tc_type = 'V';

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 2;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) 
    VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_id_comp, $part_id, $process_id, $process_rev, $process_match, $add_part_to_process, $job_number, $description, $act_part_qty, $quantity, $part_weight, $part_weight, $part_weight, $act_part_tot_wt, $part_total_weight, $part_total_weight, $act_part_qty, $picture_id, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $type, $size2, $length, $thick, $per, $material, $sq_inches, $cu_inches, $size, $material, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $lbs_per_ld, $qty_per_ld, $containers_per_ld, $seqno2, $sq_in_per_ld, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $outgoing_part_id, $part_type, $part_category, $billing_quote_id, $billing_quote_price_seqno, $part_specifications, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

 }

 elseif (empty($_POST['seqno'][1]) & !empty($_POST['quantity'][1])) {
  
  $quantity = $_POST['quantity'][1];
  $part_number = $_POST['part_number'][1];
  $seqno = $_POST['seqno'][1];
  $size2 = $_POST['size'][1];
  $thick = $_POST['thick'][1];
  $length = $_POST['length'][1];
  $job_number = $_POST['job_number'][1];
  $description = $_POST['description'][1];
  $repeating_part = $_POST['repeating_part'][1];

  
  $part_number_compress = str_replace(' ', '', $part_number);


  if (!empty($recv_from)) {
    
    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($recv_from);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $recv_customer_name = $row['company_name'];
    $address1 = $row['address_1'];
    $address2 = $row['address_2'];
    $city = $row['city'];
    $state = $row['state'];
    $zip = $row['zip_code'];
    $recv_from_comments = $row['comments'];
    $recv_adr_type = 'R';
    $recv_adr_seqno = $recv_from;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';

    if (empty($shipto_adr_seqno)) {

    $shipto_adr_seqno = $def_shipto;
  }
}

  if (empty($ponum)) {
    $ponum = $default_po;
  }

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 2;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;
  $no_data = '';
  $one = 1;
  $no = 'N';
  $zero = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_number_compress, $part_number, $no_data, $one, $no, $no, $job_number, $description, $act_part_qty, $quantity, $zero, $zero, $zero, $act_part_tot_wt, $zero, $zero, $quantity, $zero, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $no_data, $size2, $length, $thick, $per, $no_data, $zero, $zero, $zero, $no_data, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $zero, $zero, $zero, $zero, $zero, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $no_data, $no_data, $no_data, $billing_quote_id, $billing_quote_price_seqno, $no_data, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  

 }

#------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 
 if (!empty($_POST['seqno'][2]) & !empty($_POST['quantity'][2])) {

$quantity = $_POST['quantity'][2];
$part_number = $_POST['part_number'][2];
$seqno = $_POST['seqno'][2];
$size2 = $_POST['size'][2];
$thick = $_POST['thick'][2];
$length = $_POST['length'][2];
$job_number = $_POST['job_number'][2];
$description = $_POST['description'][2];
$repeating_part = $_POST['repeating_part'][2];

  

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category,   
          process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2  WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $part_po_number = $row['po_number'];
  $exp_date = $row['q_exp_date'];
  $work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $finish = $row['finish'];
  $shipto_part_seqno = $row['shipto_address_seqno'];
  
  if (!empty($shipto_part_seqno)) {
    $def_shipto = $shipto_part_seqno;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';
    $shipto_adr_seqno = $def_shipto;

    $sql = "update SALESORDER_HEADER set shipto_adr_type = ?, shipto_name = ?, shipto_address_1 = ?, shipto_address_2 = ?, shipto_city = ?, shipto_state = ?, shipto_zip = ?, shipto_comments = ?, shipto_adr_seqno = ? where order_id = ?";

    $params = array($shipto_adr_type, $shipto_customer_name, $shipto_address1, $shipto_address2, $shipto_city, $shipto_state, $shipto_zip, $shipto_comments, $shipto_adr_seqno, $order_id);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}
}


  if (empty($ponum)) {
    $ponum = $default_po;
  }

  $sql = "select PROCESS_PART.pp_part_id_comp, PROCESS_PART.process_id, PROCESS_PART.process_rev, PROCESS_PART.pp_part_id, PROCESS_PART.pp_part_name, PROCESS_PART.pp_part_descript, PROCESS_PART.picture_id, PROCESS_PART.pp_part_weight, process_part.request_days, process_part.price, process_part.price_code, process_part.min_value, seqno, process_part.quote_id, process_part.part_specifications, lbs_per_ld, qty_per_ld, containers_per_ld, sq_in_per_ld, material, dimension1, dimension2, dimension3, dimension4, dimension5, dim2_string, thickness from PROCESS_PART WHERE (seqno = ?)";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $part_id_comp = $row['pp_part_id_comp'];
  $process_id = $row['process_id'];
  $process_rev = $row['process_rev'];
  $part_id = $row['pp_part_id'];
  $part_name = $row['pp_part_name'];
  $part_descript = $row['pp_part_descript'];
  $picture_id = $row['picture_id'];
  $part_weight = $row['pp_part_weight'];
  $request_days = $row['request_days'];
  $price = $row['price'];
  $price_code = $row['price_code'];
  $min_value = $row['min_value'];
  $seqno2 = $row['seqno'];
  $quote_id = 0;
  $part_specifications = $row['part_specifications'];
  $lbs_per_ld = $row['lbs_per_ld'];
  $qty_per_ld = $row['qty_per_ld'];
  $containers_per_ld = $row['containers_per_ld'];
  $sq_in_per_ld = $row['sq_in_per_ld'];
  $material = $row['material'];
  $dimension1 = $row['dimension1'];
  $dimension2 = $row['dimension2'];
  $dimension3 = $row['dimension3'];
  $dimension4 = $row['dimension4'];
  $dimension5 = $row['dimension5'];
  $dim2_string = $row['dim2_string'];
  $thickness = $row['thickness'];
  $part_total_weight = 0;

  if ($lbs_per_ld === null) {
    $lbs_per_ld = 0;
  }

  if ($qty_per_ld === null) {
    $qty_per_ld = 0;
  }

  if ($containers_per_ld === null) {
    $containers_per_ld = 0;
  }

  if (empty($process_id)) {
    
  $process_match = "N";

  $sql = "select count(*) as count1 from process_part_process_price where part_seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);

  $count1 = $row['count1'];

  if ($count1 === null) {
    $count1 = 0;
  }

  if ($count1 === 0) {

    $sql = "select count(*) as count2 from process_part_process where part_seqno = ?";

    $params = array($seqno);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);

    $count2 = $row['count2'];

    if ($count2 === null) {
      $count2 = 0;
    }

    if ($count2 > 0) {
      $process_match = "Y";
    }
  }
}
else {
  $process_match = "Y";
}

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category, process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2 WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);
  
  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $po_number = $row['po_number'];
  $q_exp_date = $row['q_exp_date'];
  $q_work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $shipto_address_seqno = $row['shipto_address_seqno'];
  $finish = $row['finish'];
  $freight_bill_id = '';
  $feright_charge = '0';
  $packing_list_num = '';
  $customer_job_num = '';
  $other_cust_num_1 = '';
  $other_cust_num_2 = '';
  $order_contact = '';
  $material_trade_name = '';
  $process_code = '';
  $from_order_id = 0;
  $duped_header = '';
  $total_containers = 0;
  $total_move_tickets = 1;
  $picture_id_num = 0;
  $picture_file = '';
  $order_comments = '';
  $process_dupe = 'Y';
  $current_area = '';
  $cod_dollars = 0;
  $total_dollars = 0;
  $price_ok = 'N';
  $quote_seqno = 0;
  $prepriced = 'N';
  $kanban_yn = 'N';
  $aircraft_num = '';
  $unit_number = '';
  $reference_number = '';
  $finish_ins = '';
  $tracking_num = '';
  $tc_type = 'V';

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 3;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) 
    VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_id_comp, $part_id, $process_id, $process_rev, $process_match, $add_part_to_process, $job_number, $description, $act_part_qty, $quantity, $part_weight, $part_weight, $part_weight, $act_part_tot_wt, $part_total_weight, $part_total_weight, $act_part_qty, $picture_id, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $type, $size2, $length, $thick, $per, $material, $sq_inches, $cu_inches, $size, $material, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $lbs_per_ld, $qty_per_ld, $containers_per_ld, $seqno2, $sq_in_per_ld, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $outgoing_part_id, $part_type, $part_category, $billing_quote_id, $billing_quote_price_seqno, $part_specifications, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

 }

 elseif (empty($_POST['seqno'][2]) & !empty($_POST['quantity'][2])) {
  
$quantity = $_POST['quantity'][2];
$part_number = $_POST['part_number'][2];
$seqno = $_POST['seqno'][2];
$size2 = $_POST['size'][2];
$thick = $_POST['thick'][2];
$length = $_POST['length'][2];
$job_number = $_POST['job_number'][2];
$description = $_POST['description'][2];
$repeating_part = $_POST['repeating_part'][2];
  
  $part_number_compress = str_replace(' ', '', $part_number);


  if (!empty($recv_from)) {
    
    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($recv_from);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $recv_customer_name = $row['company_name'];
    $address1 = $row['address_1'];
    $address2 = $row['address_2'];
    $city = $row['city'];
    $state = $row['state'];
    $zip = $row['zip_code'];
    $recv_from_comments = $row['comments'];
    $recv_adr_type = 'R';
    $recv_adr_seqno = $recv_from;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';

    if (empty($shipto_adr_seqno)) {

    $shipto_adr_seqno = $def_shipto;
  }
}

  if (empty($ponum)) {
    $ponum = $default_po;
  }

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 3;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;
  $no_data = '';
  $one = 1;
  $no = 'N';
  $zero = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_number_compress, $part_number, $no_data, $one, $no, $no, $job_number, $description, $act_part_qty, $quantity, $zero, $zero, $zero, $act_part_tot_wt, $zero, $zero, $quantity, $zero, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $no_data, $size2, $length, $thick, $per, $no_data, $zero, $zero, $zero, $no_data, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $zero, $zero, $zero, $zero, $zero, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $no_data, $no_data, $no_data, $billing_quote_id, $billing_quote_price_seqno, $no_data, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  

 }

 #--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

  if (!empty($_POST['seqno'][3]) & !empty($_POST['quantity'][3])) {

$quantity = $_POST['quantity'][3];
$part_number = $_POST['part_number'][3];
$seqno = $_POST['seqno'][3];
$size2 = $_POST['size'][3];
$thick = $_POST['thick'][3];
$length = $_POST['length'][3];
$job_number = $_POST['job_number'][3];
$description = $_POST['description'][3];
$repeating_part = $_POST['repeating_part'][3];

  

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category,   
          process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2  WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $part_po_number = $row['po_number'];
  $exp_date = $row['q_exp_date'];
  $work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $finish = $row['finish'];
  $shipto_part_seqno = $row['shipto_address_seqno'];
  
  if (!empty($shipto_part_seqno)) {
    $def_shipto = $shipto_part_seqno;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';
    $shipto_adr_seqno = $def_shipto;

    $sql = "update SALESORDER_HEADER set shipto_adr_type = ?, shipto_name = ?, shipto_address_1 = ?, shipto_address_2 = ?, shipto_city = ?, shipto_state = ?, shipto_zip = ?, shipto_comments = ?, shipto_adr_seqno = ? where order_id = ?";

    $params = array($shipto_adr_type, $shipto_customer_name, $shipto_address1, $shipto_address2, $shipto_city, $shipto_state, $shipto_zip, $shipto_comments, $shipto_adr_seqno, $order_id);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}
}


  if (empty($ponum)) {
    $ponum = $default_po;
  }

  $sql = "select PROCESS_PART.pp_part_id_comp, PROCESS_PART.process_id, PROCESS_PART.process_rev, PROCESS_PART.pp_part_id, PROCESS_PART.pp_part_name, PROCESS_PART.pp_part_descript, PROCESS_PART.picture_id, PROCESS_PART.pp_part_weight, process_part.request_days, process_part.price, process_part.price_code, process_part.min_value, seqno, process_part.quote_id, process_part.part_specifications, lbs_per_ld, qty_per_ld, containers_per_ld, sq_in_per_ld, material, dimension1, dimension2, dimension3, dimension4, dimension5, dim2_string, thickness from PROCESS_PART WHERE (seqno = ?)";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $part_id_comp = $row['pp_part_id_comp'];
  $process_id = $row['process_id'];
  $process_rev = $row['process_rev'];
  $part_id = $row['pp_part_id'];
  $part_name = $row['pp_part_name'];
  $part_descript = $row['pp_part_descript'];
  $picture_id = $row['picture_id'];
  $part_weight = $row['pp_part_weight'];
  $request_days = $row['request_days'];
  $price = $row['price'];
  $price_code = $row['price_code'];
  $min_value = $row['min_value'];
  $seqno2 = $row['seqno'];
  $quote_id = 0;
  $part_specifications = $row['part_specifications'];
  $lbs_per_ld = $row['lbs_per_ld'];
  $qty_per_ld = $row['qty_per_ld'];
  $containers_per_ld = $row['containers_per_ld'];
  $sq_in_per_ld = $row['sq_in_per_ld'];
  $material = $row['material'];
  $dimension1 = $row['dimension1'];
  $dimension2 = $row['dimension2'];
  $dimension3 = $row['dimension3'];
  $dimension4 = $row['dimension4'];
  $dimension5 = $row['dimension5'];
  $dim2_string = $row['dim2_string'];
  $thickness = $row['thickness'];
  $part_total_weight = 0;

  if ($lbs_per_ld === null) {
    $lbs_per_ld = 0;
  }

  if ($qty_per_ld === null) {
    $qty_per_ld = 0;
  }

  if ($containers_per_ld === null) {
    $containers_per_ld = 0;
  }

  if (empty($process_id)) {
    
  $process_match = "N";

  $sql = "select count(*) as count1 from process_part_process_price where part_seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);

  $count1 = $row['count1'];

  if ($count1 === null) {
    $count1 = 0;
  }

  if ($count1 === 0) {

    $sql = "select count(*) as count2 from process_part_process where part_seqno = ?";

    $params = array($seqno);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);

    $count2 = $row['count2'];

    if ($count2 === null) {
      $count2 = 0;
    }

    if ($count2 > 0) {
      $process_match = "Y";
    }
  }
}
else {
  $process_match = "Y";
}

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category, process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2 WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);
  
  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $po_number = $row['po_number'];
  $q_exp_date = $row['q_exp_date'];
  $q_work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $shipto_address_seqno = $row['shipto_address_seqno'];
  $finish = $row['finish'];
  $freight_bill_id = '';
  $feright_charge = '0';
  $packing_list_num = '';
  $customer_job_num = '';
  $other_cust_num_1 = '';
  $other_cust_num_2 = '';
  $order_contact = '';
  $material_trade_name = '';
  $process_code = '';
  $from_order_id = 0;
  $duped_header = '';
  $total_containers = 0;
  $total_move_tickets = 1;
  $picture_id_num = 0;
  $picture_file = '';
  $order_comments = '';
  $process_dupe = 'Y';
  $current_area = '';
  $cod_dollars = 0;
  $total_dollars = 0;
  $price_ok = 'N';
  $quote_seqno = 0;
  $prepriced = 'N';
  $kanban_yn = 'N';
  $aircraft_num = '';
  $unit_number = '';
  $reference_number = '';
  $finish_ins = '';
  $tracking_num = '';
  $tc_type = 'V';

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 4;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) 
    VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_id_comp, $part_id, $process_id, $process_rev, $process_match, $add_part_to_process, $job_number, $description, $act_part_qty, $quantity, $part_weight, $part_weight, $part_weight, $act_part_tot_wt, $part_total_weight, $part_total_weight, $act_part_qty, $picture_id, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $type, $size2, $length, $thick, $per, $material, $sq_inches, $cu_inches, $size, $material, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $lbs_per_ld, $qty_per_ld, $containers_per_ld, $seqno2, $sq_in_per_ld, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $outgoing_part_id, $part_type, $part_category, $billing_quote_id, $billing_quote_price_seqno, $part_specifications, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

 }

 elseif (empty($_POST['seqno'][3]) & !empty($_POST['quantity'][3])) {
  
$quantity = $_POST['quantity'][3];
$part_number = $_POST['part_number'][3];
$seqno = $_POST['seqno'][3];
$size2 = $_POST['size'][3];
$thick = $_POST['thick'][3];
$length = $_POST['length'][3];
$job_number = $_POST['job_number'][3];
$description = $_POST['description'][3];
$repeating_part = $_POST['repeating_part'][3];

  
  
  $part_number_compress = str_replace(' ', '', $part_number);


  if (!empty($recv_from)) {
    
    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($recv_from);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $recv_customer_name = $row['company_name'];
    $address1 = $row['address_1'];
    $address2 = $row['address_2'];
    $city = $row['city'];
    $state = $row['state'];
    $zip = $row['zip_code'];
    $recv_from_comments = $row['comments'];
    $recv_adr_type = 'R';
    $recv_adr_seqno = $recv_from;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';

    if (empty($shipto_adr_seqno)) {

    $shipto_adr_seqno = $def_shipto;
  }
}

  if (empty($ponum)) {
    $ponum = $default_po;
  }

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 4;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;
  $no_data = '';
  $one = 1;
  $no = 'N';
  $zero = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_number_compress, $part_number, $no_data, $one, $no, $no, $job_number, $description, $act_part_qty, $quantity, $zero, $zero, $zero, $act_part_tot_wt, $zero, $zero, $quantity, $zero, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $no_data, $size2, $length, $thick, $per, $no_data, $zero, $zero, $zero, $no_data, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $zero, $zero, $zero, $zero, $zero, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $no_data, $no_data, $no_data, $billing_quote_id, $billing_quote_price_seqno, $no_data, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  

 }

 #----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

  if (!empty($_POST['seqno'][4]) & !empty($_POST['quantity'][4])) {

$quantity = $_POST['quantity'][4];
$part_number = $_POST['part_number'][4];
$seqno = $_POST['seqno'][4];
$size2 = $_POST['size'][4];
$thick = $_POST['thick'][4];
$length = $_POST['length'][4];
$job_number = $_POST['job_number'][4];
$description = $_POST['description'][4];
$repeating_part = $_POST['repeating_part'][4];
  

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category,   
          process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2  WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $part_po_number = $row['po_number'];
  $exp_date = $row['q_exp_date'];
  $work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $finish = $row['finish'];
  $shipto_part_seqno = $row['shipto_address_seqno'];
  
  if (!empty($shipto_part_seqno)) {
    $def_shipto = $shipto_part_seqno;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';
    $shipto_adr_seqno = $def_shipto;

    $sql = "update SALESORDER_HEADER set shipto_adr_type = ?, shipto_name = ?, shipto_address_1 = ?, shipto_address_2 = ?, shipto_city = ?, shipto_state = ?, shipto_zip = ?, shipto_comments = ?, shipto_adr_seqno = ? where order_id = ?";

    $params = array($shipto_adr_type, $shipto_customer_name, $shipto_address1, $shipto_address2, $shipto_city, $shipto_state, $shipto_zip, $shipto_comments, $shipto_adr_seqno, $order_id);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}
}


  if (empty($ponum)) {
    $ponum = $default_po;
  }

  $sql = "select PROCESS_PART.pp_part_id_comp, PROCESS_PART.process_id, PROCESS_PART.process_rev, PROCESS_PART.pp_part_id, PROCESS_PART.pp_part_name, PROCESS_PART.pp_part_descript, PROCESS_PART.picture_id, PROCESS_PART.pp_part_weight, process_part.request_days, process_part.price, process_part.price_code, process_part.min_value, seqno, process_part.quote_id, process_part.part_specifications, lbs_per_ld, qty_per_ld, containers_per_ld, sq_in_per_ld, material, dimension1, dimension2, dimension3, dimension4, dimension5, dim2_string, thickness from PROCESS_PART WHERE (seqno = ?)";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $part_id_comp = $row['pp_part_id_comp'];
  $process_id = $row['process_id'];
  $process_rev = $row['process_rev'];
  $part_id = $row['pp_part_id'];
  $part_name = $row['pp_part_name'];
  $part_descript = $row['pp_part_descript'];
  $picture_id = $row['picture_id'];
  $part_weight = $row['pp_part_weight'];
  $request_days = $row['request_days'];
  $price = $row['price'];
  $price_code = $row['price_code'];
  $min_value = $row['min_value'];
  $seqno2 = $row['seqno'];
  $quote_id = 0;
  $part_specifications = $row['part_specifications'];
  $lbs_per_ld = $row['lbs_per_ld'];
  $qty_per_ld = $row['qty_per_ld'];
  $containers_per_ld = $row['containers_per_ld'];
  $sq_in_per_ld = $row['sq_in_per_ld'];
  $material = $row['material'];
  $dimension1 = $row['dimension1'];
  $dimension2 = $row['dimension2'];
  $dimension3 = $row['dimension3'];
  $dimension4 = $row['dimension4'];
  $dimension5 = $row['dimension5'];
  $dim2_string = $row['dim2_string'];
  $thickness = $row['thickness'];
  $part_total_weight = 0;

  if ($lbs_per_ld === null) {
    $lbs_per_ld = 0;
  }

  if ($qty_per_ld === null) {
    $qty_per_ld = 0;
  }

  if ($containers_per_ld === null) {
    $containers_per_ld = 0;
  }

  if (empty($process_id)) {
    
  $process_match = "N";

  $sql = "select count(*) as count1 from process_part_process_price where part_seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);

  $count1 = $row['count1'];

  if ($count1 === null) {
    $count1 = 0;
  }

  if ($count1 === 0) {

    $sql = "select count(*) as count2 from process_part_process where part_seqno = ?";

    $params = array($seqno);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);

    $count2 = $row['count2'];

    if ($count2 === null) {
      $count2 = 0;
    }

    if ($count2 > 0) {
      $process_match = "Y";
    }
  }
}
else {
  $process_match = "Y";
}

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category, process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2 WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);
  
  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $po_number = $row['po_number'];
  $q_exp_date = $row['q_exp_date'];
  $q_work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $shipto_address_seqno = $row['shipto_address_seqno'];
  $finish = $row['finish'];
  $freight_bill_id = '';
  $feright_charge = '0';
  $packing_list_num = '';
  $customer_job_num = '';
  $other_cust_num_1 = '';
  $other_cust_num_2 = '';
  $order_contact = '';
  $material_trade_name = '';
  $process_code = '';
  $from_order_id = 0;
  $duped_header = '';
  $total_containers = 0;
  $total_move_tickets = 1;
  $picture_id_num = 0;
  $picture_file = '';
  $order_comments = '';
  $process_dupe = 'Y';
  $current_area = '';
  $cod_dollars = 0;
  $total_dollars = 0;
  $price_ok = 'N';
  $quote_seqno = 0;
  $prepriced = 'N';
  $kanban_yn = 'N';
  $aircraft_num = '';
  $unit_number = '';
  $reference_number = '';
  $finish_ins = '';
  $tracking_num = '';
  $tc_type = 'V';

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 5;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) 
    VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_id_comp, $part_id, $process_id, $process_rev, $process_match, $add_part_to_process, $job_number, $description, $act_part_qty, $quantity, $part_weight, $part_weight, $part_weight, $act_part_tot_wt, $part_total_weight, $part_total_weight, $act_part_qty, $picture_id, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $type, $size2, $length, $thick, $per, $material, $sq_inches, $cu_inches, $size, $material, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $lbs_per_ld, $qty_per_ld, $containers_per_ld, $seqno2, $sq_in_per_ld, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $outgoing_part_id, $part_type, $part_category, $billing_quote_id, $billing_quote_price_seqno, $part_specifications, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

 }

 elseif (empty($_POST['seqno'][4]) & !empty($_POST['quantity'][4])) {
  
$quantity = $_POST['quantity'][4];
$part_number = $_POST['part_number'][4];
$seqno = $_POST['seqno'][4];
$size2 = $_POST['size'][4];
$thick = $_POST['thick'][4];
$length = $_POST['length'][4];
$job_number = $_POST['job_number'][4];
$description = $_POST['description'][4];
$repeating_part = $_POST['repeating_part'][4];


  
  
  $part_number_compress = str_replace(' ', '', $part_number);


  if (!empty($recv_from)) {
    
    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($recv_from);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $recv_customer_name = $row['company_name'];
    $address1 = $row['address_1'];
    $address2 = $row['address_2'];
    $city = $row['city'];
    $state = $row['state'];
    $zip = $row['zip_code'];
    $recv_from_comments = $row['comments'];
    $recv_adr_type = 'R';
    $recv_adr_seqno = $recv_from;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';

    if (empty($shipto_adr_seqno)) {

    $shipto_adr_seqno = $def_shipto;
  }
}

  if (empty($ponum)) {
    $ponum = $default_po;
  }

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 5;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;
  $no_data = '';
  $one = 1;
  $no = 'N';
  $zero = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_number_compress, $part_number, $no_data, $one, $no, $no, $job_number, $description, $act_part_qty, $quantity, $zero, $zero, $zero, $act_part_tot_wt, $zero, $zero, $quantity, $zero, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $no_data, $size2, $length, $thick, $per, $no_data, $zero, $zero, $zero, $no_data, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $zero, $zero, $zero, $zero, $zero, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $no_data, $no_data, $no_data, $billing_quote_id, $billing_quote_price_seqno, $no_data, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  

 }

 #-----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

  if (!empty($_POST['seqno'][5]) & !empty($_POST['quantity'][5])) {

$quantity = $_POST['quantity'][5];
$part_number = $_POST['part_number'][5];
$seqno = $_POST['seqno'][5];
$size2 = $_POST['size'][5];
$thick = $_POST['thick'][5];
$length = $_POST['length'][5];
$job_number = $_POST['job_number'][5];
$description = $_POST['description'][5];
$repeating_part = $_POST['repeating_part'][5];

  

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category,   
          process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2  WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $part_po_number = $row['po_number'];
  $exp_date = $row['q_exp_date'];
  $work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $finish = $row['finish'];
  $shipto_part_seqno = $row['shipto_address_seqno'];
  
  if (!empty($shipto_part_seqno)) {
    $def_shipto = $shipto_part_seqno;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';
    $shipto_adr_seqno = $def_shipto;

    $sql = "update SALESORDER_HEADER set shipto_adr_type = ?, shipto_name = ?, shipto_address_1 = ?, shipto_address_2 = ?, shipto_city = ?, shipto_state = ?, shipto_zip = ?, shipto_comments = ?, shipto_adr_seqno = ? where order_id = ?";

    $params = array($shipto_adr_type, $shipto_customer_name, $shipto_address1, $shipto_address2, $shipto_city, $shipto_state, $shipto_zip, $shipto_comments, $shipto_adr_seqno, $order_id);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}
}


  if (empty($ponum)) {
    $ponum = $default_po;
  }

  $sql = "select PROCESS_PART.pp_part_id_comp, PROCESS_PART.process_id, PROCESS_PART.process_rev, PROCESS_PART.pp_part_id, PROCESS_PART.pp_part_name, PROCESS_PART.pp_part_descript, PROCESS_PART.picture_id, PROCESS_PART.pp_part_weight, process_part.request_days, process_part.price, process_part.price_code, process_part.min_value, seqno, process_part.quote_id, process_part.part_specifications, lbs_per_ld, qty_per_ld, containers_per_ld, sq_in_per_ld, material, dimension1, dimension2, dimension3, dimension4, dimension5, dim2_string, thickness from PROCESS_PART WHERE (seqno = ?)";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $part_id_comp = $row['pp_part_id_comp'];
  $process_id = $row['process_id'];
  $process_rev = $row['process_rev'];
  $part_id = $row['pp_part_id'];
  $part_name = $row['pp_part_name'];
  $part_descript = $row['pp_part_descript'];
  $picture_id = $row['picture_id'];
  $part_weight = $row['pp_part_weight'];
  $request_days = $row['request_days'];
  $price = $row['price'];
  $price_code = $row['price_code'];
  $min_value = $row['min_value'];
  $seqno2 = $row['seqno'];
  $quote_id = 0;
  $part_specifications = $row['part_specifications'];
  $lbs_per_ld = $row['lbs_per_ld'];
  $qty_per_ld = $row['qty_per_ld'];
  $containers_per_ld = $row['containers_per_ld'];
  $sq_in_per_ld = $row['sq_in_per_ld'];
  $material = $row['material'];
  $dimension1 = $row['dimension1'];
  $dimension2 = $row['dimension2'];
  $dimension3 = $row['dimension3'];
  $dimension4 = $row['dimension4'];
  $dimension5 = $row['dimension5'];
  $dim2_string = $row['dim2_string'];
  $thickness = $row['thickness'];
  $part_total_weight = 0;

  if ($lbs_per_ld === null) {
    $lbs_per_ld = 0;
  }

  if ($qty_per_ld === null) {
    $qty_per_ld = 0;
  }

  if ($containers_per_ld === null) {
    $containers_per_ld = 0;
  }

  if (empty($process_id)) {
    
  $process_match = "N";

  $sql = "select count(*) as count1 from process_part_process_price where part_seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);

  $count1 = $row['count1'];

  if ($count1 === null) {
    $count1 = 0;
  }

  if ($count1 === 0) {

    $sql = "select count(*) as count2 from process_part_process where part_seqno = ?";

    $params = array($seqno);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);

    $count2 = $row['count2'];

    if ($count2 === null) {
      $count2 = 0;
    }

    if ($count2 > 0) {
      $process_match = "Y";
    }
  }
}
else {
  $process_match = "Y";
}

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category, process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2 WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);
  
  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $po_number = $row['po_number'];
  $q_exp_date = $row['q_exp_date'];
  $q_work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $shipto_address_seqno = $row['shipto_address_seqno'];
  $finish = $row['finish'];
  $freight_bill_id = '';
  $feright_charge = '0';
  $packing_list_num = '';
  $customer_job_num = '';
  $other_cust_num_1 = '';
  $other_cust_num_2 = '';
  $order_contact = '';
  $material_trade_name = '';
  $process_code = '';
  $from_order_id = 0;
  $duped_header = '';
  $total_containers = 0;
  $total_move_tickets = 1;
  $picture_id_num = 0;
  $picture_file = '';
  $order_comments = '';
  $process_dupe = 'Y';
  $current_area = '';
  $cod_dollars = 0;
  $total_dollars = 0;
  $price_ok = 'N';
  $quote_seqno = 0;
  $prepriced = 'N';
  $kanban_yn = 'N';
  $aircraft_num = '';
  $unit_number = '';
  $reference_number = '';
  $finish_ins = '';
  $tracking_num = '';
  $tc_type = 'V';

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 6;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) 
    VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_id_comp, $part_id, $process_id, $process_rev, $process_match, $add_part_to_process, $job_number, $description, $act_part_qty, $quantity, $part_weight, $part_weight, $part_weight, $act_part_tot_wt, $part_total_weight, $part_total_weight, $act_part_qty, $picture_id, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $type, $size2, $length, $thick, $per, $material, $sq_inches, $cu_inches, $size, $material, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $lbs_per_ld, $qty_per_ld, $containers_per_ld, $seqno2, $sq_in_per_ld, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $outgoing_part_id, $part_type, $part_category, $billing_quote_id, $billing_quote_price_seqno, $part_specifications, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

 }

 elseif (empty($_POST['seqno'][5]) & !empty($_POST['quantity'][5])) {
  
$quantity = $_POST['quantity'][5];
$part_number = $_POST['part_number'][5];
$seqno = $_POST['seqno'][5];
$size2 = $_POST['size'][5];
$thick = $_POST['thick'][5];
$length = $_POST['length'][5];
$job_number = $_POST['job_number'][5];
$description = $_POST['description'][5];
$repeating_part = $_POST['repeating_part'][5];


  
  
  $part_number_compress = str_replace(' ', '', $part_number);


  if (!empty($recv_from)) {
    
    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($recv_from);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $recv_customer_name = $row['company_name'];
    $address1 = $row['address_1'];
    $address2 = $row['address_2'];
    $city = $row['city'];
    $state = $row['state'];
    $zip = $row['zip_code'];
    $recv_from_comments = $row['comments'];
    $recv_adr_type = 'R';
    $recv_adr_seqno = $recv_from;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';

    if (empty($shipto_adr_seqno)) {

    $shipto_adr_seqno = $def_shipto;
  }
}

  if (empty($ponum)) {
    $ponum = $default_po;
  }

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 6;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;
  $no_data = '';
  $one = 1;
  $no = 'N';
  $zero = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_number_compress, $part_number, $no_data, $one, $no, $no, $job_number, $description, $act_part_qty, $quantity, $zero, $zero, $zero, $act_part_tot_wt, $zero, $zero, $quantity, $zero, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $no_data, $size2, $length, $thick, $per, $no_data, $zero, $zero, $zero, $no_data, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $zero, $zero, $zero, $zero, $zero, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $no_data, $no_data, $no_data, $billing_quote_id, $billing_quote_price_seqno, $no_data, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  

 }

 #-----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

  if (!empty($_POST['seqno'][6]) & !empty($_POST['quantity'][6])) {

$quantity = $_POST['quantity'][6];
$part_number = $_POST['part_number'][6];
$seqno = $_POST['seqno'][6];
$size2 = $_POST['size'][6];
$thick = $_POST['thick'][6];
$length = $_POST['length'][6];
$job_number = $_POST['job_number'][6];
$description = $_POST['description'][6];
$repeating_part = $_POST['repeating_part'][6];
  

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category,   
          process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2  WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $part_po_number = $row['po_number'];
  $exp_date = $row['q_exp_date'];
  $work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $finish = $row['finish'];
  $shipto_part_seqno = $row['shipto_address_seqno'];
  
  if (!empty($shipto_part_seqno)) {
    $def_shipto = $shipto_part_seqno;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';
    $shipto_adr_seqno = $def_shipto;

    $sql = "update SALESORDER_HEADER set shipto_adr_type = ?, shipto_name = ?, shipto_address_1 = ?, shipto_address_2 = ?, shipto_city = ?, shipto_state = ?, shipto_zip = ?, shipto_comments = ?, shipto_adr_seqno = ? where order_id = ?";

    $params = array($shipto_adr_type, $shipto_customer_name, $shipto_address1, $shipto_address2, $shipto_city, $shipto_state, $shipto_zip, $shipto_comments, $shipto_adr_seqno, $order_id);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}
}


  if (empty($ponum)) {
    $ponum = $default_po;
  }

  $sql = "select PROCESS_PART.pp_part_id_comp, PROCESS_PART.process_id, PROCESS_PART.process_rev, PROCESS_PART.pp_part_id, PROCESS_PART.pp_part_name, PROCESS_PART.pp_part_descript, PROCESS_PART.picture_id, PROCESS_PART.pp_part_weight, process_part.request_days, process_part.price, process_part.price_code, process_part.min_value, seqno, process_part.quote_id, process_part.part_specifications, lbs_per_ld, qty_per_ld, containers_per_ld, sq_in_per_ld, material, dimension1, dimension2, dimension3, dimension4, dimension5, dim2_string, thickness from PROCESS_PART WHERE (seqno = ?)";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $part_id_comp = $row['pp_part_id_comp'];
  $process_id = $row['process_id'];
  $process_rev = $row['process_rev'];
  $part_id = $row['pp_part_id'];
  $part_name = $row['pp_part_name'];
  $part_descript = $row['pp_part_descript'];
  $picture_id = $row['picture_id'];
  $part_weight = $row['pp_part_weight'];
  $request_days = $row['request_days'];
  $price = $row['price'];
  $price_code = $row['price_code'];
  $min_value = $row['min_value'];
  $seqno2 = $row['seqno'];
  $quote_id = 0;
  $part_specifications = $row['part_specifications'];
  $lbs_per_ld = $row['lbs_per_ld'];
  $qty_per_ld = $row['qty_per_ld'];
  $containers_per_ld = $row['containers_per_ld'];
  $sq_in_per_ld = $row['sq_in_per_ld'];
  $material = $row['material'];
  $dimension1 = $row['dimension1'];
  $dimension2 = $row['dimension2'];
  $dimension3 = $row['dimension3'];
  $dimension4 = $row['dimension4'];
  $dimension5 = $row['dimension5'];
  $dim2_string = $row['dim2_string'];
  $thickness = $row['thickness'];
  $part_total_weight = 0;

  if ($lbs_per_ld === null) {
    $lbs_per_ld = 0;
  }

  if ($qty_per_ld === null) {
    $qty_per_ld = 0;
  }

  if ($containers_per_ld === null) {
    $containers_per_ld = 0;
  }

  if (empty($process_id)) {
    
  $process_match = "N";

  $sql = "select count(*) as count1 from process_part_process_price where part_seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);

  $count1 = $row['count1'];

  if ($count1 === null) {
    $count1 = 0;
  }

  if ($count1 === 0) {

    $sql = "select count(*) as count2 from process_part_process where part_seqno = ?";

    $params = array($seqno);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);

    $count2 = $row['count2'];

    if ($count2 === null) {
      $count2 = 0;
    }

    if ($count2 > 0) {
      $process_match = "Y";
    }
  }
}
else {
  $process_match = "Y";
}

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category, process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2 WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);
  
  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $po_number = $row['po_number'];
  $q_exp_date = $row['q_exp_date'];
  $q_work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $shipto_address_seqno = $row['shipto_address_seqno'];
  $finish = $row['finish'];
  $freight_bill_id = '';
  $feright_charge = '0';
  $packing_list_num = '';
  $customer_job_num = '';
  $other_cust_num_1 = '';
  $other_cust_num_2 = '';
  $order_contact = '';
  $material_trade_name = '';
  $process_code = '';
  $from_order_id = 0;
  $duped_header = '';
  $total_containers = 0;
  $total_move_tickets = 1;
  $picture_id_num = 0;
  $picture_file = '';
  $order_comments = '';
  $process_dupe = 'Y';
  $current_area = '';
  $cod_dollars = 0;
  $total_dollars = 0;
  $price_ok = 'N';
  $quote_seqno = 0;
  $prepriced = 'N';
  $kanban_yn = 'N';
  $aircraft_num = '';
  $unit_number = '';
  $reference_number = '';
  $finish_ins = '';
  $tracking_num = '';
  $tc_type = 'V';

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 7;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) 
    VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_id_comp, $part_id, $process_id, $process_rev, $process_match, $add_part_to_process, $job_number, $description, $act_part_qty, $quantity, $part_weight, $part_weight, $part_weight, $act_part_tot_wt, $part_total_weight, $part_total_weight, $act_part_qty, $picture_id, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $type, $size2, $length, $thick, $per, $material, $sq_inches, $cu_inches, $size, $material, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $lbs_per_ld, $qty_per_ld, $containers_per_ld, $seqno2, $sq_in_per_ld, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $outgoing_part_id, $part_type, $part_category, $billing_quote_id, $billing_quote_price_seqno, $part_specifications, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

 }

 elseif (empty($_POST['seqno'][6]) & !empty($_POST['quantity'][6])) {
  
$quantity = $_POST['quantity'][6];
$part_number = $_POST['part_number'][6];
$seqno = $_POST['seqno'][6];
$size2 = $_POST['size'][6];
$thick = $_POST['thick'][6];
$length = $_POST['length'][6];
$job_number = $_POST['job_number'][6];
$description = $_POST['description'][6];
$repeating_part = $_POST['repeating_part'][6];
  
  
  $part_number_compress = str_replace(' ', '', $part_number);


  if (!empty($recv_from)) {
    
    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($recv_from);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $recv_customer_name = $row['company_name'];
    $address1 = $row['address_1'];
    $address2 = $row['address_2'];
    $city = $row['city'];
    $state = $row['state'];
    $zip = $row['zip_code'];
    $recv_from_comments = $row['comments'];
    $recv_adr_type = 'R';
    $recv_adr_seqno = $recv_from;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';

    if (empty($shipto_adr_seqno)) {

    $shipto_adr_seqno = $def_shipto;
  }
}

  if (empty($ponum)) {
    $ponum = $default_po;
  }

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 7;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;
  $no_data = '';
  $one = 1;
  $no = 'N';
  $zero = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_number_compress, $part_number, $no_data, $one, $no, $no, $job_number, $description, $act_part_qty, $quantity, $zero, $zero, $zero, $act_part_tot_wt, $zero, $zero, $quantity, $zero, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $no_data, $size2, $length, $thick, $per, $no_data, $zero, $zero, $zero, $no_data, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $zero, $zero, $zero, $zero, $zero, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $no_data, $no_data, $no_data, $billing_quote_id, $billing_quote_price_seqno, $no_data, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  

 }

 #----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

  if (!empty($_POST['seqno'][7]) & !empty($_POST['quantity'][7])) {

$quantity = $_POST['quantity'][7];
$part_number = $_POST['part_number'][7];
$seqno = $_POST['seqno'][7];
$size2 = $_POST['size'][7];
$thick = $_POST['thick'][7];
$length = $_POST['length'][7];
$job_number = $_POST['job_number'][7];
$description = $_POST['description'][7];
$repeating_part = $_POST['repeating_part'][7];

  

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category,   
          process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2  WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $part_po_number = $row['po_number'];
  $exp_date = $row['q_exp_date'];
  $work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $finish = $row['finish'];
  $shipto_part_seqno = $row['shipto_address_seqno'];
  
  if (!empty($shipto_part_seqno)) {
    $def_shipto = $shipto_part_seqno;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';
    $shipto_adr_seqno = $def_shipto;

    $sql = "update SALESORDER_HEADER set shipto_adr_type = ?, shipto_name = ?, shipto_address_1 = ?, shipto_address_2 = ?, shipto_city = ?, shipto_state = ?, shipto_zip = ?, shipto_comments = ?, shipto_adr_seqno = ? where order_id = ?";

    $params = array($shipto_adr_type, $shipto_customer_name, $shipto_address1, $shipto_address2, $shipto_city, $shipto_state, $shipto_zip, $shipto_comments, $shipto_adr_seqno, $order_id);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}
}


  if (empty($ponum)) {
    $ponum = $default_po;
  }

  $sql = "select PROCESS_PART.pp_part_id_comp, PROCESS_PART.process_id, PROCESS_PART.process_rev, PROCESS_PART.pp_part_id, PROCESS_PART.pp_part_name, PROCESS_PART.pp_part_descript, PROCESS_PART.picture_id, PROCESS_PART.pp_part_weight, process_part.request_days, process_part.price, process_part.price_code, process_part.min_value, seqno, process_part.quote_id, process_part.part_specifications, lbs_per_ld, qty_per_ld, containers_per_ld, sq_in_per_ld, material, dimension1, dimension2, dimension3, dimension4, dimension5, dim2_string, thickness from PROCESS_PART WHERE (seqno = ?)";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $part_id_comp = $row['pp_part_id_comp'];
  $process_id = $row['process_id'];
  $process_rev = $row['process_rev'];
  $part_id = $row['pp_part_id'];
  $part_name = $row['pp_part_name'];
  $part_descript = $row['pp_part_descript'];
  $picture_id = $row['picture_id'];
  $part_weight = $row['pp_part_weight'];
  $request_days = $row['request_days'];
  $price = $row['price'];
  $price_code = $row['price_code'];
  $min_value = $row['min_value'];
  $seqno2 = $row['seqno'];
  $quote_id = 0;
  $part_specifications = $row['part_specifications'];
  $lbs_per_ld = $row['lbs_per_ld'];
  $qty_per_ld = $row['qty_per_ld'];
  $containers_per_ld = $row['containers_per_ld'];
  $sq_in_per_ld = $row['sq_in_per_ld'];
  $material = $row['material'];
  $dimension1 = $row['dimension1'];
  $dimension2 = $row['dimension2'];
  $dimension3 = $row['dimension3'];
  $dimension4 = $row['dimension4'];
  $dimension5 = $row['dimension5'];
  $dim2_string = $row['dim2_string'];
  $thickness = $row['thickness'];
  $part_total_weight = 0;

  if ($lbs_per_ld === null) {
    $lbs_per_ld = 0;
  }

  if ($qty_per_ld === null) {
    $qty_per_ld = 0;
  }

  if ($containers_per_ld === null) {
    $containers_per_ld = 0;
  }

  if (empty($process_id)) {
    
  $process_match = "N";

  $sql = "select count(*) as count1 from process_part_process_price where part_seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);

  $count1 = $row['count1'];

  if ($count1 === null) {
    $count1 = 0;
  }

  if ($count1 === 0) {

    $sql = "select count(*) as count2 from process_part_process where part_seqno = ?";

    $params = array($seqno);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);

    $count2 = $row['count2'];

    if ($count2 === null) {
      $count2 = 0;
    }

    if ($count2 > 0) {
      $process_match = "Y";
    }
  }
}
else {
  $process_match = "Y";
}

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category, process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2 WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);
  
  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $po_number = $row['po_number'];
  $q_exp_date = $row['q_exp_date'];
  $q_work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $shipto_address_seqno = $row['shipto_address_seqno'];
  $finish = $row['finish'];
  $freight_bill_id = '';
  $feright_charge = '0';
  $packing_list_num = '';
  $customer_job_num = '';
  $other_cust_num_1 = '';
  $other_cust_num_2 = '';
  $order_contact = '';
  $material_trade_name = '';
  $process_code = '';
  $from_order_id = 0;
  $duped_header = '';
  $total_containers = 0;
  $total_move_tickets = 1;
  $picture_id_num = 0;
  $picture_file = '';
  $order_comments = '';
  $process_dupe = 'Y';
  $current_area = '';
  $cod_dollars = 0;
  $total_dollars = 0;
  $price_ok = 'N';
  $quote_seqno = 0;
  $prepriced = 'N';
  $kanban_yn = 'N';
  $aircraft_num = '';
  $unit_number = '';
  $reference_number = '';
  $finish_ins = '';
  $tracking_num = '';
  $tc_type = 'V';

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 8;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) 
    VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_id_comp, $part_id, $process_id, $process_rev, $process_match, $add_part_to_process, $job_number, $description, $act_part_qty, $quantity, $part_weight, $part_weight, $part_weight, $act_part_tot_wt, $part_total_weight, $part_total_weight, $act_part_qty, $picture_id, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $type, $size2, $length, $thick, $per, $material, $sq_inches, $cu_inches, $size, $material, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $lbs_per_ld, $qty_per_ld, $containers_per_ld, $seqno2, $sq_in_per_ld, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $outgoing_part_id, $part_type, $part_category, $billing_quote_id, $billing_quote_price_seqno, $part_specifications, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

 }

 elseif (empty($_POST['seqno'][7]) & !empty($_POST['quantity'][7])) {
  
$quantity = $_POST['quantity'][7];
$part_number = $_POST['part_number'][7];
$seqno = $_POST['seqno'][7];
$size2 = $_POST['size'][7];
$thick = $_POST['thick'][7];
$length = $_POST['length'][7];
$job_number = $_POST['job_number'][7];
$description = $_POST['description'][7];
$repeating_part = $_POST['repeating_part'][7];

  
  
  $part_number_compress = str_replace(' ', '', $part_number);


  if (!empty($recv_from)) {
    
    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($recv_from);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $recv_customer_name = $row['company_name'];
    $address1 = $row['address_1'];
    $address2 = $row['address_2'];
    $city = $row['city'];
    $state = $row['state'];
    $zip = $row['zip_code'];
    $recv_from_comments = $row['comments'];
    $recv_adr_type = 'R';
    $recv_adr_seqno = $recv_from;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';

    if (empty($shipto_adr_seqno)) {

    $shipto_adr_seqno = $def_shipto;
  }
}

  if (empty($ponum)) {
    $ponum = $default_po;
  }

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 8;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;
  $no_data = '';
  $one = 1;
  $no = 'N';
  $zero = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_number_compress, $part_number, $no_data, $one, $no, $no, $job_number, $description, $act_part_qty, $quantity, $zero, $zero, $zero, $act_part_tot_wt, $zero, $zero, $quantity, $zero, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $no_data, $size2, $length, $thick, $per, $no_data, $zero, $zero, $zero, $no_data, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $zero, $zero, $zero, $zero, $zero, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $no_data, $no_data, $no_data, $billing_quote_id, $billing_quote_price_seqno, $no_data, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  

 }

 #-----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

  if (!empty($_POST['seqno'][8]) & !empty($_POST['quantity'][8])) {

$quantity = $_POST['quantity'][8];
$part_number = $_POST['part_number'][8];
$seqno = $_POST['seqno'][8];
$size2 = $_POST['size'][8];
$thick = $_POST['thick'][8];
$length = $_POST['length'][8];
$job_number = $_POST['job_number'][8];
$description = $_POST['description'][8];
$repeating_part = $_POST['repeating_part'][8];


  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category,   
          process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2  WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $part_po_number = $row['po_number'];
  $exp_date = $row['q_exp_date'];
  $work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $finish = $row['finish'];
  $shipto_part_seqno = $row['shipto_address_seqno'];
  
  if (!empty($shipto_part_seqno)) {
    $def_shipto = $shipto_part_seqno;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';
    $shipto_adr_seqno = $def_shipto;

    $sql = "update SALESORDER_HEADER set shipto_adr_type = ?, shipto_name = ?, shipto_address_1 = ?, shipto_address_2 = ?, shipto_city = ?, shipto_state = ?, shipto_zip = ?, shipto_comments = ?, shipto_adr_seqno = ? where order_id = ?";

    $params = array($shipto_adr_type, $shipto_customer_name, $shipto_address1, $shipto_address2, $shipto_city, $shipto_state, $shipto_zip, $shipto_comments, $shipto_adr_seqno, $order_id);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}
}


  if (empty($ponum)) {
    $ponum = $default_po;
  }

  $sql = "select PROCESS_PART.pp_part_id_comp, PROCESS_PART.process_id, PROCESS_PART.process_rev, PROCESS_PART.pp_part_id, PROCESS_PART.pp_part_name, PROCESS_PART.pp_part_descript, PROCESS_PART.picture_id, PROCESS_PART.pp_part_weight, process_part.request_days, process_part.price, process_part.price_code, process_part.min_value, seqno, process_part.quote_id, process_part.part_specifications, lbs_per_ld, qty_per_ld, containers_per_ld, sq_in_per_ld, material, dimension1, dimension2, dimension3, dimension4, dimension5, dim2_string, thickness from PROCESS_PART WHERE (seqno = ?)";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $part_id_comp = $row['pp_part_id_comp'];
  $process_id = $row['process_id'];
  $process_rev = $row['process_rev'];
  $part_id = $row['pp_part_id'];
  $part_name = $row['pp_part_name'];
  $part_descript = $row['pp_part_descript'];
  $picture_id = $row['picture_id'];
  $part_weight = $row['pp_part_weight'];
  $request_days = $row['request_days'];
  $price = $row['price'];
  $price_code = $row['price_code'];
  $min_value = $row['min_value'];
  $seqno2 = $row['seqno'];
  $quote_id = 0;
  $part_specifications = $row['part_specifications'];
  $lbs_per_ld = $row['lbs_per_ld'];
  $qty_per_ld = $row['qty_per_ld'];
  $containers_per_ld = $row['containers_per_ld'];
  $sq_in_per_ld = $row['sq_in_per_ld'];
  $material = $row['material'];
  $dimension1 = $row['dimension1'];
  $dimension2 = $row['dimension2'];
  $dimension3 = $row['dimension3'];
  $dimension4 = $row['dimension4'];
  $dimension5 = $row['dimension5'];
  $dim2_string = $row['dim2_string'];
  $thickness = $row['thickness'];
  $part_total_weight = 0;

  if ($lbs_per_ld === null) {
    $lbs_per_ld = 0;
  }

  if ($qty_per_ld === null) {
    $qty_per_ld = 0;
  }

  if ($containers_per_ld === null) {
    $containers_per_ld = 0;
  }

  if (empty($process_id)) {
    
  $process_match = "N";

  $sql = "select count(*) as count1 from process_part_process_price where part_seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);

  $count1 = $row['count1'];

  if ($count1 === null) {
    $count1 = 0;
  }

  if ($count1 === 0) {

    $sql = "select count(*) as count2 from process_part_process where part_seqno = ?";

    $params = array($seqno);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);

    $count2 = $row['count2'];

    if ($count2 === null) {
      $count2 = 0;
    }

    if ($count2 > 0) {
      $process_match = "Y";
    }
  }
}
else {
  $process_match = "Y";
}

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category, process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2 WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);
  
  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $po_number = $row['po_number'];
  $q_exp_date = $row['q_exp_date'];
  $q_work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $shipto_address_seqno = $row['shipto_address_seqno'];
  $finish = $row['finish'];
  $freight_bill_id = '';
  $feright_charge = '0';
  $packing_list_num = '';
  $customer_job_num = '';
  $other_cust_num_1 = '';
  $other_cust_num_2 = '';
  $order_contact = '';
  $material_trade_name = '';
  $process_code = '';
  $from_order_id = 0;
  $duped_header = '';
  $total_containers = 0;
  $total_move_tickets = 1;
  $picture_id_num = 0;
  $picture_file = '';
  $order_comments = '';
  $process_dupe = 'Y';
  $current_area = '';
  $cod_dollars = 0;
  $total_dollars = 0;
  $price_ok = 'N';
  $quote_seqno = 0;
  $prepriced = 'N';
  $kanban_yn = 'N';
  $aircraft_num = '';
  $unit_number = '';
  $reference_number = '';
  $finish_ins = '';
  $tracking_num = '';
  $tc_type = 'V';

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 9;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;



  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) 
    VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_id_comp, $part_id, $process_id, $process_rev, $process_match, $add_part_to_process, $job_number, $description, $act_part_qty, $quantity, $part_weight, $part_weight, $part_weight, $act_part_tot_wt, $part_total_weight, $part_total_weight, $act_part_qty, $picture_id, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $type, $size2, $length, $thick, $per, $material, $sq_inches, $cu_inches, $size, $material, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $lbs_per_ld, $qty_per_ld, $containers_per_ld, $seqno2, $sq_in_per_ld, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $outgoing_part_id, $part_type, $part_category, $billing_quote_id, $billing_quote_price_seqno, $part_specifications, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

 }

 elseif (empty($_POST['seqno'][8]) & !empty($_POST['quantity'][8])) {
  
$quantity = $_POST['quantity'][8];
$part_number = $_POST['part_number'][8];
$seqno = $_POST['seqno'][8];
$size2 = $_POST['size'][8];
$thick = $_POST['thick'][8];
$length = $_POST['length'][8];
$job_number = $_POST['job_number'][8];
$description = $_POST['description'][8];
$repeating_part = $_POST['repeating_part'][8];


  
  
  $part_number_compress = str_replace(' ', '', $part_number);


  if (!empty($recv_from)) {
    
    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($recv_from);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $recv_customer_name = $row['company_name'];
    $address1 = $row['address_1'];
    $address2 = $row['address_2'];
    $city = $row['city'];
    $state = $row['state'];
    $zip = $row['zip_code'];
    $recv_from_comments = $row['comments'];
    $recv_adr_type = 'R';
    $recv_adr_seqno = $recv_from;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';

    if (empty($shipto_adr_seqno)) {

    $shipto_adr_seqno = $def_shipto;
  }
}

  if (empty($ponum)) {
    $ponum = $default_po;
  }

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 9;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;
  $no_data = '';
  $one = 1;
  $no = 'N';
  $zero = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_number_compress, $part_number, $no_data, $one, $no, $no, $job_number, $description, $act_part_qty, $quantity, $zero, $zero, $zero, $act_part_tot_wt, $zero, $zero, $quantity, $zero, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $no_data, $size2, $length, $thick, $per, $no_data, $zero, $zero, $zero, $no_data, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $zero, $zero, $zero, $zero, $zero, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $no_data, $no_data, $no_data, $billing_quote_id, $billing_quote_price_seqno, $no_data, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  

 }

 #----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

  if (!empty($_POST['seqno'][9]) & !empty($_POST['quantity'][9])) {

$quantity = $_POST['quantity'][9];
$part_number = $_POST['part_number'][9];
$seqno = $_POST['seqno'][9];
$size2 = $_POST['size'][9];
$thick = $_POST['thick'][9];
$length = $_POST['length'][9];
$job_number = $_POST['job_number'][9];
$description = $_POST['description'][9];
$repeating_part = $_POST['repeating_part'][9];

  

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category,   
          process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2  WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $part_po_number = $row['po_number'];
  $exp_date = $row['q_exp_date'];
  $work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $finish = $row['finish'];
  $shipto_part_seqno = $row['shipto_address_seqno'];
  
  if (!empty($shipto_part_seqno)) {
    $def_shipto = $shipto_part_seqno;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';
    $shipto_adr_seqno = $def_shipto;

    $sql = "update SALESORDER_HEADER set shipto_adr_type = ?, shipto_name = ?, shipto_address_1 = ?, shipto_address_2 = ?, shipto_city = ?, shipto_state = ?, shipto_zip = ?, shipto_comments = ?, shipto_adr_seqno = ? where order_id = ?";

    $params = array($shipto_adr_type, $shipto_customer_name, $shipto_address1, $shipto_address2, $shipto_city, $shipto_state, $shipto_zip, $shipto_comments, $shipto_adr_seqno, $order_id);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}
}


  if (empty($ponum)) {
    $ponum = $default_po;
  }

  $sql = "select PROCESS_PART.pp_part_id_comp, PROCESS_PART.process_id, PROCESS_PART.process_rev, PROCESS_PART.pp_part_id, PROCESS_PART.pp_part_name, PROCESS_PART.pp_part_descript, PROCESS_PART.picture_id, PROCESS_PART.pp_part_weight, process_part.request_days, process_part.price, process_part.price_code, process_part.min_value, seqno, process_part.quote_id, process_part.part_specifications, lbs_per_ld, qty_per_ld, containers_per_ld, sq_in_per_ld, material, dimension1, dimension2, dimension3, dimension4, dimension5, dim2_string, thickness from PROCESS_PART WHERE (seqno = ?)";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $part_id_comp = $row['pp_part_id_comp'];
  $process_id = $row['process_id'];
  $process_rev = $row['process_rev'];
  $part_id = $row['pp_part_id'];
  $part_name = $row['pp_part_name'];
  $part_descript = $row['pp_part_descript'];
  $picture_id = $row['picture_id'];
  $part_weight = $row['pp_part_weight'];
  $request_days = $row['request_days'];
  $price = $row['price'];
  $price_code = $row['price_code'];
  $min_value = $row['min_value'];
  $seqno2 = $row['seqno'];
  $quote_id = 0;
  $part_specifications = $row['part_specifications'];
  $lbs_per_ld = $row['lbs_per_ld'];
  $qty_per_ld = $row['qty_per_ld'];
  $containers_per_ld = $row['containers_per_ld'];
  $sq_in_per_ld = $row['sq_in_per_ld'];
  $material = $row['material'];
  $dimension1 = $row['dimension1'];
  $dimension2 = $row['dimension2'];
  $dimension3 = $row['dimension3'];
  $dimension4 = $row['dimension4'];
  $dimension5 = $row['dimension5'];
  $dim2_string = $row['dim2_string'];
  $thickness = $row['thickness'];
  $part_total_weight = 0;

  if ($lbs_per_ld === null) {
    $lbs_per_ld = 0;
  }

  if ($qty_per_ld === null) {
    $qty_per_ld = 0;
  }

  if ($containers_per_ld === null) {
    $containers_per_ld = 0;
  }

  if (empty($process_id)) {
    
  $process_match = "N";

  $sql = "select count(*) as count1 from process_part_process_price where part_seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);

  $count1 = $row['count1'];

  if ($count1 === null) {
    $count1 = 0;
  }

  if ($count1 === 0) {

    $sql = "select count(*) as count2 from process_part_process where part_seqno = ?";

    $params = array($seqno);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);

    $count2 = $row['count2'];

    if ($count2 === null) {
      $count2 = 0;
    }

    if ($count2 > 0) {
      $process_match = "Y";
    }
  }
}
else {
  $process_match = "Y";
}

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category, process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2 WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);
  
  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $po_number = $row['po_number'];
  $q_exp_date = $row['q_exp_date'];
  $q_work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $shipto_address_seqno = $row['shipto_address_seqno'];
  $finish = $row['finish'];
  $freight_bill_id = '';
  $feright_charge = '0';
  $packing_list_num = '';
  $customer_job_num = '';
  $other_cust_num_1 = '';
  $other_cust_num_2 = '';
  $order_contact = '';
  $material_trade_name = '';
  $process_code = '';
  $from_order_id = 0;
  $duped_header = '';
  $total_containers = 0;
  $total_move_tickets = 1;
  $picture_id_num = 0;
  $picture_file = '';
  $order_comments = '';
  $process_dupe = 'Y';
  $current_area = '';
  $cod_dollars = 0;
  $total_dollars = 0;
  $price_ok = 'N';
  $quote_seqno = 0;
  $prepriced = 'N';
  $kanban_yn = 'N';
  $aircraft_num = '';
  $unit_number = '';
  $reference_number = '';
  $finish_ins = '';
  $tracking_num = '';
  $tc_type = 'V';

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 10;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) 
    VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_id_comp, $part_id, $process_id, $process_rev, $process_match, $add_part_to_process, $job_number, $description, $act_part_qty, $quantity, $part_weight, $part_weight, $part_weight, $act_part_tot_wt, $part_total_weight, $part_total_weight, $act_part_qty, $picture_id, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $type, $size2, $length, $thick, $per, $material, $sq_inches, $cu_inches, $size, $material, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $lbs_per_ld, $qty_per_ld, $containers_per_ld, $seqno2, $sq_in_per_ld, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $outgoing_part_id, $part_type, $part_category, $billing_quote_id, $billing_quote_price_seqno, $part_specifications, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

 }

 elseif (empty($_POST['seqno'][9]) & !empty($_POST['quantity'][9])) {
  
$quantity = $_POST['quantity'][9];
$part_number = $_POST['part_number'][9];
$seqno = $_POST['seqno'][9];
$size2 = $_POST['size'][9];
$thick = $_POST['thick'][9];
$length = $_POST['length'][9];
$job_number = $_POST['job_number'][9];
$description = $_POST['description'][9];
$repeating_part = $_POST['repeating_part'][9];


  
  
  $part_number_compress = str_replace(' ', '', $part_number);


  if (!empty($recv_from)) {
    
    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($recv_from);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $recv_customer_name = $row['company_name'];
    $address1 = $row['address_1'];
    $address2 = $row['address_2'];
    $city = $row['city'];
    $state = $row['state'];
    $zip = $row['zip_code'];
    $recv_from_comments = $row['comments'];
    $recv_adr_type = 'R';
    $recv_adr_seqno = $recv_from;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';

    if (empty($shipto_adr_seqno)) {

    $shipto_adr_seqno = $def_shipto;
  }
}

  if (empty($ponum)) {
    $ponum = $default_po;
  }

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 10;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;
  $no_data = '';
  $one = 1;
  $no = 'N';
  $zero = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_number_compress, $part_number, $no_data, $one, $no, $no, $job_number, $description, $act_part_qty, $quantity, $zero, $zero, $zero, $act_part_tot_wt, $zero, $zero, $quantity, $zero, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $no_data, $size2, $length, $thick, $per, $no_data, $zero, $zero, $zero, $no_data, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $zero, $zero, $zero, $zero, $zero, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $no_data, $no_data, $no_data, $billing_quote_id, $billing_quote_price_seqno, $no_data, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  

 }

 #-----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

   if (!empty($_POST['seqno'][10]) & !empty($_POST['quantity'][10])) {

$quantity = $_POST['quantity'][10];
$part_number = $_POST['part_number'][10];
$seqno = $_POST['seqno'][10];
$size2 = $_POST['size'][10];
$thick = $_POST['thick'][10];
$length = $_POST['length'][10];
$job_number = $_POST['job_number'][10];
$description = $_POST['description'][10];
$repeating_part = $_POST['repeating_part'][10];
  
  

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category,   
          process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2  WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $part_po_number = $row['po_number'];
  $exp_date = $row['q_exp_date'];
  $work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $finish = $row['finish'];
  $shipto_part_seqno = $row['shipto_address_seqno'];
  
  if (!empty($shipto_part_seqno)) {
    $def_shipto = $shipto_part_seqno;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';
    $shipto_adr_seqno = $def_shipto;

    $sql = "update SALESORDER_HEADER set shipto_adr_type = ?, shipto_name = ?, shipto_address_1 = ?, shipto_address_2 = ?, shipto_city = ?, shipto_state = ?, shipto_zip = ?, shipto_comments = ?, shipto_adr_seqno = ? where order_id = ?";

    $params = array($shipto_adr_type, $shipto_customer_name, $shipto_address1, $shipto_address2, $shipto_city, $shipto_state, $shipto_zip, $shipto_comments, $shipto_adr_seqno, $order_id);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}
}


  if (empty($ponum)) {
    $ponum = $default_po;
  }

  $sql = "select PROCESS_PART.pp_part_id_comp, PROCESS_PART.process_id, PROCESS_PART.process_rev, PROCESS_PART.pp_part_id, PROCESS_PART.pp_part_name, PROCESS_PART.pp_part_descript, PROCESS_PART.picture_id, PROCESS_PART.pp_part_weight, process_part.request_days, process_part.price, process_part.price_code, process_part.min_value, seqno, process_part.quote_id, process_part.part_specifications, lbs_per_ld, qty_per_ld, containers_per_ld, sq_in_per_ld, material, dimension1, dimension2, dimension3, dimension4, dimension5, dim2_string, thickness from PROCESS_PART WHERE (seqno = ?)";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $part_id_comp = $row['pp_part_id_comp'];
  $process_id = $row['process_id'];
  $process_rev = $row['process_rev'];
  $part_id = $row['pp_part_id'];
  $part_name = $row['pp_part_name'];
  $part_descript = $row['pp_part_descript'];
  $picture_id = $row['picture_id'];
  $part_weight = $row['pp_part_weight'];
  $request_days = $row['request_days'];
  $price = $row['price'];
  $price_code = $row['price_code'];
  $min_value = $row['min_value'];
  $seqno2 = $row['seqno'];
  $quote_id = 0;
  $part_specifications = $row['part_specifications'];
  $lbs_per_ld = $row['lbs_per_ld'];
  $qty_per_ld = $row['qty_per_ld'];
  $containers_per_ld = $row['containers_per_ld'];
  $sq_in_per_ld = $row['sq_in_per_ld'];
  $material = $row['material'];
  $dimension1 = $row['dimension1'];
  $dimension2 = $row['dimension2'];
  $dimension3 = $row['dimension3'];
  $dimension4 = $row['dimension4'];
  $dimension5 = $row['dimension5'];
  $dim2_string = $row['dim2_string'];
  $thickness = $row['thickness'];
  $part_total_weight = 0;

  if ($lbs_per_ld === null) {
    $lbs_per_ld = 0;
  }

  if ($qty_per_ld === null) {
    $qty_per_ld = 0;
  }

  if ($containers_per_ld === null) {
    $containers_per_ld = 0;
  }

  if (empty($process_id)) {
    
  $process_match = "N";

  $sql = "select count(*) as count1 from process_part_process_price where part_seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);

  $count1 = $row['count1'];

  if ($count1 === null) {
    $count1 = 0;
  }

  if ($count1 === 0) {

    $sql = "select count(*) as count2 from process_part_process where part_seqno = ?";

    $params = array($seqno);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);

    $count2 = $row['count2'];

    if ($count2 === null) {
      $count2 = 0;
    }

    if ($count2 > 0) {
      $process_match = "Y";
    }
  }
}
else {
  $process_match = "Y";
}

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category, process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2 WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);
  
  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $po_number = $row['po_number'];
  $q_exp_date = $row['q_exp_date'];
  $q_work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $shipto_address_seqno = $row['shipto_address_seqno'];
  $finish = $row['finish'];
  $freight_bill_id = '';
  $feright_charge = '0';
  $packing_list_num = '';
  $customer_job_num = '';
  $other_cust_num_1 = '';
  $other_cust_num_2 = '';
  $order_contact = '';
  $material_trade_name = '';
  $process_code = '';
  $from_order_id = 0;
  $duped_header = '';
  $total_containers = 0;
  $total_move_tickets = 1;
  $picture_id_num = 0;
  $picture_file = '';
  $order_comments = '';
  $process_dupe = 'Y';
  $current_area = '';
  $cod_dollars = 0;
  $total_dollars = 0;
  $price_ok = 'N';
  $quote_seqno = 0;
  $prepriced = 'N';
  $kanban_yn = 'N';
  $aircraft_num = '';
  $unit_number = '';
  $reference_number = '';
  $finish_ins = '';
  $tracking_num = '';
  $tc_type = 'V';

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 11;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;

  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) 
    VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_id_comp, $part_id, $process_id, $process_rev, $process_match, $add_part_to_process, $job_number, $description, $act_part_qty, $quantity, $part_weight, $part_weight, $part_weight, $act_part_tot_wt, $part_total_weight, $part_total_weight, $act_part_qty, $picture_id, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $type, $size2, $length, $thick, $per, $material, $sq_inches, $cu_inches, $size, $material, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $lbs_per_ld, $qty_per_ld, $containers_per_ld, $seqno2, $sq_in_per_ld, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $outgoing_part_id, $part_type, $part_category, $billing_quote_id, $billing_quote_price_seqno, $part_specifications, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

 }

 elseif (empty($_POST['seqno'][10]) & !empty($_POST['quantity'][10])) {
  
$quantity = $_POST['quantity'][10];
$part_number = $_POST['part_number'][10];
$seqno = $_POST['seqno'][10];
$size2 = $_POST['size'][10];
$thick = $_POST['thick'][10];
$length = $_POST['length'][10];
$job_number = $_POST['job_number'][10];
$description = $_POST['description'][10];
$repeating_part = $_POST['repeating_part'][10];


  
  
  $part_number_compress = str_replace(' ', '', $part_number);


  if (!empty($recv_from)) {
    
    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($recv_from);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $recv_customer_name = $row['company_name'];
    $address1 = $row['address_1'];
    $address2 = $row['address_2'];
    $city = $row['city'];
    $state = $row['state'];
    $zip = $row['zip_code'];
    $recv_from_comments = $row['comments'];
    $recv_adr_type = 'R';
    $recv_adr_seqno = $recv_from;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';

    if (empty($shipto_adr_seqno)) {

    $shipto_adr_seqno = $def_shipto;
  }
}

  if (empty($ponum)) {
    $ponum = $default_po;
  }

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 11;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;
  $no_data = '';
  $one = 1;
  $no = 'N';
  $zero = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_number_compress, $part_number, $no_data, $one, $no, $no, $job_number, $description, $act_part_qty, $quantity, $zero, $zero, $zero, $act_part_tot_wt, $zero, $zero, $quantity, $zero, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $no_data, $size2, $length, $thick, $per, $no_data, $zero, $zero, $zero, $no_data, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $zero, $zero, $zero, $zero, $zero, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $no_data, $no_data, $no_data, $billing_quote_id, $billing_quote_price_seqno, $no_data, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  

 }

 #----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

   if (!empty($_POST['seqno'][11]) & !empty($_POST['quantity'][11])) {

$quantity = $_POST['quantity'][11];
$part_number = $_POST['part_number'][11];
$seqno = $_POST['seqno'][11];
$size2 = $_POST['size'][11];
$thick = $_POST['thick'][11];
$length = $_POST['length'][11];
$job_number = $_POST['job_number'][11];
$description = $_POST['description'][11];
$repeating_part = $_POST['repeating_part'][11];

  

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category,   
          process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2  WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $part_po_number = $row['po_number'];
  $exp_date = $row['q_exp_date'];
  $work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $finish = $row['finish'];
  $shipto_part_seqno = $row['shipto_address_seqno'];
  
  if (!empty($shipto_part_seqno)) {
    $def_shipto = $shipto_part_seqno;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';
    $shipto_adr_seqno = $def_shipto;

    $sql = "update SALESORDER_HEADER set shipto_adr_type = ?, shipto_name = ?, shipto_address_1 = ?, shipto_address_2 = ?, shipto_city = ?, shipto_state = ?, shipto_zip = ?, shipto_comments = ?, shipto_adr_seqno = ? where order_id = ?";

    $params = array($shipto_adr_type, $shipto_customer_name, $shipto_address1, $shipto_address2, $shipto_city, $shipto_state, $shipto_zip, $shipto_comments, $shipto_adr_seqno, $order_id);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}
}


  if (empty($ponum)) {
    $ponum = $default_po;
  }

  $sql = "select PROCESS_PART.pp_part_id_comp, PROCESS_PART.process_id, PROCESS_PART.process_rev, PROCESS_PART.pp_part_id, PROCESS_PART.pp_part_name, PROCESS_PART.pp_part_descript, PROCESS_PART.picture_id, PROCESS_PART.pp_part_weight, process_part.request_days, process_part.price, process_part.price_code, process_part.min_value, seqno, process_part.quote_id, process_part.part_specifications, lbs_per_ld, qty_per_ld, containers_per_ld, sq_in_per_ld, material, dimension1, dimension2, dimension3, dimension4, dimension5, dim2_string, thickness from PROCESS_PART WHERE (seqno = ?)";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $part_id_comp = $row['pp_part_id_comp'];
  $process_id = $row['process_id'];
  $process_rev = $row['process_rev'];
  $part_id = $row['pp_part_id'];
  $part_name = $row['pp_part_name'];
  $part_descript = $row['pp_part_descript'];
  $picture_id = $row['picture_id'];
  $part_weight = $row['pp_part_weight'];
  $request_days = $row['request_days'];
  $price = $row['price'];
  $price_code = $row['price_code'];
  $min_value = $row['min_value'];
  $seqno2 = $row['seqno'];
  $quote_id = 0;
  $part_specifications = $row['part_specifications'];
  $lbs_per_ld = $row['lbs_per_ld'];
  $qty_per_ld = $row['qty_per_ld'];
  $containers_per_ld = $row['containers_per_ld'];
  $sq_in_per_ld = $row['sq_in_per_ld'];
  $material = $row['material'];
  $dimension1 = $row['dimension1'];
  $dimension2 = $row['dimension2'];
  $dimension3 = $row['dimension3'];
  $dimension4 = $row['dimension4'];
  $dimension5 = $row['dimension5'];
  $dim2_string = $row['dim2_string'];
  $thickness = $row['thickness'];
  $part_total_weight = 0;

  if ($lbs_per_ld === null) {
    $lbs_per_ld = 0;
  }

  if ($qty_per_ld === null) {
    $qty_per_ld = 0;
  }

  if ($containers_per_ld === null) {
    $containers_per_ld = 0;
  }

  if (empty($process_id)) {
    
  $process_match = "N";

  $sql = "select count(*) as count1 from process_part_process_price where part_seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);

  $count1 = $row['count1'];

  if ($count1 === null) {
    $count1 = 0;
  }

  if ($count1 === 0) {

    $sql = "select count(*) as count2 from process_part_process where part_seqno = ?";

    $params = array($seqno);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);

    $count2 = $row['count2'];

    if ($count2 === null) {
      $count2 = 0;
    }

    if ($count2 > 0) {
      $process_match = "Y";
    }
  }
}
else {
  $process_match = "Y";
}

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category, process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2 WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);
  
  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $po_number = $row['po_number'];
  $q_exp_date = $row['q_exp_date'];
  $q_work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $shipto_address_seqno = $row['shipto_address_seqno'];
  $finish = $row['finish'];
  $freight_bill_id = '';
  $feright_charge = '0';
  $packing_list_num = '';
  $customer_job_num = '';
  $other_cust_num_1 = '';
  $other_cust_num_2 = '';
  $order_contact = '';
  $material_trade_name = '';
  $process_code = '';
  $from_order_id = 0;
  $duped_header = '';
  $total_containers = 0;
  $total_move_tickets = 1;
  $picture_id_num = 0;
  $picture_file = '';
  $order_comments = '';
  $process_dupe = 'Y';
  $current_area = '';
  $cod_dollars = 0;
  $total_dollars = 0;
  $price_ok = 'N';
  $quote_seqno = 0;
  $prepriced = 'N';
  $kanban_yn = 'N';
  $aircraft_num = '';
  $unit_number = '';
  $reference_number = '';
  $finish_ins = '';
  $tracking_num = '';
  $tc_type = 'V';

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 12;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) 
    VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_id_comp, $part_id, $process_id, $process_rev, $process_match, $add_part_to_process, $job_number, $description, $act_part_qty, $quantity, $part_weight, $part_weight, $part_weight, $act_part_tot_wt, $part_total_weight, $part_total_weight, $act_part_qty, $picture_id, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $type, $size2, $length, $thick, $per, $material, $sq_inches, $cu_inches, $size, $material, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $lbs_per_ld, $qty_per_ld, $containers_per_ld, $seqno2, $sq_in_per_ld, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $outgoing_part_id, $part_type, $part_category, $billing_quote_id, $billing_quote_price_seqno, $part_specifications, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

 }

 elseif (empty($_POST['seqno'][11]) & !empty($_POST['quantity'][11])) {
  
$quantity = $_POST['quantity'][11];
$part_number = $_POST['part_number'][11];
$seqno = $_POST['seqno'][11];
$size2 = $_POST['size'][11];
$thick = $_POST['thick'][11];
$length = $_POST['length'][11];
$job_number = $_POST['job_number'][11];
$description = $_POST['description'][11];
$repeating_part = $_POST['repeating_part'][11];


  
  
  $part_number_compress = str_replace(' ', '', $part_number);


  if (!empty($recv_from)) {
    
    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($recv_from);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $recv_customer_name = $row['company_name'];
    $address1 = $row['address_1'];
    $address2 = $row['address_2'];
    $city = $row['city'];
    $state = $row['state'];
    $zip = $row['zip_code'];
    $recv_from_comments = $row['comments'];
    $recv_adr_type = 'R';
    $recv_adr_seqno = $recv_from;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';

    if (empty($shipto_adr_seqno)) {

    $shipto_adr_seqno = $def_shipto;
  }
}

  if (empty($ponum)) {
    $ponum = $default_po;
  }

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 12;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;
  $no_data = '';
  $one = 1;
  $no = 'N';
  $zero = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_number_compress, $part_number, $no_data, $one, $no, $no, $job_number, $description, $act_part_qty, $quantity, $zero, $zero, $zero, $act_part_tot_wt, $zero, $zero, $quantity, $zero, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $no_data, $size2, $length, $thick, $per, $no_data, $zero, $zero, $zero, $no_data, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $zero, $zero, $zero, $zero, $zero, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $no_data, $no_data, $no_data, $billing_quote_id, $billing_quote_price_seqno, $no_data, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  

 }

 #-----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

   if (!empty($_POST['seqno'][12]) & !empty($_POST['quantity'][12])) {

$quantity = $_POST['quantity'][12];
$part_number = $_POST['part_number'][12];
$seqno = $_POST['seqno'][12];
$size2 = $_POST['size'][12];
$thick = $_POST['thick'][12];
$length = $_POST['length'][12];
$job_number = $_POST['job_number'][12];
$description = $_POST['description'][12];
$repeating_part = $_POST['repeating_part'][12];

  

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category,   
          process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2  WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $part_po_number = $row['po_number'];
  $exp_date = $row['q_exp_date'];
  $work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $finish = $row['finish'];
  $shipto_part_seqno = $row['shipto_address_seqno'];
  
  if (!empty($shipto_part_seqno)) {
    $def_shipto = $shipto_part_seqno;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';
    $shipto_adr_seqno = $def_shipto;

    $sql = "update SALESORDER_HEADER set shipto_adr_type = ?, shipto_name = ?, shipto_address_1 = ?, shipto_address_2 = ?, shipto_city = ?, shipto_state = ?, shipto_zip = ?, shipto_comments = ?, shipto_adr_seqno = ? where order_id = ?";

    $params = array($shipto_adr_type, $shipto_customer_name, $shipto_address1, $shipto_address2, $shipto_city, $shipto_state, $shipto_zip, $shipto_comments, $shipto_adr_seqno, $order_id);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}
}


  if (empty($ponum)) {
    $ponum = $default_po;
  }

  $sql = "select PROCESS_PART.pp_part_id_comp, PROCESS_PART.process_id, PROCESS_PART.process_rev, PROCESS_PART.pp_part_id, PROCESS_PART.pp_part_name, PROCESS_PART.pp_part_descript, PROCESS_PART.picture_id, PROCESS_PART.pp_part_weight, process_part.request_days, process_part.price, process_part.price_code, process_part.min_value, seqno, process_part.quote_id, process_part.part_specifications, lbs_per_ld, qty_per_ld, containers_per_ld, sq_in_per_ld, material, dimension1, dimension2, dimension3, dimension4, dimension5, dim2_string, thickness from PROCESS_PART WHERE (seqno = ?)";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $part_id_comp = $row['pp_part_id_comp'];
  $process_id = $row['process_id'];
  $process_rev = $row['process_rev'];
  $part_id = $row['pp_part_id'];
  $part_name = $row['pp_part_name'];
  $part_descript = $row['pp_part_descript'];
  $picture_id = $row['picture_id'];
  $part_weight = $row['pp_part_weight'];
  $request_days = $row['request_days'];
  $price = $row['price'];
  $price_code = $row['price_code'];
  $min_value = $row['min_value'];
  $seqno2 = $row['seqno'];
  $quote_id = 0;
  $part_specifications = $row['part_specifications'];
  $lbs_per_ld = $row['lbs_per_ld'];
  $qty_per_ld = $row['qty_per_ld'];
  $containers_per_ld = $row['containers_per_ld'];
  $sq_in_per_ld = $row['sq_in_per_ld'];
  $material = $row['material'];
  $dimension1 = $row['dimension1'];
  $dimension2 = $row['dimension2'];
  $dimension3 = $row['dimension3'];
  $dimension4 = $row['dimension4'];
  $dimension5 = $row['dimension5'];
  $dim2_string = $row['dim2_string'];
  $thickness = $row['thickness'];
  $part_total_weight = 0;

  if ($lbs_per_ld === null) {
    $lbs_per_ld = 0;
  }

  if ($qty_per_ld === null) {
    $qty_per_ld = 0;
  }

  if ($containers_per_ld === null) {
    $containers_per_ld = 0;
  }

  if (empty($process_id)) {
    
  $process_match = "N";

  $sql = "select count(*) as count1 from process_part_process_price where part_seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);

  $count1 = $row['count1'];

  if ($count1 === null) {
    $count1 = 0;
  }

  if ($count1 === 0) {

    $sql = "select count(*) as count2 from process_part_process where part_seqno = ?";

    $params = array($seqno);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);

    $count2 = $row['count2'];

    if ($count2 === null) {
      $count2 = 0;
    }

    if ($count2 > 0) {
      $process_match = "Y";
    }
  }
}
else {
  $process_match = "Y";
}

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category, process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2 WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);
  
  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $po_number = $row['po_number'];
  $q_exp_date = $row['q_exp_date'];
  $q_work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $shipto_address_seqno = $row['shipto_address_seqno'];
  $finish = $row['finish'];
  $freight_bill_id = '';
  $feright_charge = '0';
  $packing_list_num = '';
  $customer_job_num = '';
  $other_cust_num_1 = '';
  $other_cust_num_2 = '';
  $order_contact = '';
  $material_trade_name = '';
  $process_code = '';
  $from_order_id = 0;
  $duped_header = '';
  $total_containers = 0;
  $total_move_tickets = 1;
  $picture_id_num = 0;
  $picture_file = '';
  $order_comments = '';
  $process_dupe = 'Y';
  $current_area = '';
  $cod_dollars = 0;
  $total_dollars = 0;
  $price_ok = 'N';
  $quote_seqno = 0;
  $prepriced = 'N';
  $kanban_yn = 'N';
  $aircraft_num = '';
  $unit_number = '';
  $reference_number = '';
  $finish_ins = '';
  $tracking_num = '';
  $tc_type = 'V';

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 13;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) 
    VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_id_comp, $part_id, $process_id, $process_rev, $process_match, $add_part_to_process, $job_number, $description, $act_part_qty, $quantity, $part_weight, $part_weight, $part_weight, $act_part_tot_wt, $part_total_weight, $part_total_weight, $act_part_qty, $picture_id, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $type, $size2, $length, $thick, $per, $material, $sq_inches, $cu_inches, $size, $material, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $lbs_per_ld, $qty_per_ld, $containers_per_ld, $seqno2, $sq_in_per_ld, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $outgoing_part_id, $part_type, $part_category, $billing_quote_id, $billing_quote_price_seqno, $part_specifications, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

 }

 elseif (empty($_POST['seqno'][12]) & !empty($_POST['quantity'][12])) {
  
$quantity = $_POST['quantity'][12];
$part_number = $_POST['part_number'][12];
$seqno = $_POST['seqno'][12];
$size2 = $_POST['size'][12];
$thick = $_POST['thick'][12];
$length = $_POST['length'][12];
$job_number = $_POST['job_number'][12];
$description = $_POST['description'][12];
$repeating_part = $_POST['repeating_part'][12];


  
  
  $part_number_compress = str_replace(' ', '', $part_number);


  if (!empty($recv_from)) {
    
    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($recv_from);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $recv_customer_name = $row['company_name'];
    $address1 = $row['address_1'];
    $address2 = $row['address_2'];
    $city = $row['city'];
    $state = $row['state'];
    $zip = $row['zip_code'];
    $recv_from_comments = $row['comments'];
    $recv_adr_type = 'R';
    $recv_adr_seqno = $recv_from;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';

    if (empty($shipto_adr_seqno)) {

    $shipto_adr_seqno = $def_shipto;
  }
}

  if (empty($ponum)) {
    $ponum = $default_po;
  }

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 13;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;
  $no_data = '';
  $one = 1;
  $no = 'N';
  $zero = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_number_compress, $part_number, $no_data, $one, $no, $no, $job_number, $description, $act_part_qty, $quantity, $zero, $zero, $zero, $act_part_tot_wt, $zero, $zero, $quantity, $zero, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $no_data, $size2, $length, $thick, $per, $no_data, $zero, $zero, $zero, $no_data, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $zero, $zero, $zero, $zero, $zero, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $no_data, $no_data, $no_data, $billing_quote_id, $billing_quote_price_seqno, $no_data, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  

 }

 #-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

   if (!empty($_POST['seqno'][13]) & !empty($_POST['quantity'][13])) {

$quantity = $_POST['quantity'][13];
$part_number = $_POST['part_number'][13];
$seqno = $_POST['seqno'][13];
$size2 = $_POST['size'][13];
$thick = $_POST['thick'][13];
$length = $_POST['length'][13];
$job_number = $_POST['job_number'][13];
$description = $_POST['description'][13];
$repeating_part = $_POST['repeating_part'][13];
  

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category,   
          process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2  WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $part_po_number = $row['po_number'];
  $exp_date = $row['q_exp_date'];
  $work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $finish = $row['finish'];
  $shipto_part_seqno = $row['shipto_address_seqno'];
  
  if (!empty($shipto_part_seqno)) {
    $def_shipto = $shipto_part_seqno;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';
    $shipto_adr_seqno = $def_shipto;

    $sql = "update SALESORDER_HEADER set shipto_adr_type = ?, shipto_name = ?, shipto_address_1 = ?, shipto_address_2 = ?, shipto_city = ?, shipto_state = ?, shipto_zip = ?, shipto_comments = ?, shipto_adr_seqno = ? where order_id = ?";

    $params = array($shipto_adr_type, $shipto_customer_name, $shipto_address1, $shipto_address2, $shipto_city, $shipto_state, $shipto_zip, $shipto_comments, $shipto_adr_seqno, $order_id);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}
}


  if (empty($ponum)) {
    $ponum = $default_po;
  }

  $sql = "select PROCESS_PART.pp_part_id_comp, PROCESS_PART.process_id, PROCESS_PART.process_rev, PROCESS_PART.pp_part_id, PROCESS_PART.pp_part_name, PROCESS_PART.pp_part_descript, PROCESS_PART.picture_id, PROCESS_PART.pp_part_weight, process_part.request_days, process_part.price, process_part.price_code, process_part.min_value, seqno, process_part.quote_id, process_part.part_specifications, lbs_per_ld, qty_per_ld, containers_per_ld, sq_in_per_ld, material, dimension1, dimension2, dimension3, dimension4, dimension5, dim2_string, thickness from PROCESS_PART WHERE (seqno = ?)";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $part_id_comp = $row['pp_part_id_comp'];
  $process_id = $row['process_id'];
  $process_rev = $row['process_rev'];
  $part_id = $row['pp_part_id'];
  $part_name = $row['pp_part_name'];
  $part_descript = $row['pp_part_descript'];
  $picture_id = $row['picture_id'];
  $part_weight = $row['pp_part_weight'];
  $request_days = $row['request_days'];
  $price = $row['price'];
  $price_code = $row['price_code'];
  $min_value = $row['min_value'];
  $seqno2 = $row['seqno'];
  $quote_id = 0;
  $part_specifications = $row['part_specifications'];
  $lbs_per_ld = $row['lbs_per_ld'];
  $qty_per_ld = $row['qty_per_ld'];
  $containers_per_ld = $row['containers_per_ld'];
  $sq_in_per_ld = $row['sq_in_per_ld'];
  $material = $row['material'];
  $dimension1 = $row['dimension1'];
  $dimension2 = $row['dimension2'];
  $dimension3 = $row['dimension3'];
  $dimension4 = $row['dimension4'];
  $dimension5 = $row['dimension5'];
  $dim2_string = $row['dim2_string'];
  $thickness = $row['thickness'];
  $part_total_weight = 0;

  if ($lbs_per_ld === null) {
    $lbs_per_ld = 0;
  }

  if ($qty_per_ld === null) {
    $qty_per_ld = 0;
  }

  if ($containers_per_ld === null) {
    $containers_per_ld = 0;
  }

  if (empty($process_id)) {
    
  $process_match = "N";

  $sql = "select count(*) as count1 from process_part_process_price where part_seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);

  $count1 = $row['count1'];

  if ($count1 === null) {
    $count1 = 0;
  }

  if ($count1 === 0) {

    $sql = "select count(*) as count2 from process_part_process where part_seqno = ?";

    $params = array($seqno);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);

    $count2 = $row['count2'];

    if ($count2 === null) {
      $count2 = 0;
    }

    if ($count2 > 0) {
      $process_match = "Y";
    }
  }
}
else {
  $process_match = "Y";
}

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category, process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2 WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);
  
  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $po_number = $row['po_number'];
  $q_exp_date = $row['q_exp_date'];
  $q_work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $shipto_address_seqno = $row['shipto_address_seqno'];
  $finish = $row['finish'];
  $freight_bill_id = '';
  $feright_charge = '0';
  $packing_list_num = '';
  $customer_job_num = '';
  $other_cust_num_1 = '';
  $other_cust_num_2 = '';
  $order_contact = '';
  $material_trade_name = '';
  $process_code = '';
  $from_order_id = 0;
  $duped_header = '';
  $total_containers = 0;
  $total_move_tickets = 1;
  $picture_id_num = 0;
  $picture_file = '';
  $order_comments = '';
  $process_dupe = 'Y';
  $current_area = '';
  $cod_dollars = 0;
  $total_dollars = 0;
  $price_ok = 'N';
  $quote_seqno = 0;
  $prepriced = 'N';
  $kanban_yn = 'N';
  $aircraft_num = '';
  $unit_number = '';
  $reference_number = '';
  $finish_ins = '';
  $tracking_num = '';
  $tc_type = 'V';

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 14;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) 
    VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_id_comp, $part_id, $process_id, $process_rev, $process_match, $add_part_to_process, $job_number, $description, $act_part_qty, $quantity, $part_weight, $part_weight, $part_weight, $act_part_tot_wt, $part_total_weight, $part_total_weight, $act_part_qty, $picture_id, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $type, $size2, $length, $thick, $per, $material, $sq_inches, $cu_inches, $size, $material, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $lbs_per_ld, $qty_per_ld, $containers_per_ld, $seqno2, $sq_in_per_ld, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $outgoing_part_id, $part_type, $part_category, $billing_quote_id, $billing_quote_price_seqno, $part_specifications, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

 }

 elseif (empty($_POST['seqno'][13]) & !empty($_POST['quantity'][13])) {
  
$quantity = $_POST['quantity'][13];
$part_number = $_POST['part_number'][13];
$seqno = $_POST['seqno'][13];
$size2 = $_POST['size'][13];
$thick = $_POST['thick'][13];
$length = $_POST['length'][13];
$job_number = $_POST['job_number'][13];
$description = $_POST['description'][13];
$repeating_part = $_POST['repeating_part'][13];

  
  
  $part_number_compress = str_replace(' ', '', $part_number);


  if (!empty($recv_from)) {
    
    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($recv_from);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $recv_customer_name = $row['company_name'];
    $address1 = $row['address_1'];
    $address2 = $row['address_2'];
    $city = $row['city'];
    $state = $row['state'];
    $zip = $row['zip_code'];
    $recv_from_comments = $row['comments'];
    $recv_adr_type = 'R';
    $recv_adr_seqno = $recv_from;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';

    if (empty($shipto_adr_seqno)) {

    $shipto_adr_seqno = $def_shipto;
  }
}

  if (empty($ponum)) {
    $ponum = $default_po;
  }

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 14;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;
  $no_data = '';
  $one = 1;
  $no = 'N';
  $zero = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_number_compress, $part_number, $no_data, $one, $no, $no, $job_number, $description, $act_part_qty, $quantity, $zero, $zero, $zero, $act_part_tot_wt, $zero, $zero, $quantity, $zero, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $no_data, $size2, $length, $thick, $per, $no_data, $zero, $zero, $zero, $no_data, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $zero, $zero, $zero, $zero, $zero, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $no_data, $no_data, $no_data, $billing_quote_id, $billing_quote_price_seqno, $no_data, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  

 }

 #----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

   if (!empty($_POST['seqno'][14]) & !empty($_POST['quantity'][14])) {

$quantity = $_POST['quantity'][14];
$part_number = $_POST['part_number'][14];
$seqno = $_POST['seqno'][14];
$size2 = $_POST['size'][14];
$thick = $_POST['thick'][14];
$length = $_POST['length'][14];
$job_number = $_POST['job_number'][14];
$description = $_POST['description'][14];
$repeating_part = $_POST['repeating_part'][14];
  

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category,   
          process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2  WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $part_po_number = $row['po_number'];
  $exp_date = $row['q_exp_date'];
  $work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $finish = $row['finish'];
  $shipto_part_seqno = $row['shipto_address_seqno'];
  
  if (!empty($shipto_part_seqno)) {
    $def_shipto = $shipto_part_seqno;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';
    $shipto_adr_seqno = $def_shipto;

    $sql = "update SALESORDER_HEADER set shipto_adr_type = ?, shipto_name = ?, shipto_address_1 = ?, shipto_address_2 = ?, shipto_city = ?, shipto_state = ?, shipto_zip = ?, shipto_comments = ?, shipto_adr_seqno = ? where order_id = ?";

    $params = array($shipto_adr_type, $shipto_customer_name, $shipto_address1, $shipto_address2, $shipto_city, $shipto_state, $shipto_zip, $shipto_comments, $shipto_adr_seqno, $order_id);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}
}


  if (empty($ponum)) {
    $ponum = $default_po;
  }

  $sql = "select PROCESS_PART.pp_part_id_comp, PROCESS_PART.process_id, PROCESS_PART.process_rev, PROCESS_PART.pp_part_id, PROCESS_PART.pp_part_name, PROCESS_PART.pp_part_descript, PROCESS_PART.picture_id, PROCESS_PART.pp_part_weight, process_part.request_days, process_part.price, process_part.price_code, process_part.min_value, seqno, process_part.quote_id, process_part.part_specifications, lbs_per_ld, qty_per_ld, containers_per_ld, sq_in_per_ld, material, dimension1, dimension2, dimension3, dimension4, dimension5, dim2_string, thickness from PROCESS_PART WHERE (seqno = ?)";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $part_id_comp = $row['pp_part_id_comp'];
  $process_id = $row['process_id'];
  $process_rev = $row['process_rev'];
  $part_id = $row['pp_part_id'];
  $part_name = $row['pp_part_name'];
  $part_descript = $row['pp_part_descript'];
  $picture_id = $row['picture_id'];
  $part_weight = $row['pp_part_weight'];
  $request_days = $row['request_days'];
  $price = $row['price'];
  $price_code = $row['price_code'];
  $min_value = $row['min_value'];
  $seqno2 = $row['seqno'];
  $quote_id = 0;
  $part_specifications = $row['part_specifications'];
  $lbs_per_ld = $row['lbs_per_ld'];
  $qty_per_ld = $row['qty_per_ld'];
  $containers_per_ld = $row['containers_per_ld'];
  $sq_in_per_ld = $row['sq_in_per_ld'];
  $material = $row['material'];
  $dimension1 = $row['dimension1'];
  $dimension2 = $row['dimension2'];
  $dimension3 = $row['dimension3'];
  $dimension4 = $row['dimension4'];
  $dimension5 = $row['dimension5'];
  $dim2_string = $row['dim2_string'];
  $thickness = $row['thickness'];
  $part_total_weight = 0;

  if ($lbs_per_ld === null) {
    $lbs_per_ld = 0;
  }

  if ($qty_per_ld === null) {
    $qty_per_ld = 0;
  }

  if ($containers_per_ld === null) {
    $containers_per_ld = 0;
  }

  if (empty($process_id)) {
    
  $process_match = "N";

  $sql = "select count(*) as count1 from process_part_process_price where part_seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);

  $count1 = $row['count1'];

  if ($count1 === null) {
    $count1 = 0;
  }

  if ($count1 === 0) {

    $sql = "select count(*) as count2 from process_part_process where part_seqno = ?";

    $params = array($seqno);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);

    $count2 = $row['count2'];

    if ($count2 === null) {
      $count2 = 0;
    }

    if ($count2 > 0) {
      $process_match = "Y";
    }
  }
}
else {
  $process_match = "Y";
}

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category, process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2 WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);
  
  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $po_number = $row['po_number'];
  $q_exp_date = $row['q_exp_date'];
  $q_work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $shipto_address_seqno = $row['shipto_address_seqno'];
  $finish = $row['finish'];
  $freight_bill_id = '';
  $feright_charge = '0';
  $packing_list_num = '';
  $customer_job_num = '';
  $other_cust_num_1 = '';
  $other_cust_num_2 = '';
  $order_contact = '';
  $material_trade_name = '';
  $process_code = '';
  $from_order_id = 0;
  $duped_header = '';
  $total_containers = 0;
  $total_move_tickets = 1;
  $picture_id_num = 0;
  $picture_file = '';
  $order_comments = '';
  $process_dupe = 'Y';
  $current_area = '';
  $cod_dollars = 0;
  $total_dollars = 0;
  $price_ok = 'N';
  $quote_seqno = 0;
  $prepriced = 'N';
  $kanban_yn = 'N';
  $aircraft_num = '';
  $unit_number = '';
  $reference_number = '';
  $finish_ins = '';
  $tracking_num = '';
  $tc_type = 'V';

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 15;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) 
    VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_id_comp, $part_id, $process_id, $process_rev, $process_match, $add_part_to_process, $job_number, $description, $act_part_qty, $quantity, $part_weight, $part_weight, $part_weight, $act_part_tot_wt, $part_total_weight, $part_total_weight, $act_part_qty, $picture_id, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $type, $size2, $length, $thick, $per, $material, $sq_inches, $cu_inches, $size, $material, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $lbs_per_ld, $qty_per_ld, $containers_per_ld, $seqno2, $sq_in_per_ld, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $outgoing_part_id, $part_type, $part_category, $billing_quote_id, $billing_quote_price_seqno, $part_specifications, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

 }

 elseif (empty($_POST['seqno'][14]) & !empty($_POST['quantity'][14])) {
  
$quantity = $_POST['quantity'][14];
$part_number = $_POST['part_number'][14];
$seqno = $_POST['seqno'][14];
$size2 = $_POST['size'][14];
$thick = $_POST['thick'][14];
$length = $_POST['length'][14];
$job_number = $_POST['job_number'][14];
$description = $_POST['description'][14];
$repeating_part = $_POST['repeating_part'][14];


  
  
  $part_number_compress = str_replace(' ', '', $part_number);


  if (!empty($recv_from)) {
    
    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($recv_from);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $recv_customer_name = $row['company_name'];
    $address1 = $row['address_1'];
    $address2 = $row['address_2'];
    $city = $row['city'];
    $state = $row['state'];
    $zip = $row['zip_code'];
    $recv_from_comments = $row['comments'];
    $recv_adr_type = 'R';
    $recv_adr_seqno = $recv_from;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';

    if (empty($shipto_adr_seqno)) {

    $shipto_adr_seqno = $def_shipto;
  }
}

  if (empty($ponum)) {
    $ponum = $default_po;
  }

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 15;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;
  $no_data = '';
  $one = 1;
  $no = 'N';
  $zero = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_number_compress, $part_number, $no_data, $one, $no, $no, $job_number, $description, $act_part_qty, $quantity, $zero, $zero, $zero, $act_part_tot_wt, $zero, $zero, $quantity, $zero, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $no_data, $size2, $length, $thick, $per, $no_data, $zero, $zero, $zero, $no_data, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $zero, $zero, $zero, $zero, $zero, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $no_data, $no_data, $no_data, $billing_quote_id, $billing_quote_price_seqno, $no_data, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  

 }

 #--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

   if (!empty($_POST['seqno'][15]) & !empty($_POST['quantity'][15])) {

$quantity = $_POST['quantity'][15];
$part_number = $_POST['part_number'][15];
$seqno = $_POST['seqno'][15];
$size2 = $_POST['size'][15];
$thick = $_POST['thick'][15];
$length = $_POST['length'][15];
$job_number = $_POST['job_number'][15];
$description = $_POST['description'][15];
$repeating_part = $_POST['repeating_part'][15];

  

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category,   
          process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2  WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $part_po_number = $row['po_number'];
  $exp_date = $row['q_exp_date'];
  $work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $finish = $row['finish'];
  $shipto_part_seqno = $row['shipto_address_seqno'];
  
  if (!empty($shipto_part_seqno)) {
    $def_shipto = $shipto_part_seqno;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';
    $shipto_adr_seqno = $def_shipto;

    $sql = "update SALESORDER_HEADER set shipto_adr_type = ?, shipto_name = ?, shipto_address_1 = ?, shipto_address_2 = ?, shipto_city = ?, shipto_state = ?, shipto_zip = ?, shipto_comments = ?, shipto_adr_seqno = ? where order_id = ?";

    $params = array($shipto_adr_type, $shipto_customer_name, $shipto_address1, $shipto_address2, $shipto_city, $shipto_state, $shipto_zip, $shipto_comments, $shipto_adr_seqno, $order_id);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}
}


  if (empty($ponum)) {
    $ponum = $default_po;
  }

  $sql = "select PROCESS_PART.pp_part_id_comp, PROCESS_PART.process_id, PROCESS_PART.process_rev, PROCESS_PART.pp_part_id, PROCESS_PART.pp_part_name, PROCESS_PART.pp_part_descript, PROCESS_PART.picture_id, PROCESS_PART.pp_part_weight, process_part.request_days, process_part.price, process_part.price_code, process_part.min_value, seqno, process_part.quote_id, process_part.part_specifications, lbs_per_ld, qty_per_ld, containers_per_ld, sq_in_per_ld, material, dimension1, dimension2, dimension3, dimension4, dimension5, dim2_string, thickness from PROCESS_PART WHERE (seqno = ?)";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $part_id_comp = $row['pp_part_id_comp'];
  $process_id = $row['process_id'];
  $process_rev = $row['process_rev'];
  $part_id = $row['pp_part_id'];
  $part_name = $row['pp_part_name'];
  $part_descript = $row['pp_part_descript'];
  $picture_id = $row['picture_id'];
  $part_weight = $row['pp_part_weight'];
  $request_days = $row['request_days'];
  $price = $row['price'];
  $price_code = $row['price_code'];
  $min_value = $row['min_value'];
  $seqno2 = $row['seqno'];
  $quote_id = 0;
  $part_specifications = $row['part_specifications'];
  $lbs_per_ld = $row['lbs_per_ld'];
  $qty_per_ld = $row['qty_per_ld'];
  $containers_per_ld = $row['containers_per_ld'];
  $sq_in_per_ld = $row['sq_in_per_ld'];
  $material = $row['material'];
  $dimension1 = $row['dimension1'];
  $dimension2 = $row['dimension2'];
  $dimension3 = $row['dimension3'];
  $dimension4 = $row['dimension4'];
  $dimension5 = $row['dimension5'];
  $dim2_string = $row['dim2_string'];
  $thickness = $row['thickness'];
  $part_total_weight = 0;

  if ($lbs_per_ld === null) {
    $lbs_per_ld = 0;
  }

  if ($qty_per_ld === null) {
    $qty_per_ld = 0;
  }

  if ($containers_per_ld === null) {
    $containers_per_ld = 0;
  }

  if (empty($process_id)) {
    
  $process_match = "N";

  $sql = "select count(*) as count1 from process_part_process_price where part_seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);

  $count1 = $row['count1'];

  if ($count1 === null) {
    $count1 = 0;
  }

  if ($count1 === 0) {

    $sql = "select count(*) as count2 from process_part_process where part_seqno = ?";

    $params = array($seqno);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);

    $count2 = $row['count2'];

    if ($count2 === null) {
      $count2 = 0;
    }

    if ($count2 > 0) {
      $process_match = "Y";
    }
  }
}
else {
  $process_match = "Y";
}

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category, process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2 WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);
  
  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $po_number = $row['po_number'];
  $q_exp_date = $row['q_exp_date'];
  $q_work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $shipto_address_seqno = $row['shipto_address_seqno'];
  $finish = $row['finish'];
  $freight_bill_id = '';
  $feright_charge = '0';
  $packing_list_num = '';
  $customer_job_num = '';
  $other_cust_num_1 = '';
  $other_cust_num_2 = '';
  $order_contact = '';
  $material_trade_name = '';
  $process_code = '';
  $from_order_id = 0;
  $duped_header = '';
  $total_containers = 0;
  $total_move_tickets = 1;
  $picture_id_num = 0;
  $picture_file = '';
  $order_comments = '';
  $process_dupe = 'Y';
  $current_area = '';
  $cod_dollars = 0;
  $total_dollars = 0;
  $price_ok = 'N';
  $quote_seqno = 0;
  $prepriced = 'N';
  $kanban_yn = 'N';
  $aircraft_num = '';
  $unit_number = '';
  $reference_number = '';
  $finish_ins = '';
  $tracking_num = '';
  $tc_type = 'V';

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 16;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) 
    VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_id_comp, $part_id, $process_id, $process_rev, $process_match, $add_part_to_process, $job_number, $description, $act_part_qty, $quantity, $part_weight, $part_weight, $part_weight, $act_part_tot_wt, $part_total_weight, $part_total_weight, $act_part_qty, $picture_id, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $type, $size2, $length, $thick, $per, $material, $sq_inches, $cu_inches, $size, $material, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $lbs_per_ld, $qty_per_ld, $containers_per_ld, $seqno2, $sq_in_per_ld, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $outgoing_part_id, $part_type, $part_category, $billing_quote_id, $billing_quote_price_seqno, $part_specifications, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

 }

 elseif (empty($_POST['seqno'][15]) & !empty($_POST['quantity'][15])) {
  
$quantity = $_POST['quantity'][15];
$part_number = $_POST['part_number'][15];
$seqno = $_POST['seqno'][15];
$size2 = $_POST['size'][15];
$thick = $_POST['thick'][15];
$length = $_POST['length'][15];
$job_number = $_POST['job_number'][15];
$description = $_POST['description'][15];
$repeating_part = $_POST['repeating_part'][15];


  
  
  $part_number_compress = str_replace(' ', '', $part_number);


  if (!empty($recv_from)) {
    
    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($recv_from);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $recv_customer_name = $row['company_name'];
    $address1 = $row['address_1'];
    $address2 = $row['address_2'];
    $city = $row['city'];
    $state = $row['state'];
    $zip = $row['zip_code'];
    $recv_from_comments = $row['comments'];
    $recv_adr_type = 'R';
    $recv_adr_seqno = $recv_from;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';

    if (empty($shipto_adr_seqno)) {

    $shipto_adr_seqno = $def_shipto;
  }
}

  if (empty($ponum)) {
    $ponum = $default_po;
  }

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 16;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;
  $no_data = '';
  $one = 1;
  $no = 'N';
  $zero = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_number_compress, $part_number, $no_data, $one, $no, $no, $job_number, $description, $act_part_qty, $quantity, $zero, $zero, $zero, $act_part_tot_wt, $zero, $zero, $quantity, $zero, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $no_data, $size2, $length, $thick, $per, $no_data, $zero, $zero, $zero, $no_data, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $zero, $zero, $zero, $zero, $zero, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $no_data, $no_data, $no_data, $billing_quote_id, $billing_quote_price_seqno, $no_data, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  

 }

 #---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

   if (!empty($_POST['seqno'][16]) & !empty($_POST['quantity'][16])) {

$quantity = $_POST['quantity'][16];
$part_number = $_POST['part_number'][16];
$seqno = $_POST['seqno'][16];
$size2 = $_POST['size'][16];
$thick = $_POST['thick'][16];
$length = $_POST['length'][16];
$job_number = $_POST['job_number'][16];
$description = $_POST['description'][16];
$repeating_part = $_POST['repeating_part'][16];
  

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category,   
          process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2  WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $part_po_number = $row['po_number'];
  $exp_date = $row['q_exp_date'];
  $work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $finish = $row['finish'];
  $shipto_part_seqno = $row['shipto_address_seqno'];
  
  if (!empty($shipto_part_seqno)) {
    $def_shipto = $shipto_part_seqno;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';
    $shipto_adr_seqno = $def_shipto;

    $sql = "update SALESORDER_HEADER set shipto_adr_type = ?, shipto_name = ?, shipto_address_1 = ?, shipto_address_2 = ?, shipto_city = ?, shipto_state = ?, shipto_zip = ?, shipto_comments = ?, shipto_adr_seqno = ? where order_id = ?";

    $params = array($shipto_adr_type, $shipto_customer_name, $shipto_address1, $shipto_address2, $shipto_city, $shipto_state, $shipto_zip, $shipto_comments, $shipto_adr_seqno, $order_id);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}
}


  if (empty($ponum)) {
    $ponum = $default_po;
  }

  $sql = "select PROCESS_PART.pp_part_id_comp, PROCESS_PART.process_id, PROCESS_PART.process_rev, PROCESS_PART.pp_part_id, PROCESS_PART.pp_part_name, PROCESS_PART.pp_part_descript, PROCESS_PART.picture_id, PROCESS_PART.pp_part_weight, process_part.request_days, process_part.price, process_part.price_code, process_part.min_value, seqno, process_part.quote_id, process_part.part_specifications, lbs_per_ld, qty_per_ld, containers_per_ld, sq_in_per_ld, material, dimension1, dimension2, dimension3, dimension4, dimension5, dim2_string, thickness from PROCESS_PART WHERE (seqno = ?)";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $part_id_comp = $row['pp_part_id_comp'];
  $process_id = $row['process_id'];
  $process_rev = $row['process_rev'];
  $part_id = $row['pp_part_id'];
  $part_name = $row['pp_part_name'];
  $part_descript = $row['pp_part_descript'];
  $picture_id = $row['picture_id'];
  $part_weight = $row['pp_part_weight'];
  $request_days = $row['request_days'];
  $price = $row['price'];
  $price_code = $row['price_code'];
  $min_value = $row['min_value'];
  $seqno2 = $row['seqno'];
  $quote_id = 0;
  $part_specifications = $row['part_specifications'];
  $lbs_per_ld = $row['lbs_per_ld'];
  $qty_per_ld = $row['qty_per_ld'];
  $containers_per_ld = $row['containers_per_ld'];
  $sq_in_per_ld = $row['sq_in_per_ld'];
  $material = $row['material'];
  $dimension1 = $row['dimension1'];
  $dimension2 = $row['dimension2'];
  $dimension3 = $row['dimension3'];
  $dimension4 = $row['dimension4'];
  $dimension5 = $row['dimension5'];
  $dim2_string = $row['dim2_string'];
  $thickness = $row['thickness'];
  $part_total_weight = 0;

  if ($lbs_per_ld === null) {
    $lbs_per_ld = 0;
  }

  if ($qty_per_ld === null) {
    $qty_per_ld = 0;
  }

  if ($containers_per_ld === null) {
    $containers_per_ld = 0;
  }

  if (empty($process_id)) {
    
  $process_match = "N";

  $sql = "select count(*) as count1 from process_part_process_price where part_seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);

  $count1 = $row['count1'];

  if ($count1 === null) {
    $count1 = 0;
  }

  if ($count1 === 0) {

    $sql = "select count(*) as count2 from process_part_process where part_seqno = ?";

    $params = array($seqno);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);

    $count2 = $row['count2'];

    if ($count2 === null) {
      $count2 = 0;
    }

    if ($count2 > 0) {
      $process_match = "Y";
    }
  }
}
else {
  $process_match = "Y";
}

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category, process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2 WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);
  
  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $po_number = $row['po_number'];
  $q_exp_date = $row['q_exp_date'];
  $q_work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $shipto_address_seqno = $row['shipto_address_seqno'];
  $finish = $row['finish'];
  $freight_bill_id = '';
  $feright_charge = '0';
  $packing_list_num = '';
  $customer_job_num = '';
  $other_cust_num_1 = '';
  $other_cust_num_2 = '';
  $order_contact = '';
  $material_trade_name = '';
  $process_code = '';
  $from_order_id = 0;
  $duped_header = '';
  $total_containers = 0;
  $total_move_tickets = 1;
  $picture_id_num = 0;
  $picture_file = '';
  $order_comments = '';
  $process_dupe = 'Y';
  $current_area = '';
  $cod_dollars = 0;
  $total_dollars = 0;
  $price_ok = 'N';
  $quote_seqno = 0;
  $prepriced = 'N';
  $kanban_yn = 'N';
  $aircraft_num = '';
  $unit_number = '';
  $reference_number = '';
  $finish_ins = '';
  $tracking_num = '';
  $tc_type = 'V';

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 17;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) 
    VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_id_comp, $part_id, $process_id, $process_rev, $process_match, $add_part_to_process, $job_number, $description, $act_part_qty, $quantity, $part_weight, $part_weight, $part_weight, $act_part_tot_wt, $part_total_weight, $part_total_weight, $act_part_qty, $picture_id, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $type, $size2, $length, $thick, $per, $material, $sq_inches, $cu_inches, $size, $material, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $lbs_per_ld, $qty_per_ld, $containers_per_ld, $seqno2, $sq_in_per_ld, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $outgoing_part_id, $part_type, $part_category, $billing_quote_id, $billing_quote_price_seqno, $part_specifications, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

 }

 elseif (empty($_POST['seqno'][16]) & !empty($_POST['quantity'][16])) {
  
$quantity = $_POST['quantity'][16];
$part_number = $_POST['part_number'][16];
$seqno = $_POST['seqno'][16];
$size2 = $_POST['size'][16];
$thick = $_POST['thick'][16];
$length = $_POST['length'][16];
$job_number = $_POST['job_number'][16];
$description = $_POST['description'][16];
$repeating_part = $_POST['repeating_part'][16];


  
  
  $part_number_compress = str_replace(' ', '', $part_number);


  if (!empty($recv_from)) {
    
    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($recv_from);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $recv_customer_name = $row['company_name'];
    $address1 = $row['address_1'];
    $address2 = $row['address_2'];
    $city = $row['city'];
    $state = $row['state'];
    $zip = $row['zip_code'];
    $recv_from_comments = $row['comments'];
    $recv_adr_type = 'R';
    $recv_adr_seqno = $recv_from;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';

    if (empty($shipto_adr_seqno)) {

    $shipto_adr_seqno = $def_shipto;
  }
}

  if (empty($ponum)) {
    $ponum = $default_po;
  }

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 17;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;
  $no_data = '';
  $one = 1;
  $no = 'N';
  $zero = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_number_compress, $part_number, $no_data, $one, $no, $no, $job_number, $description, $act_part_qty, $quantity, $zero, $zero, $zero, $act_part_tot_wt, $zero, $zero, $quantity, $zero, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $no_data, $size2, $length, $thick, $per, $no_data, $zero, $zero, $zero, $no_data, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $zero, $zero, $zero, $zero, $zero, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $no_data, $no_data, $no_data, $billing_quote_id, $billing_quote_price_seqno, $no_data, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  

 }

 #---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

   if (!empty($_POST['seqno'][17]) & !empty($_POST['quantity'][17])) {

$quantity = $_POST['quantity'][17];
$part_number = $_POST['part_number'][17];
$seqno = $_POST['seqno'][17];
$size2 = $_POST['size'][17];
$thick = $_POST['thick'][17];
$length = $_POST['length'][17];
$job_number = $_POST['job_number'][17];
$description = $_POST['description'][17];
$repeating_part = $_POST['repeating_part'][17];

  

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category,   
          process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2  WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $part_po_number = $row['po_number'];
  $exp_date = $row['q_exp_date'];
  $work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $finish = $row['finish'];
  $shipto_part_seqno = $row['shipto_address_seqno'];
  
  if (!empty($shipto_part_seqno)) {
    $def_shipto = $shipto_part_seqno;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';
    $shipto_adr_seqno = $def_shipto;

    $sql = "update SALESORDER_HEADER set shipto_adr_type = ?, shipto_name = ?, shipto_address_1 = ?, shipto_address_2 = ?, shipto_city = ?, shipto_state = ?, shipto_zip = ?, shipto_comments = ?, shipto_adr_seqno = ? where order_id = ?";

    $params = array($shipto_adr_type, $shipto_customer_name, $shipto_address1, $shipto_address2, $shipto_city, $shipto_state, $shipto_zip, $shipto_comments, $shipto_adr_seqno, $order_id);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}
}


  if (empty($ponum)) {
    $ponum = $default_po;
  }

  $sql = "select PROCESS_PART.pp_part_id_comp, PROCESS_PART.process_id, PROCESS_PART.process_rev, PROCESS_PART.pp_part_id, PROCESS_PART.pp_part_name, PROCESS_PART.pp_part_descript, PROCESS_PART.picture_id, PROCESS_PART.pp_part_weight, process_part.request_days, process_part.price, process_part.price_code, process_part.min_value, seqno, process_part.quote_id, process_part.part_specifications, lbs_per_ld, qty_per_ld, containers_per_ld, sq_in_per_ld, material, dimension1, dimension2, dimension3, dimension4, dimension5, dim2_string, thickness from PROCESS_PART WHERE (seqno = ?)";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $part_id_comp = $row['pp_part_id_comp'];
  $process_id = $row['process_id'];
  $process_rev = $row['process_rev'];
  $part_id = $row['pp_part_id'];
  $part_name = $row['pp_part_name'];
  $part_descript = $row['pp_part_descript'];
  $picture_id = $row['picture_id'];
  $part_weight = $row['pp_part_weight'];
  $request_days = $row['request_days'];
  $price = $row['price'];
  $price_code = $row['price_code'];
  $min_value = $row['min_value'];
  $seqno2 = $row['seqno'];
  $quote_id = 0;
  $part_specifications = $row['part_specifications'];
  $lbs_per_ld = $row['lbs_per_ld'];
  $qty_per_ld = $row['qty_per_ld'];
  $containers_per_ld = $row['containers_per_ld'];
  $sq_in_per_ld = $row['sq_in_per_ld'];
  $material = $row['material'];
  $dimension1 = $row['dimension1'];
  $dimension2 = $row['dimension2'];
  $dimension3 = $row['dimension3'];
  $dimension4 = $row['dimension4'];
  $dimension5 = $row['dimension5'];
  $dim2_string = $row['dim2_string'];
  $thickness = $row['thickness'];
  $part_total_weight = 0;

  if ($lbs_per_ld === null) {
    $lbs_per_ld = 0;
  }

  if ($qty_per_ld === null) {
    $qty_per_ld = 0;
  }

  if ($containers_per_ld === null) {
    $containers_per_ld = 0;
  }

  if (empty($process_id)) {
    
  $process_match = "N";

  $sql = "select count(*) as count1 from process_part_process_price where part_seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);

  $count1 = $row['count1'];

  if ($count1 === null) {
    $count1 = 0;
  }

  if ($count1 === 0) {

    $sql = "select count(*) as count2 from process_part_process where part_seqno = ?";

    $params = array($seqno);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);

    $count2 = $row['count2'];

    if ($count2 === null) {
      $count2 = 0;
    }

    if ($count2 > 0) {
      $process_match = "Y";
    }
  }
}
else {
  $process_match = "Y";
}

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category, process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2 WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);
  
  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $po_number = $row['po_number'];
  $q_exp_date = $row['q_exp_date'];
  $q_work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $shipto_address_seqno = $row['shipto_address_seqno'];
  $finish = $row['finish'];
  $freight_bill_id = '';
  $feright_charge = '0';
  $packing_list_num = '';
  $customer_job_num = '';
  $other_cust_num_1 = '';
  $other_cust_num_2 = '';
  $order_contact = '';
  $material_trade_name = '';
  $process_code = '';
  $from_order_id = 0;
  $duped_header = '';
  $total_containers = 0;
  $total_move_tickets = 1;
  $picture_id_num = 0;
  $picture_file = '';
  $order_comments = '';
  $process_dupe = 'Y';
  $current_area = '';
  $cod_dollars = 0;
  $total_dollars = 0;
  $price_ok = 'N';
  $quote_seqno = 0;
  $prepriced = 'N';
  $kanban_yn = 'N';
  $aircraft_num = '';
  $unit_number = '';
  $reference_number = '';
  $finish_ins = '';
  $tracking_num = '';
  $tc_type = 'V';

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 18;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) 
    VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_id_comp, $part_id, $process_id, $process_rev, $process_match, $add_part_to_process, $job_number, $description, $act_part_qty, $quantity, $part_weight, $part_weight, $part_weight, $act_part_tot_wt, $part_total_weight, $part_total_weight, $act_part_qty, $picture_id, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $type, $size2, $length, $thick, $per, $material, $sq_inches, $cu_inches, $size, $material, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $lbs_per_ld, $qty_per_ld, $containers_per_ld, $seqno2, $sq_in_per_ld, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $outgoing_part_id, $part_type, $part_category, $billing_quote_id, $billing_quote_price_seqno, $part_specifications, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

 }

 elseif (empty($_POST['seqno'][17]) & !empty($_POST['quantity'][17])) {
  
$quantity = $_POST['quantity'][17];
$part_number = $_POST['part_number'][17];
$seqno = $_POST['seqno'][17];
$size2 = $_POST['size'][17];
$thick = $_POST['thick'][17];
$length = $_POST['length'][17];
$job_number = $_POST['job_number'][17];
$description = $_POST['description'][17];
$repeating_part = $_POST['repeating_part'][17];


  
  
  $part_number_compress = str_replace(' ', '', $part_number);


  if (!empty($recv_from)) {
    
    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($recv_from);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $recv_customer_name = $row['company_name'];
    $address1 = $row['address_1'];
    $address2 = $row['address_2'];
    $city = $row['city'];
    $state = $row['state'];
    $zip = $row['zip_code'];
    $recv_from_comments = $row['comments'];
    $recv_adr_type = 'R';
    $recv_adr_seqno = $recv_from;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';

    if (empty($shipto_adr_seqno)) {

    $shipto_adr_seqno = $def_shipto;
  }
}

  if (empty($ponum)) {
    $ponum = $default_po;
  }

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 18;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;
  $no_data = '';
  $one = 1;
  $no = 'N';
  $zero = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_number_compress, $part_number, $no_data, $one, $no, $no, $job_number, $description, $act_part_qty, $quantity, $zero, $zero, $zero, $act_part_tot_wt, $zero, $zero, $quantity, $zero, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $no_data, $size2, $length, $thick, $per, $no_data, $zero, $zero, $zero, $no_data, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $zero, $zero, $zero, $zero, $zero, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $no_data, $no_data, $no_data, $billing_quote_id, $billing_quote_price_seqno, $no_data, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  

 }

 #---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

   if (!empty($_POST['seqno'][18]) & !empty($_POST['quantity'][18])) {

$quantity = $_POST['quantity'][18];
$part_number = $_POST['part_number'][18];
$seqno = $_POST['seqno'][18];
$size2 = $_POST['size'][18];
$thick = $_POST['thick'][18];
$length = $_POST['length'][18];
$job_number = $_POST['job_number'][18];
$description = $_POST['description'][18];
$repeating_part = $_POST['repeating_part'][18];


  

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category,   
          process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2  WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $part_po_number = $row['po_number'];
  $exp_date = $row['q_exp_date'];
  $work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $finish = $row['finish'];
  $shipto_part_seqno = $row['shipto_address_seqno'];
  
  if (!empty($shipto_part_seqno)) {
    $def_shipto = $shipto_part_seqno;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';
    $shipto_adr_seqno = $def_shipto;

    $sql = "update SALESORDER_HEADER set shipto_adr_type = ?, shipto_name = ?, shipto_address_1 = ?, shipto_address_2 = ?, shipto_city = ?, shipto_state = ?, shipto_zip = ?, shipto_comments = ?, shipto_adr_seqno = ? where order_id = ?";

    $params = array($shipto_adr_type, $shipto_customer_name, $shipto_address1, $shipto_address2, $shipto_city, $shipto_state, $shipto_zip, $shipto_comments, $shipto_adr_seqno, $order_id);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}
}


  if (empty($ponum)) {
    $ponum = $default_po;
  }

  $sql = "select PROCESS_PART.pp_part_id_comp, PROCESS_PART.process_id, PROCESS_PART.process_rev, PROCESS_PART.pp_part_id, PROCESS_PART.pp_part_name, PROCESS_PART.pp_part_descript, PROCESS_PART.picture_id, PROCESS_PART.pp_part_weight, process_part.request_days, process_part.price, process_part.price_code, process_part.min_value, seqno, process_part.quote_id, process_part.part_specifications, lbs_per_ld, qty_per_ld, containers_per_ld, sq_in_per_ld, material, dimension1, dimension2, dimension3, dimension4, dimension5, dim2_string, thickness from PROCESS_PART WHERE (seqno = ?)";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $part_id_comp = $row['pp_part_id_comp'];
  $process_id = $row['process_id'];
  $process_rev = $row['process_rev'];
  $part_id = $row['pp_part_id'];
  $part_name = $row['pp_part_name'];
  $part_descript = $row['pp_part_descript'];
  $picture_id = $row['picture_id'];
  $part_weight = $row['pp_part_weight'];
  $request_days = $row['request_days'];
  $price = $row['price'];
  $price_code = $row['price_code'];
  $min_value = $row['min_value'];
  $seqno2 = $row['seqno'];
  $quote_id = 0;
  $part_specifications = $row['part_specifications'];
  $lbs_per_ld = $row['lbs_per_ld'];
  $qty_per_ld = $row['qty_per_ld'];
  $containers_per_ld = $row['containers_per_ld'];
  $sq_in_per_ld = $row['sq_in_per_ld'];
  $material = $row['material'];
  $dimension1 = $row['dimension1'];
  $dimension2 = $row['dimension2'];
  $dimension3 = $row['dimension3'];
  $dimension4 = $row['dimension4'];
  $dimension5 = $row['dimension5'];
  $dim2_string = $row['dim2_string'];
  $thickness = $row['thickness'];
  $part_total_weight = 0;

  if ($lbs_per_ld === null) {
    $lbs_per_ld = 0;
  }

  if ($qty_per_ld === null) {
    $qty_per_ld = 0;
  }

  if ($containers_per_ld === null) {
    $containers_per_ld = 0;
  }

  if (empty($process_id)) {
    
  $process_match = "N";

  $sql = "select count(*) as count1 from process_part_process_price where part_seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);

  $count1 = $row['count1'];

  if ($count1 === null) {
    $count1 = 0;
  }

  if ($count1 === 0) {

    $sql = "select count(*) as count2 from process_part_process where part_seqno = ?";

    $params = array($seqno);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);

    $count2 = $row['count2'];

    if ($count2 === null) {
      $count2 = 0;
    }

    if ($count2 > 0) {
      $process_match = "Y";
    }
  }
}
else {
  $process_match = "Y";
}

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category, process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2 WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);
  
  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $po_number = $row['po_number'];
  $q_exp_date = $row['q_exp_date'];
  $q_work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $shipto_address_seqno = $row['shipto_address_seqno'];
  $finish = $row['finish'];
  $freight_bill_id = '';
  $feright_charge = '0';
  $packing_list_num = '';
  $customer_job_num = '';
  $other_cust_num_1 = '';
  $other_cust_num_2 = '';
  $order_contact = '';
  $material_trade_name = '';
  $process_code = '';
  $from_order_id = 0;
  $duped_header = '';
  $total_containers = 0;
  $total_move_tickets = 1;
  $picture_id_num = 0;
  $picture_file = '';
  $order_comments = '';
  $process_dupe = 'Y';
  $current_area = '';
  $cod_dollars = 0;
  $total_dollars = 0;
  $price_ok = 'N';
  $quote_seqno = 0;
  $prepriced = 'N';
  $kanban_yn = 'N';
  $aircraft_num = '';
  $unit_number = '';
  $reference_number = '';
  $finish_ins = '';
  $tracking_num = '';
  $tc_type = 'V';

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 19;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) 
    VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_id_comp, $part_id, $process_id, $process_rev, $process_match, $add_part_to_process, $job_number, $description, $act_part_qty, $quantity, $part_weight, $part_weight, $part_weight, $act_part_tot_wt, $part_total_weight, $part_total_weight, $act_part_qty, $picture_id, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $type, $size2, $length, $thick, $per, $material, $sq_inches, $cu_inches, $size, $material, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $lbs_per_ld, $qty_per_ld, $containers_per_ld, $seqno2, $sq_in_per_ld, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $outgoing_part_id, $part_type, $part_category, $billing_quote_id, $billing_quote_price_seqno, $part_specifications, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

 }

 elseif (empty($_POST['seqno'][18]) & !empty($_POST['quantity'][18])) {
  
$quantity = $_POST['quantity'][18];
$part_number = $_POST['part_number'][18];
$seqno = $_POST['seqno'][18];
$size2 = $_POST['size'][18];
$thick = $_POST['thick'][18];
$length = $_POST['length'][18];
$job_number = $_POST['job_number'][18];
$description = $_POST['description'][18];
$repeating_part = $_POST['repeating_part'][18];


  
  
  $part_number_compress = str_replace(' ', '', $part_number);


  if (!empty($recv_from)) {
    
    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($recv_from);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $recv_customer_name = $row['company_name'];
    $address1 = $row['address_1'];
    $address2 = $row['address_2'];
    $city = $row['city'];
    $state = $row['state'];
    $zip = $row['zip_code'];
    $recv_from_comments = $row['comments'];
    $recv_adr_type = 'R';
    $recv_adr_seqno = $recv_from;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';

    if (empty($shipto_adr_seqno)) {

    $shipto_adr_seqno = $def_shipto;
  }
}

  if (empty($ponum)) {
    $ponum = $default_po;
  }

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 19;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;
  $no_data = '';
  $one = 1;
  $no = 'N';
  $zero = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_number_compress, $part_number, $no_data, $one, $no, $no, $job_number, $description, $act_part_qty, $quantity, $zero, $zero, $zero, $act_part_tot_wt, $zero, $zero, $quantity, $zero, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $no_data, $size2, $length, $thick, $per, $no_data, $zero, $zero, $zero, $no_data, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $zero, $zero, $zero, $zero, $zero, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $no_data, $no_data, $no_data, $billing_quote_id, $billing_quote_price_seqno, $no_data, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  

 }

 #---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

   if (!empty($_POST['seqno'][19]) & !empty($_POST['quantity'][19])) {

$quantity = $_POST['quantity'][19];
$part_number = $_POST['part_number'][19];
$seqno = $_POST['seqno'][19];
$size2 = $_POST['size'][19];
$thick = $_POST['thick'][19];
$length = $_POST['length'][19];
$job_number = $_POST['job_number'][19];
$description = $_POST['description'][19];
$repeating_part = $_POST['repeating_part'][19];

  

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category,   
          process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2  WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $part_po_number = $row['po_number'];
  $exp_date = $row['q_exp_date'];
  $work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $finish = $row['finish'];
  $shipto_part_seqno = $row['shipto_address_seqno'];
  
  if (!empty($shipto_part_seqno)) {
    $def_shipto = $shipto_part_seqno;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';
    $shipto_adr_seqno = $def_shipto;

    $sql = "update SALESORDER_HEADER set shipto_adr_type = ?, shipto_name = ?, shipto_address_1 = ?, shipto_address_2 = ?, shipto_city = ?, shipto_state = ?, shipto_zip = ?, shipto_comments = ?, shipto_adr_seqno = ? where order_id = ?";

    $params = array($shipto_adr_type, $shipto_customer_name, $shipto_address1, $shipto_address2, $shipto_city, $shipto_state, $shipto_zip, $shipto_comments, $shipto_adr_seqno, $order_id);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}
}


  if (empty($ponum)) {
    $ponum = $default_po;
  }

  $sql = "select PROCESS_PART.pp_part_id_comp, PROCESS_PART.process_id, PROCESS_PART.process_rev, PROCESS_PART.pp_part_id, PROCESS_PART.pp_part_name, PROCESS_PART.pp_part_descript, PROCESS_PART.picture_id, PROCESS_PART.pp_part_weight, process_part.request_days, process_part.price, process_part.price_code, process_part.min_value, seqno, process_part.quote_id, process_part.part_specifications, lbs_per_ld, qty_per_ld, containers_per_ld, sq_in_per_ld, material, dimension1, dimension2, dimension3, dimension4, dimension5, dim2_string, thickness from PROCESS_PART WHERE (seqno = ?)";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $part_id_comp = $row['pp_part_id_comp'];
  $process_id = $row['process_id'];
  $process_rev = $row['process_rev'];
  $part_id = $row['pp_part_id'];
  $part_name = $row['pp_part_name'];
  $part_descript = $row['pp_part_descript'];
  $picture_id = $row['picture_id'];
  $part_weight = $row['pp_part_weight'];
  $request_days = $row['request_days'];
  $price = $row['price'];
  $price_code = $row['price_code'];
  $min_value = $row['min_value'];
  $seqno2 = $row['seqno'];
  $quote_id = 0;
  $part_specifications = $row['part_specifications'];
  $lbs_per_ld = $row['lbs_per_ld'];
  $qty_per_ld = $row['qty_per_ld'];
  $containers_per_ld = $row['containers_per_ld'];
  $sq_in_per_ld = $row['sq_in_per_ld'];
  $material = $row['material'];
  $dimension1 = $row['dimension1'];
  $dimension2 = $row['dimension2'];
  $dimension3 = $row['dimension3'];
  $dimension4 = $row['dimension4'];
  $dimension5 = $row['dimension5'];
  $dim2_string = $row['dim2_string'];
  $thickness = $row['thickness'];
  $part_total_weight = 0;

  if ($lbs_per_ld === null) {
    $lbs_per_ld = 0;
  }

  if ($qty_per_ld === null) {
    $qty_per_ld = 0;
  }

  if ($containers_per_ld === null) {
    $containers_per_ld = 0;
  }

  if (empty($process_id)) {
    
  $process_match = "N";

  $sql = "select count(*) as count1 from process_part_process_price where part_seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);

  $count1 = $row['count1'];

  if ($count1 === null) {
    $count1 = 0;
  }

  if ($count1 === 0) {

    $sql = "select count(*) as count2 from process_part_process where part_seqno = ?";

    $params = array($seqno);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);

    $count2 = $row['count2'];

    if ($count2 === null) {
      $count2 = 0;
    }

    if ($count2 > 0) {
      $process_match = "Y";
    }
  }
}
else {
  $process_match = "Y";
}

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category, process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2 WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);
  
  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $po_number = $row['po_number'];
  $q_exp_date = $row['q_exp_date'];
  $q_work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $shipto_address_seqno = $row['shipto_address_seqno'];
  $finish = $row['finish'];
  $freight_bill_id = '';
  $feright_charge = '0';
  $packing_list_num = '';
  $customer_job_num = '';
  $other_cust_num_1 = '';
  $other_cust_num_2 = '';
  $order_contact = '';
  $material_trade_name = '';
  $process_code = '';
  $from_order_id = 0;
  $duped_header = '';
  $total_containers = 0;
  $total_move_tickets = 1;
  $picture_id_num = 0;
  $picture_file = '';
  $order_comments = '';
  $process_dupe = 'Y';
  $current_area = '';
  $cod_dollars = 0;
  $total_dollars = 0;
  $price_ok = 'N';
  $quote_seqno = 0;
  $prepriced = 'N';
  $kanban_yn = 'N';
  $aircraft_num = '';
  $unit_number = '';
  $reference_number = '';
  $finish_ins = '';
  $tracking_num = '';
  $tc_type = 'V';

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 20;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) 
    VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_id_comp, $part_id, $process_id, $process_rev, $process_match, $add_part_to_process, $job_number, $description, $act_part_qty, $quantity, $part_weight, $part_weight, $part_weight, $act_part_tot_wt, $part_total_weight, $part_total_weight, $act_part_qty, $picture_id, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $type, $size2, $length, $thick, $per, $material, $sq_inches, $cu_inches, $size, $material, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $lbs_per_ld, $qty_per_ld, $containers_per_ld, $seqno2, $sq_in_per_ld, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $outgoing_part_id, $part_type, $part_category, $billing_quote_id, $billing_quote_price_seqno, $part_specifications, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

 }

 elseif (empty($_POST['seqno'][19]) & !empty($_POST['quantity'][19])) {
  
$quantity = $_POST['quantity'][19];
$part_number = $_POST['part_number'][19];
$seqno = $_POST['seqno'][19];
$size2 = $_POST['size'][19];
$thick = $_POST['thick'][19];
$length = $_POST['length'][19];
$job_number = $_POST['job_number'][19];
$description = $_POST['description'][19];
$repeating_part = $_POST['repeating_part'][19];

  
  
  $part_number_compress = str_replace(' ', '', $part_number);


  if (!empty($recv_from)) {
    
    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($recv_from);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $recv_customer_name = $row['company_name'];
    $address1 = $row['address_1'];
    $address2 = $row['address_2'];
    $city = $row['city'];
    $state = $row['state'];
    $zip = $row['zip_code'];
    $recv_from_comments = $row['comments'];
    $recv_adr_type = 'R';
    $recv_adr_seqno = $recv_from;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';

    if (empty($shipto_adr_seqno)) {

    $shipto_adr_seqno = $def_shipto;
  }
}

  if (empty($ponum)) {
    $ponum = $default_po;
  }

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 20;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;
  $no_data = '';
  $one = 1;
  $no = 'N';
  $zero = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_number_compress, $part_number, $no_data, $one, $no, $no, $job_number, $description, $act_part_qty, $quantity, $zero, $zero, $zero, $act_part_tot_wt, $zero, $zero, $quantity, $zero, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $no_data, $size2, $length, $thick, $per, $no_data, $zero, $zero, $zero, $no_data, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $zero, $zero, $zero, $zero, $zero, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $no_data, $no_data, $no_data, $billing_quote_id, $billing_quote_price_seqno, $no_data, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  

 }

 #----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

   if (!empty($_POST['seqno'][20]) & !empty($_POST['quantity'][20])) {

$quantity = $_POST['quantity'][20];
$part_number = $_POST['part_number'][20];
$seqno = $_POST['seqno'][20];
$size2 = $_POST['size'][20];
$thick = $_POST['thick'][20];
$length = $_POST['length'][20];
$job_number = $_POST['job_number'][20];
$description = $_POST['description'][20];
$repeating_part = $_POST['repeating_part'][20];
  

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category,   
          process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2  WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $part_po_number = $row['po_number'];
  $exp_date = $row['q_exp_date'];
  $work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $finish = $row['finish'];
  $shipto_part_seqno = $row['shipto_address_seqno'];
  
  if (!empty($shipto_part_seqno)) {
    $def_shipto = $shipto_part_seqno;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';
    $shipto_adr_seqno = $def_shipto;

    $sql = "update SALESORDER_HEADER set shipto_adr_type = ?, shipto_name = ?, shipto_address_1 = ?, shipto_address_2 = ?, shipto_city = ?, shipto_state = ?, shipto_zip = ?, shipto_comments = ?, shipto_adr_seqno = ? where order_id = ?";

    $params = array($shipto_adr_type, $shipto_customer_name, $shipto_address1, $shipto_address2, $shipto_city, $shipto_state, $shipto_zip, $shipto_comments, $shipto_adr_seqno, $order_id);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}
}


  if (empty($ponum)) {
    $ponum = $default_po;
  }

  $sql = "select PROCESS_PART.pp_part_id_comp, PROCESS_PART.process_id, PROCESS_PART.process_rev, PROCESS_PART.pp_part_id, PROCESS_PART.pp_part_name, PROCESS_PART.pp_part_descript, PROCESS_PART.picture_id, PROCESS_PART.pp_part_weight, process_part.request_days, process_part.price, process_part.price_code, process_part.min_value, seqno, process_part.quote_id, process_part.part_specifications, lbs_per_ld, qty_per_ld, containers_per_ld, sq_in_per_ld, material, dimension1, dimension2, dimension3, dimension4, dimension5, dim2_string, thickness from PROCESS_PART WHERE (seqno = ?)";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $part_id_comp = $row['pp_part_id_comp'];
  $process_id = $row['process_id'];
  $process_rev = $row['process_rev'];
  $part_id = $row['pp_part_id'];
  $part_name = $row['pp_part_name'];
  $part_descript = $row['pp_part_descript'];
  $picture_id = $row['picture_id'];
  $part_weight = $row['pp_part_weight'];
  $request_days = $row['request_days'];
  $price = $row['price'];
  $price_code = $row['price_code'];
  $min_value = $row['min_value'];
  $seqno2 = $row['seqno'];
  $quote_id = 0;
  $part_specifications = $row['part_specifications'];
  $lbs_per_ld = $row['lbs_per_ld'];
  $qty_per_ld = $row['qty_per_ld'];
  $containers_per_ld = $row['containers_per_ld'];
  $sq_in_per_ld = $row['sq_in_per_ld'];
  $material = $row['material'];
  $dimension1 = $row['dimension1'];
  $dimension2 = $row['dimension2'];
  $dimension3 = $row['dimension3'];
  $dimension4 = $row['dimension4'];
  $dimension5 = $row['dimension5'];
  $dim2_string = $row['dim2_string'];
  $thickness = $row['thickness'];
  $part_total_weight = 0;

  if ($lbs_per_ld === null) {
    $lbs_per_ld = 0;
  }

  if ($qty_per_ld === null) {
    $qty_per_ld = 0;
  }

  if ($containers_per_ld === null) {
    $containers_per_ld = 0;
  }

  if (empty($process_id)) {
    
  $process_match = "N";

  $sql = "select count(*) as count1 from process_part_process_price where part_seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);

  $count1 = $row['count1'];

  if ($count1 === null) {
    $count1 = 0;
  }

  if ($count1 === 0) {

    $sql = "select count(*) as count2 from process_part_process where part_seqno = ?";

    $params = array($seqno);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);

    $count2 = $row['count2'];

    if ($count2 === null) {
      $count2 = 0;
    }

    if ($count2 > 0) {
      $process_match = "Y";
    }
  }
}
else {
  $process_match = "Y";
}

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category, process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2 WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);
  
  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $po_number = $row['po_number'];
  $q_exp_date = $row['q_exp_date'];
  $q_work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $shipto_address_seqno = $row['shipto_address_seqno'];
  $finish = $row['finish'];
  $freight_bill_id = '';
  $feright_charge = '0';
  $packing_list_num = '';
  $customer_job_num = '';
  $other_cust_num_1 = '';
  $other_cust_num_2 = '';
  $order_contact = '';
  $material_trade_name = '';
  $process_code = '';
  $from_order_id = 0;
  $duped_header = '';
  $total_containers = 0;
  $total_move_tickets = 1;
  $picture_id_num = 0;
  $picture_file = '';
  $order_comments = '';
  $process_dupe = 'Y';
  $current_area = '';
  $cod_dollars = 0;
  $total_dollars = 0;
  $price_ok = 'N';
  $quote_seqno = 0;
  $prepriced = 'N';
  $kanban_yn = 'N';
  $aircraft_num = '';
  $unit_number = '';
  $reference_number = '';
  $finish_ins = '';
  $tracking_num = '';
  $tc_type = 'V';

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 21;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) 
    VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_id_comp, $part_id, $process_id, $process_rev, $process_match, $add_part_to_process, $job_number, $description, $act_part_qty, $quantity, $part_weight, $part_weight, $part_weight, $act_part_tot_wt, $part_total_weight, $part_total_weight, $act_part_qty, $picture_id, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $type, $size2, $length, $thick, $per, $material, $sq_inches, $cu_inches, $size, $material, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $lbs_per_ld, $qty_per_ld, $containers_per_ld, $seqno2, $sq_in_per_ld, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $outgoing_part_id, $part_type, $part_category, $billing_quote_id, $billing_quote_price_seqno, $part_specifications, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

 }

 elseif (empty($_POST['seqno'][20]) & !empty($_POST['quantity'][20])) {
  
$quantity = $_POST['quantity'][20];
$part_number = $_POST['part_number'][20];
$seqno = $_POST['seqno'][20];
$size2 = $_POST['size'][20];
$thick = $_POST['thick'][20];
$length = $_POST['length'][20];
$job_number = $_POST['job_number'][20];
$description = $_POST['description'][20];
$repeating_part = $_POST['repeating_part'][20];
  
  
  $part_number_compress = str_replace(' ', '', $part_number);


  if (!empty($recv_from)) {
    
    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($recv_from);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $recv_customer_name = $row['company_name'];
    $address1 = $row['address_1'];
    $address2 = $row['address_2'];
    $city = $row['city'];
    $state = $row['state'];
    $zip = $row['zip_code'];
    $recv_from_comments = $row['comments'];
    $recv_adr_type = 'R';
    $recv_adr_seqno = $recv_from;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';

    if (empty($shipto_adr_seqno)) {

    $shipto_adr_seqno = $def_shipto;
  }
}

  if (empty($ponum)) {
    $ponum = $default_po;
  }

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 21;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;
  $no_data = '';
  $one = 1;
  $no = 'N';
  $zero = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_number_compress, $part_number, $no_data, $one, $no, $no, $job_number, $description, $act_part_qty, $quantity, $zero, $zero, $zero, $act_part_tot_wt, $zero, $zero, $quantity, $zero, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $no_data, $size2, $length, $thick, $per, $no_data, $zero, $zero, $zero, $no_data, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $zero, $zero, $zero, $zero, $zero, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $no_data, $no_data, $no_data, $billing_quote_id, $billing_quote_price_seqno, $no_data, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  

 }

 #-----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

   if (!empty($_POST['seqno'][21]) & !empty($_POST['quantity'][21])) {

$quantity = $_POST['quantity'][21];
$part_number = $_POST['part_number'][21];
$seqno = $_POST['seqno'][21];
$size2 = $_POST['size'][21];
$thick = $_POST['thick'][21];
$length = $_POST['length'][21];
$job_number = $_POST['job_number'][21];
$description = $_POST['description'][21];
$repeating_part = $_POST['repeating_part'][21];

  

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category,   
          process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2  WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $part_po_number = $row['po_number'];
  $exp_date = $row['q_exp_date'];
  $work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $finish = $row['finish'];
  $shipto_part_seqno = $row['shipto_address_seqno'];
  
  if (!empty($shipto_part_seqno)) {
    $def_shipto = $shipto_part_seqno;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';
    $shipto_adr_seqno = $def_shipto;

    $sql = "update SALESORDER_HEADER set shipto_adr_type = ?, shipto_name = ?, shipto_address_1 = ?, shipto_address_2 = ?, shipto_city = ?, shipto_state = ?, shipto_zip = ?, shipto_comments = ?, shipto_adr_seqno = ? where order_id = ?";

    $params = array($shipto_adr_type, $shipto_customer_name, $shipto_address1, $shipto_address2, $shipto_city, $shipto_state, $shipto_zip, $shipto_comments, $shipto_adr_seqno, $order_id);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}
}


  if (empty($ponum)) {
    $ponum = $default_po;
  }

  $sql = "select PROCESS_PART.pp_part_id_comp, PROCESS_PART.process_id, PROCESS_PART.process_rev, PROCESS_PART.pp_part_id, PROCESS_PART.pp_part_name, PROCESS_PART.pp_part_descript, PROCESS_PART.picture_id, PROCESS_PART.pp_part_weight, process_part.request_days, process_part.price, process_part.price_code, process_part.min_value, seqno, process_part.quote_id, process_part.part_specifications, lbs_per_ld, qty_per_ld, containers_per_ld, sq_in_per_ld, material, dimension1, dimension2, dimension3, dimension4, dimension5, dim2_string, thickness from PROCESS_PART WHERE (seqno = ?)";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $part_id_comp = $row['pp_part_id_comp'];
  $process_id = $row['process_id'];
  $process_rev = $row['process_rev'];
  $part_id = $row['pp_part_id'];
  $part_name = $row['pp_part_name'];
  $part_descript = $row['pp_part_descript'];
  $picture_id = $row['picture_id'];
  $part_weight = $row['pp_part_weight'];
  $request_days = $row['request_days'];
  $price = $row['price'];
  $price_code = $row['price_code'];
  $min_value = $row['min_value'];
  $seqno2 = $row['seqno'];
  $quote_id = 0;
  $part_specifications = $row['part_specifications'];
  $lbs_per_ld = $row['lbs_per_ld'];
  $qty_per_ld = $row['qty_per_ld'];
  $containers_per_ld = $row['containers_per_ld'];
  $sq_in_per_ld = $row['sq_in_per_ld'];
  $material = $row['material'];
  $dimension1 = $row['dimension1'];
  $dimension2 = $row['dimension2'];
  $dimension3 = $row['dimension3'];
  $dimension4 = $row['dimension4'];
  $dimension5 = $row['dimension5'];
  $dim2_string = $row['dim2_string'];
  $thickness = $row['thickness'];
  $part_total_weight = 0;

  if ($lbs_per_ld === null) {
    $lbs_per_ld = 0;
  }

  if ($qty_per_ld === null) {
    $qty_per_ld = 0;
  }

  if ($containers_per_ld === null) {
    $containers_per_ld = 0;
  }

  if (empty($process_id)) {
    
  $process_match = "N";

  $sql = "select count(*) as count1 from process_part_process_price where part_seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);

  $count1 = $row['count1'];

  if ($count1 === null) {
    $count1 = 0;
  }

  if ($count1 === 0) {

    $sql = "select count(*) as count2 from process_part_process where part_seqno = ?";

    $params = array($seqno);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);

    $count2 = $row['count2'];

    if ($count2 === null) {
      $count2 = 0;
    }

    if ($count2 > 0) {
      $process_match = "Y";
    }
  }
}
else {
  $process_match = "Y";
}

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category, process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2 WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);
  
  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $po_number = $row['po_number'];
  $q_exp_date = $row['q_exp_date'];
  $q_work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $shipto_address_seqno = $row['shipto_address_seqno'];
  $finish = $row['finish'];
  $freight_bill_id = '';
  $feright_charge = '0';
  $packing_list_num = '';
  $customer_job_num = '';
  $other_cust_num_1 = '';
  $other_cust_num_2 = '';
  $order_contact = '';
  $material_trade_name = '';
  $process_code = '';
  $from_order_id = 0;
  $duped_header = '';
  $total_containers = 0;
  $total_move_tickets = 1;
  $picture_id_num = 0;
  $picture_file = '';
  $order_comments = '';
  $process_dupe = 'Y';
  $current_area = '';
  $cod_dollars = 0;
  $total_dollars = 0;
  $price_ok = 'N';
  $quote_seqno = 0;
  $prepriced = 'N';
  $kanban_yn = 'N';
  $aircraft_num = '';
  $unit_number = '';
  $reference_number = '';
  $finish_ins = '';
  $tracking_num = '';
  $tc_type = 'V';

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 22;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) 
    VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_id_comp, $part_id, $process_id, $process_rev, $process_match, $add_part_to_process, $job_number, $description, $act_part_qty, $quantity, $part_weight, $part_weight, $part_weight, $act_part_tot_wt, $part_total_weight, $part_total_weight, $act_part_qty, $picture_id, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $type, $size2, $length, $thick, $per, $material, $sq_inches, $cu_inches, $size, $material, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $lbs_per_ld, $qty_per_ld, $containers_per_ld, $seqno2, $sq_in_per_ld, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $outgoing_part_id, $part_type, $part_category, $billing_quote_id, $billing_quote_price_seqno, $part_specifications, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

 }

 elseif (empty($_POST['seqno'][21]) & !empty($_POST['quantity'][21])) {
  
$quantity = $_POST['quantity'][21];
$part_number = $_POST['part_number'][21];
$seqno = $_POST['seqno'][21];
$size2 = $_POST['size'][21];
$thick = $_POST['thick'][21];
$length = $_POST['length'][21];
$job_number = $_POST['job_number'][21];
$description = $_POST['description'][21];
$repeating_part = $_POST['repeating_part'][21];

  
  
  $part_number_compress = str_replace(' ', '', $part_number);


  if (!empty($recv_from)) {
    
    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($recv_from);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $recv_customer_name = $row['company_name'];
    $address1 = $row['address_1'];
    $address2 = $row['address_2'];
    $city = $row['city'];
    $state = $row['state'];
    $zip = $row['zip_code'];
    $recv_from_comments = $row['comments'];
    $recv_adr_type = 'R';
    $recv_adr_seqno = $recv_from;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';

    if (empty($shipto_adr_seqno)) {

    $shipto_adr_seqno = $def_shipto;
  }
}

  if (empty($ponum)) {
    $ponum = $default_po;
  }

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 22;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;
  $no_data = '';
  $one = 1;
  $no = 'N';
  $zero = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_number_compress, $part_number, $no_data, $one, $no, $no, $job_number, $description, $act_part_qty, $quantity, $zero, $zero, $zero, $act_part_tot_wt, $zero, $zero, $quantity, $zero, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $no_data, $size2, $length, $thick, $per, $no_data, $zero, $zero, $zero, $no_data, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $zero, $zero, $zero, $zero, $zero, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $no_data, $no_data, $no_data, $billing_quote_id, $billing_quote_price_seqno, $no_data, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  

 }

 #-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

   if (!empty($_POST['seqno'][22]) & !empty($_POST['quantity'][22])) {

$quantity = $_POST['quantity'][22];
$part_number = $_POST['part_number'][22];
$seqno = $_POST['seqno'][22];
$size2 = $_POST['size'][22];
$thick = $_POST['thick'][22];
$length = $_POST['length'][22];
$job_number = $_POST['job_number'][22];
$description = $_POST['description'][22];
$repeating_part = $_POST['repeating_part'][22];

  

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category,   
          process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2  WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $part_po_number = $row['po_number'];
  $exp_date = $row['q_exp_date'];
  $work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $finish = $row['finish'];
  $shipto_part_seqno = $row['shipto_address_seqno'];
  
  if (!empty($shipto_part_seqno)) {
    $def_shipto = $shipto_part_seqno;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';
    $shipto_adr_seqno = $def_shipto;

    $sql = "update SALESORDER_HEADER set shipto_adr_type = ?, shipto_name = ?, shipto_address_1 = ?, shipto_address_2 = ?, shipto_city = ?, shipto_state = ?, shipto_zip = ?, shipto_comments = ?, shipto_adr_seqno = ? where order_id = ?";

    $params = array($shipto_adr_type, $shipto_customer_name, $shipto_address1, $shipto_address2, $shipto_city, $shipto_state, $shipto_zip, $shipto_comments, $shipto_adr_seqno, $order_id);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}
}


  if (empty($ponum)) {
    $ponum = $default_po;
  }

  $sql = "select PROCESS_PART.pp_part_id_comp, PROCESS_PART.process_id, PROCESS_PART.process_rev, PROCESS_PART.pp_part_id, PROCESS_PART.pp_part_name, PROCESS_PART.pp_part_descript, PROCESS_PART.picture_id, PROCESS_PART.pp_part_weight, process_part.request_days, process_part.price, process_part.price_code, process_part.min_value, seqno, process_part.quote_id, process_part.part_specifications, lbs_per_ld, qty_per_ld, containers_per_ld, sq_in_per_ld, material, dimension1, dimension2, dimension3, dimension4, dimension5, dim2_string, thickness from PROCESS_PART WHERE (seqno = ?)";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $part_id_comp = $row['pp_part_id_comp'];
  $process_id = $row['process_id'];
  $process_rev = $row['process_rev'];
  $part_id = $row['pp_part_id'];
  $part_name = $row['pp_part_name'];
  $part_descript = $row['pp_part_descript'];
  $picture_id = $row['picture_id'];
  $part_weight = $row['pp_part_weight'];
  $request_days = $row['request_days'];
  $price = $row['price'];
  $price_code = $row['price_code'];
  $min_value = $row['min_value'];
  $seqno2 = $row['seqno'];
  $quote_id = 0;
  $part_specifications = $row['part_specifications'];
  $lbs_per_ld = $row['lbs_per_ld'];
  $qty_per_ld = $row['qty_per_ld'];
  $containers_per_ld = $row['containers_per_ld'];
  $sq_in_per_ld = $row['sq_in_per_ld'];
  $material = $row['material'];
  $dimension1 = $row['dimension1'];
  $dimension2 = $row['dimension2'];
  $dimension3 = $row['dimension3'];
  $dimension4 = $row['dimension4'];
  $dimension5 = $row['dimension5'];
  $dim2_string = $row['dim2_string'];
  $thickness = $row['thickness'];
  $part_total_weight = 0;

  if ($lbs_per_ld === null) {
    $lbs_per_ld = 0;
  }

  if ($qty_per_ld === null) {
    $qty_per_ld = 0;
  }

  if ($containers_per_ld === null) {
    $containers_per_ld = 0;
  }

  if (empty($process_id)) {
    
  $process_match = "N";

  $sql = "select count(*) as count1 from process_part_process_price where part_seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);

  $count1 = $row['count1'];

  if ($count1 === null) {
    $count1 = 0;
  }

  if ($count1 === 0) {

    $sql = "select count(*) as count2 from process_part_process where part_seqno = ?";

    $params = array($seqno);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);

    $count2 = $row['count2'];

    if ($count2 === null) {
      $count2 = 0;
    }

    if ($count2 > 0) {
      $process_match = "Y";
    }
  }
}
else {
  $process_match = "Y";
}

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category, process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2 WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);
  
  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $po_number = $row['po_number'];
  $q_exp_date = $row['q_exp_date'];
  $q_work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $shipto_address_seqno = $row['shipto_address_seqno'];
  $finish = $row['finish'];
  $freight_bill_id = '';
  $feright_charge = '0';
  $packing_list_num = '';
  $customer_job_num = '';
  $other_cust_num_1 = '';
  $other_cust_num_2 = '';
  $order_contact = '';
  $material_trade_name = '';
  $process_code = '';
  $from_order_id = 0;
  $duped_header = '';
  $total_containers = 0;
  $total_move_tickets = 1;
  $picture_id_num = 0;
  $picture_file = '';
  $order_comments = '';
  $process_dupe = 'Y';
  $current_area = '';
  $cod_dollars = 0;
  $total_dollars = 0;
  $price_ok = 'N';
  $quote_seqno = 0;
  $prepriced = 'N';
  $kanban_yn = 'N';
  $aircraft_num = '';
  $unit_number = '';
  $reference_number = '';
  $finish_ins = '';
  $tracking_num = '';
  $tc_type = 'V';

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 23;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) 
    VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_id_comp, $part_id, $process_id, $process_rev, $process_match, $add_part_to_process, $job_number, $description, $act_part_qty, $quantity, $part_weight, $part_weight, $part_weight, $act_part_tot_wt, $part_total_weight, $part_total_weight, $act_part_qty, $picture_id, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $type, $size2, $length, $thick, $per, $material, $sq_inches, $cu_inches, $size, $material, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $lbs_per_ld, $qty_per_ld, $containers_per_ld, $seqno2, $sq_in_per_ld, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $outgoing_part_id, $part_type, $part_category, $billing_quote_id, $billing_quote_price_seqno, $part_specifications, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

 }

 elseif (empty($_POST['seqno'][22]) & !empty($_POST['quantity'][22])) {
  
$quantity = $_POST['quantity'][22];
$part_number = $_POST['part_number'][22];
$seqno = $_POST['seqno'][22];
$size2 = $_POST['size'][22];
$thick = $_POST['thick'][22];
$length = $_POST['length'][22];
$job_number = $_POST['job_number'][22];
$description = $_POST['description'][22];
$repeating_part = $_POST['repeating_part'][22];

  
  
  $part_number_compress = str_replace(' ', '', $part_number);


  if (!empty($recv_from)) {
    
    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($recv_from);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $recv_customer_name = $row['company_name'];
    $address1 = $row['address_1'];
    $address2 = $row['address_2'];
    $city = $row['city'];
    $state = $row['state'];
    $zip = $row['zip_code'];
    $recv_from_comments = $row['comments'];
    $recv_adr_type = 'R';
    $recv_adr_seqno = $recv_from;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';

    if (empty($shipto_adr_seqno)) {

    $shipto_adr_seqno = $def_shipto;
  }
}

  if (empty($ponum)) {
    $ponum = $default_po;
  }

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 23;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;
  $no_data = '';
  $one = 1;
  $no = 'N';
  $zero = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_number_compress, $part_number, $no_data, $one, $no, $no, $job_number, $description, $act_part_qty, $quantity, $zero, $zero, $zero, $act_part_tot_wt, $zero, $zero, $quantity, $zero, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $no_data, $size2, $length, $thick, $per, $no_data, $zero, $zero, $zero, $no_data, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $zero, $zero, $zero, $zero, $zero, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $no_data, $no_data, $no_data, $billing_quote_id, $billing_quote_price_seqno, $no_data, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  

 }

 #-----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

   if (!empty($_POST['seqno'][23]) & !empty($_POST['quantity'][23])) {

$quantity = $_POST['quantity'][23];
$part_number = $_POST['part_number'][23];
$seqno = $_POST['seqno'][23];
$size2 = $_POST['size'][23];
$thick = $_POST['thick'][23];
$length = $_POST['length'][23];
$job_number = $_POST['job_number'][23];
$description = $_POST['description'][23];
$repeating_part = $_POST['repeating_part'][23];

  

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category,   
          process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2  WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $part_po_number = $row['po_number'];
  $exp_date = $row['q_exp_date'];
  $work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $finish = $row['finish'];
  $shipto_part_seqno = $row['shipto_address_seqno'];
  
  if (!empty($shipto_part_seqno)) {
    $def_shipto = $shipto_part_seqno;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';
    $shipto_adr_seqno = $def_shipto;

    $sql = "update SALESORDER_HEADER set shipto_adr_type = ?, shipto_name = ?, shipto_address_1 = ?, shipto_address_2 = ?, shipto_city = ?, shipto_state = ?, shipto_zip = ?, shipto_comments = ?, shipto_adr_seqno = ? where order_id = ?";

    $params = array($shipto_adr_type, $shipto_customer_name, $shipto_address1, $shipto_address2, $shipto_city, $shipto_state, $shipto_zip, $shipto_comments, $shipto_adr_seqno, $order_id);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}
}


  if (empty($ponum)) {
    $ponum = $default_po;
  }

  $sql = "select PROCESS_PART.pp_part_id_comp, PROCESS_PART.process_id, PROCESS_PART.process_rev, PROCESS_PART.pp_part_id, PROCESS_PART.pp_part_name, PROCESS_PART.pp_part_descript, PROCESS_PART.picture_id, PROCESS_PART.pp_part_weight, process_part.request_days, process_part.price, process_part.price_code, process_part.min_value, seqno, process_part.quote_id, process_part.part_specifications, lbs_per_ld, qty_per_ld, containers_per_ld, sq_in_per_ld, material, dimension1, dimension2, dimension3, dimension4, dimension5, dim2_string, thickness from PROCESS_PART WHERE (seqno = ?)";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $part_id_comp = $row['pp_part_id_comp'];
  $process_id = $row['process_id'];
  $process_rev = $row['process_rev'];
  $part_id = $row['pp_part_id'];
  $part_name = $row['pp_part_name'];
  $part_descript = $row['pp_part_descript'];
  $picture_id = $row['picture_id'];
  $part_weight = $row['pp_part_weight'];
  $request_days = $row['request_days'];
  $price = $row['price'];
  $price_code = $row['price_code'];
  $min_value = $row['min_value'];
  $seqno2 = $row['seqno'];
  $quote_id = 0;
  $part_specifications = $row['part_specifications'];
  $lbs_per_ld = $row['lbs_per_ld'];
  $qty_per_ld = $row['qty_per_ld'];
  $containers_per_ld = $row['containers_per_ld'];
  $sq_in_per_ld = $row['sq_in_per_ld'];
  $material = $row['material'];
  $dimension1 = $row['dimension1'];
  $dimension2 = $row['dimension2'];
  $dimension3 = $row['dimension3'];
  $dimension4 = $row['dimension4'];
  $dimension5 = $row['dimension5'];
  $dim2_string = $row['dim2_string'];
  $thickness = $row['thickness'];
  $part_total_weight = 0;

  if ($lbs_per_ld === null) {
    $lbs_per_ld = 0;
  }

  if ($qty_per_ld === null) {
    $qty_per_ld = 0;
  }

  if ($containers_per_ld === null) {
    $containers_per_ld = 0;
  }

  if (empty($process_id)) {
    
  $process_match = "N";

  $sql = "select count(*) as count1 from process_part_process_price where part_seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);

  $count1 = $row['count1'];

  if ($count1 === null) {
    $count1 = 0;
  }

  if ($count1 === 0) {

    $sql = "select count(*) as count2 from process_part_process where part_seqno = ?";

    $params = array($seqno);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);

    $count2 = $row['count2'];

    if ($count2 === null) {
      $count2 = 0;
    }

    if ($count2 > 0) {
      $process_match = "Y";
    }
  }
}
else {
  $process_match = "Y";
}

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category, process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2 WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);
  
  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $po_number = $row['po_number'];
  $q_exp_date = $row['q_exp_date'];
  $q_work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $shipto_address_seqno = $row['shipto_address_seqno'];
  $finish = $row['finish'];
  $freight_bill_id = '';
  $feright_charge = '0';
  $packing_list_num = '';
  $customer_job_num = '';
  $other_cust_num_1 = '';
  $other_cust_num_2 = '';
  $order_contact = '';
  $material_trade_name = '';
  $process_code = '';
  $from_order_id = 0;
  $duped_header = '';
  $total_containers = 0;
  $total_move_tickets = 1;
  $picture_id_num = 0;
  $picture_file = '';
  $order_comments = '';
  $process_dupe = 'Y';
  $current_area = '';
  $cod_dollars = 0;
  $total_dollars = 0;
  $price_ok = 'N';
  $quote_seqno = 0;
  $prepriced = 'N';
  $kanban_yn = 'N';
  $aircraft_num = '';
  $unit_number = '';
  $reference_number = '';
  $finish_ins = '';
  $tracking_num = '';
  $tc_type = 'V';

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 24;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) 
    VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_id_comp, $part_id, $process_id, $process_rev, $process_match, $add_part_to_process, $job_number, $description, $act_part_qty, $quantity, $part_weight, $part_weight, $part_weight, $act_part_tot_wt, $part_total_weight, $part_total_weight, $act_part_qty, $picture_id, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $type, $size2, $length, $thick, $per, $material, $sq_inches, $cu_inches, $size, $material, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $lbs_per_ld, $qty_per_ld, $containers_per_ld, $seqno2, $sq_in_per_ld, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $outgoing_part_id, $part_type, $part_category, $billing_quote_id, $billing_quote_price_seqno, $part_specifications, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

 }

 elseif (empty($_POST['seqno'][23]) & !empty($_POST['quantity'][23])) {
  
$quantity = $_POST['quantity'][23];
$part_number = $_POST['part_number'][23];
$seqno = $_POST['seqno'][23];
$size2 = $_POST['size'][23];
$thick = $_POST['thick'][23];
$length = $_POST['length'][23];
$job_number = $_POST['job_number'][23];
$description = $_POST['description'][23];
$repeating_part = $_POST['repeating_part'][23];

  
  
  $part_number_compress = str_replace(' ', '', $part_number);


  if (!empty($recv_from)) {
    
    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($recv_from);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $recv_customer_name = $row['company_name'];
    $address1 = $row['address_1'];
    $address2 = $row['address_2'];
    $city = $row['city'];
    $state = $row['state'];
    $zip = $row['zip_code'];
    $recv_from_comments = $row['comments'];
    $recv_adr_type = 'R';
    $recv_adr_seqno = $recv_from;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';

    if (empty($shipto_adr_seqno)) {

    $shipto_adr_seqno = $def_shipto;
  }
}

  if (empty($ponum)) {
    $ponum = $default_po;
  }

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 24;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;
  $no_data = '';
  $one = 1;
  $no = 'N';
  $zero = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_number_compress, $part_number, $no_data, $one, $no, $no, $job_number, $description, $act_part_qty, $quantity, $zero, $zero, $zero, $act_part_tot_wt, $zero, $zero, $quantity, $zero, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $no_data, $size2, $length, $thick, $per, $no_data, $zero, $zero, $zero, $no_data, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $zero, $zero, $zero, $zero, $zero, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $no_data, $no_data, $no_data, $billing_quote_id, $billing_quote_price_seqno, $no_data, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  

 }

 #-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

   if (!empty($_POST['seqno'][24]) & !empty($_POST['quantity'][24])) {

$quantity = $_POST['quantity'][24];
$part_number = $_POST['part_number'][24];
$seqno = $_POST['seqno'][24];
$size2 = $_POST['size'][24];
$thick = $_POST['thick'][24];
$length = $_POST['length'][24];
$job_number = $_POST['job_number'][24];
$description = $_POST['description'][24];
$repeating_part = $_POST['repeating_part'][24];

  

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category,   
          process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2  WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $part_po_number = $row['po_number'];
  $exp_date = $row['q_exp_date'];
  $work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $finish = $row['finish'];
  $shipto_part_seqno = $row['shipto_address_seqno'];
  
  if (!empty($shipto_part_seqno)) {
    $def_shipto = $shipto_part_seqno;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';
    $shipto_adr_seqno = $def_shipto;

    $sql = "update SALESORDER_HEADER set shipto_adr_type = ?, shipto_name = ?, shipto_address_1 = ?, shipto_address_2 = ?, shipto_city = ?, shipto_state = ?, shipto_zip = ?, shipto_comments = ?, shipto_adr_seqno = ? where order_id = ?";

    $params = array($shipto_adr_type, $shipto_customer_name, $shipto_address1, $shipto_address2, $shipto_city, $shipto_state, $shipto_zip, $shipto_comments, $shipto_adr_seqno, $order_id);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}
}


  if (empty($ponum)) {
    $ponum = $default_po;
  }

  $sql = "select PROCESS_PART.pp_part_id_comp, PROCESS_PART.process_id, PROCESS_PART.process_rev, PROCESS_PART.pp_part_id, PROCESS_PART.pp_part_name, PROCESS_PART.pp_part_descript, PROCESS_PART.picture_id, PROCESS_PART.pp_part_weight, process_part.request_days, process_part.price, process_part.price_code, process_part.min_value, seqno, process_part.quote_id, process_part.part_specifications, lbs_per_ld, qty_per_ld, containers_per_ld, sq_in_per_ld, material, dimension1, dimension2, dimension3, dimension4, dimension5, dim2_string, thickness from PROCESS_PART WHERE (seqno = ?)";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $part_id_comp = $row['pp_part_id_comp'];
  $process_id = $row['process_id'];
  $process_rev = $row['process_rev'];
  $part_id = $row['pp_part_id'];
  $part_name = $row['pp_part_name'];
  $part_descript = $row['pp_part_descript'];
  $picture_id = $row['picture_id'];
  $part_weight = $row['pp_part_weight'];
  $request_days = $row['request_days'];
  $price = $row['price'];
  $price_code = $row['price_code'];
  $min_value = $row['min_value'];
  $seqno2 = $row['seqno'];
  $quote_id = 0;
  $part_specifications = $row['part_specifications'];
  $lbs_per_ld = $row['lbs_per_ld'];
  $qty_per_ld = $row['qty_per_ld'];
  $containers_per_ld = $row['containers_per_ld'];
  $sq_in_per_ld = $row['sq_in_per_ld'];
  $material = $row['material'];
  $dimension1 = $row['dimension1'];
  $dimension2 = $row['dimension2'];
  $dimension3 = $row['dimension3'];
  $dimension4 = $row['dimension4'];
  $dimension5 = $row['dimension5'];
  $dim2_string = $row['dim2_string'];
  $thickness = $row['thickness'];
  $part_total_weight = 0;

  if ($lbs_per_ld === null) {
    $lbs_per_ld = 0;
  }

  if ($qty_per_ld === null) {
    $qty_per_ld = 0;
  }

  if ($containers_per_ld === null) {
    $containers_per_ld = 0;
  }

  if (empty($process_id)) {
    
  $process_match = "N";

  $sql = "select count(*) as count1 from process_part_process_price where part_seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);

  $count1 = $row['count1'];

  if ($count1 === null) {
    $count1 = 0;
  }

  if ($count1 === 0) {

    $sql = "select count(*) as count2 from process_part_process where part_seqno = ?";

    $params = array($seqno);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);

    $count2 = $row['count2'];

    if ($count2 === null) {
      $count2 = 0;
    }

    if ($count2 > 0) {
      $process_match = "Y";
    }
  }
}
else {
  $process_match = "Y";
}

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category, process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2 WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);
  
  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $po_number = $row['po_number'];
  $q_exp_date = $row['q_exp_date'];
  $q_work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $shipto_address_seqno = $row['shipto_address_seqno'];
  $finish = $row['finish'];
  $freight_bill_id = '';
  $feright_charge = '0';
  $packing_list_num = '';
  $customer_job_num = '';
  $other_cust_num_1 = '';
  $other_cust_num_2 = '';
  $order_contact = '';
  $material_trade_name = '';
  $process_code = '';
  $from_order_id = 0;
  $duped_header = '';
  $total_containers = 0;
  $total_move_tickets = 1;
  $picture_id_num = 0;
  $picture_file = '';
  $order_comments = '';
  $process_dupe = 'Y';
  $current_area = '';
  $cod_dollars = 0;
  $total_dollars = 0;
  $price_ok = 'N';
  $quote_seqno = 0;
  $prepriced = 'N';
  $kanban_yn = 'N';
  $aircraft_num = '';
  $unit_number = '';
  $reference_number = '';
  $finish_ins = '';
  $tracking_num = '';
  $tc_type = 'V';

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 25;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) 
    VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_id_comp, $part_id, $process_id, $process_rev, $process_match, $add_part_to_process, $job_number, $description, $act_part_qty, $quantity, $part_weight, $part_weight, $part_weight, $act_part_tot_wt, $part_total_weight, $part_total_weight, $act_part_qty, $picture_id, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $type, $size2, $length, $thick, $per, $material, $sq_inches, $cu_inches, $size, $material, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $lbs_per_ld, $qty_per_ld, $containers_per_ld, $seqno2, $sq_in_per_ld, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $outgoing_part_id, $part_type, $part_category, $billing_quote_id, $billing_quote_price_seqno, $part_specifications, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

 }

 elseif (empty($_POST['seqno'][24]) & !empty($_POST['quantity'][24])) {
  
$quantity = $_POST['quantity'][24];
$part_number = $_POST['part_number'][24];
$seqno = $_POST['seqno'][24];
$size2 = $_POST['size'][24];
$thick = $_POST['thick'][24];
$length = $_POST['length'][24];
$job_number = $_POST['job_number'][24];
$description = $_POST['description'][24];
$repeating_part = $_POST['repeating_part'][24];


  
  
  $part_number_compress = str_replace(' ', '', $part_number);


  if (!empty($recv_from)) {
    
    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($recv_from);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $recv_customer_name = $row['company_name'];
    $address1 = $row['address_1'];
    $address2 = $row['address_2'];
    $city = $row['city'];
    $state = $row['state'];
    $zip = $row['zip_code'];
    $recv_from_comments = $row['comments'];
    $recv_adr_type = 'R';
    $recv_adr_seqno = $recv_from;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';

    if (empty($shipto_adr_seqno)) {

    $shipto_adr_seqno = $def_shipto;
  }
}

  if (empty($ponum)) {
    $ponum = $default_po;
  }

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 25;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;
  $no_data = '';
  $one = 1;
  $no = 'N';
  $zero = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_number_compress, $part_number, $no_data, $one, $no, $no, $job_number, $description, $act_part_qty, $quantity, $zero, $zero, $zero, $act_part_tot_wt, $zero, $zero, $quantity, $zero, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $no_data, $size2, $length, $thick, $per, $no_data, $zero, $zero, $zero, $no_data, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $zero, $zero, $zero, $zero, $zero, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $no_data, $no_data, $no_data, $billing_quote_id, $billing_quote_price_seqno, $no_data, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  

 }

   if (!empty($_POST['seqno'][25]) & !empty($_POST['quantity'][25])) {

$quantity = $_POST['quantity'][25];
$part_number = $_POST['part_number'][25];
$seqno = $_POST['seqno'][25];
$size2 = $_POST['size'][25];
$thick = $_POST['thick'][25];
$length = $_POST['length'][25];
$job_number = $_POST['job_number'][25];
$description = $_POST['description'][25];
$repeating_part = $_POST['repeating_part'][25];

  

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category,   
          process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2  WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $part_po_number = $row['po_number'];
  $exp_date = $row['q_exp_date'];
  $work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $finish = $row['finish'];
  $shipto_part_seqno = $row['shipto_address_seqno'];
  
  if (!empty($shipto_part_seqno)) {
    $def_shipto = $shipto_part_seqno;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';
    $shipto_adr_seqno = $def_shipto;

    $sql = "update SALESORDER_HEADER set shipto_adr_type = ?, shipto_name = ?, shipto_address_1 = ?, shipto_address_2 = ?, shipto_city = ?, shipto_state = ?, shipto_zip = ?, shipto_comments = ?, shipto_adr_seqno = ? where order_id = ?";

    $params = array($shipto_adr_type, $shipto_customer_name, $shipto_address1, $shipto_address2, $shipto_city, $shipto_state, $shipto_zip, $shipto_comments, $shipto_adr_seqno, $order_id);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}
}


  if (empty($ponum)) {
    $ponum = $default_po;
  }

  $sql = "select PROCESS_PART.pp_part_id_comp, PROCESS_PART.process_id, PROCESS_PART.process_rev, PROCESS_PART.pp_part_id, PROCESS_PART.pp_part_name, PROCESS_PART.pp_part_descript, PROCESS_PART.picture_id, PROCESS_PART.pp_part_weight, process_part.request_days, process_part.price, process_part.price_code, process_part.min_value, seqno, process_part.quote_id, process_part.part_specifications, lbs_per_ld, qty_per_ld, containers_per_ld, sq_in_per_ld, material, dimension1, dimension2, dimension3, dimension4, dimension5, dim2_string, thickness from PROCESS_PART WHERE (seqno = ?)";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $part_id_comp = $row['pp_part_id_comp'];
  $process_id = $row['process_id'];
  $process_rev = $row['process_rev'];
  $part_id = $row['pp_part_id'];
  $part_name = $row['pp_part_name'];
  $part_descript = $row['pp_part_descript'];
  $picture_id = $row['picture_id'];
  $part_weight = $row['pp_part_weight'];
  $request_days = $row['request_days'];
  $price = $row['price'];
  $price_code = $row['price_code'];
  $min_value = $row['min_value'];
  $seqno2 = $row['seqno'];
  $quote_id = 0;
  $part_specifications = $row['part_specifications'];
  $lbs_per_ld = $row['lbs_per_ld'];
  $qty_per_ld = $row['qty_per_ld'];
  $containers_per_ld = $row['containers_per_ld'];
  $sq_in_per_ld = $row['sq_in_per_ld'];
  $material = $row['material'];
  $dimension1 = $row['dimension1'];
  $dimension2 = $row['dimension2'];
  $dimension3 = $row['dimension3'];
  $dimension4 = $row['dimension4'];
  $dimension5 = $row['dimension5'];
  $dim2_string = $row['dim2_string'];
  $thickness = $row['thickness'];
  $part_total_weight = 0;

  if ($lbs_per_ld === null) {
    $lbs_per_ld = 0;
  }

  if ($qty_per_ld === null) {
    $qty_per_ld = 0;
  }

  if ($containers_per_ld === null) {
    $containers_per_ld = 0;
  }

  if (empty($process_id)) {
    
  $process_match = "N";

  $sql = "select count(*) as count1 from process_part_process_price where part_seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);

  $count1 = $row['count1'];

  if ($count1 === null) {
    $count1 = 0;
  }

  if ($count1 === 0) {

    $sql = "select count(*) as count2 from process_part_process where part_seqno = ?";

    $params = array($seqno);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);

    $count2 = $row['count2'];

    if ($count2 === null) {
      $count2 = 0;
    }

    if ($count2 > 0) {
      $process_match = "Y";
    }
  }
}
else {
  $process_match = "Y";
}

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category, process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2 WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);
  
  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $po_number = $row['po_number'];
  $q_exp_date = $row['q_exp_date'];
  $q_work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $shipto_address_seqno = $row['shipto_address_seqno'];
  $finish = $row['finish'];
  $freight_bill_id = '';
  $feright_charge = '0';
  $packing_list_num = '';
  $customer_job_num = '';
  $other_cust_num_1 = '';
  $other_cust_num_2 = '';
  $order_contact = '';
  $material_trade_name = '';
  $process_code = '';
  $from_order_id = 0;
  $duped_header = '';
  $total_containers = 0;
  $total_move_tickets = 1;
  $picture_id_num = 0;
  $picture_file = '';
  $order_comments = '';
  $process_dupe = 'Y';
  $current_area = '';
  $cod_dollars = 0;
  $total_dollars = 0;
  $price_ok = 'N';
  $quote_seqno = 0;
  $prepriced = 'N';
  $kanban_yn = 'N';
  $aircraft_num = '';
  $unit_number = '';
  $reference_number = '';
  $finish_ins = '';
  $tracking_num = '';
  $tc_type = 'V';

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 26;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) 
    VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_id_comp, $part_id, $process_id, $process_rev, $process_match, $add_part_to_process, $job_number, $description, $act_part_qty, $quantity, $part_weight, $part_weight, $part_weight, $act_part_tot_wt, $part_total_weight, $part_total_weight, $act_part_qty, $picture_id, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $type, $size2, $length, $thick, $per, $material, $sq_inches, $cu_inches, $size, $material, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $lbs_per_ld, $qty_per_ld, $containers_per_ld, $seqno2, $sq_in_per_ld, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $outgoing_part_id, $part_type, $part_category, $billing_quote_id, $billing_quote_price_seqno, $part_specifications, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

 }

 elseif (empty($_POST['seqno'][25]) & !empty($_POST['quantity'][25])) {
  
$quantity = $_POST['quantity'][25];
$part_number = $_POST['part_number'][25];
$seqno = $_POST['seqno'][25];
$size2 = $_POST['size'][25];
$thick = $_POST['thick'][25];
$length = $_POST['length'][25];
$job_number = $_POST['job_number'][25];
$description = $_POST['description'][25];
$repeating_part = $_POST['repeating_part'][25];

  
  
  $part_number_compress = str_replace(' ', '', $part_number);


  if (!empty($recv_from)) {
    
    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($recv_from);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $recv_customer_name = $row['company_name'];
    $address1 = $row['address_1'];
    $address2 = $row['address_2'];
    $city = $row['city'];
    $state = $row['state'];
    $zip = $row['zip_code'];
    $recv_from_comments = $row['comments'];
    $recv_adr_type = 'R';
    $recv_adr_seqno = $recv_from;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';

    if (empty($shipto_adr_seqno)) {

    $shipto_adr_seqno = $def_shipto;
  }
}

  if (empty($ponum)) {
    $ponum = $default_po;
  }

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 26;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;
  $no_data = '';
  $one = 1;
  $no = 'N';
  $zero = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_number_compress, $part_number, $no_data, $one, $no, $no, $job_number, $description, $act_part_qty, $quantity, $zero, $zero, $zero, $act_part_tot_wt, $zero, $zero, $quantity, $zero, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $no_data, $size2, $length, $thick, $per, $no_data, $zero, $zero, $zero, $no_data, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $zero, $zero, $zero, $zero, $zero, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $no_data, $no_data, $no_data, $billing_quote_id, $billing_quote_price_seqno, $no_data, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  

 }

 #-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

   if (!empty($_POST['seqno'][26]) & !empty($_POST['quantity'][26])) {

$quantity = $_POST['quantity'][26];
$part_number = $_POST['part_number'][26];
$seqno = $_POST['seqno'][26];
$size2 = $_POST['size'][26];
$thick = $_POST['thick'][26];
$length = $_POST['length'][26];
$job_number = $_POST['job_number'][26];
$description = $_POST['description'][26];
$repeating_part = $_POST['repeating_part'][26];

  

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category,   
          process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2  WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $part_po_number = $row['po_number'];
  $exp_date = $row['q_exp_date'];
  $work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $finish = $row['finish'];
  $shipto_part_seqno = $row['shipto_address_seqno'];
  
  if (!empty($shipto_part_seqno)) {
    $def_shipto = $shipto_part_seqno;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';
    $shipto_adr_seqno = $def_shipto;

    $sql = "update SALESORDER_HEADER set shipto_adr_type = ?, shipto_name = ?, shipto_address_1 = ?, shipto_address_2 = ?, shipto_city = ?, shipto_state = ?, shipto_zip = ?, shipto_comments = ?, shipto_adr_seqno = ? where order_id = ?";

    $params = array($shipto_adr_type, $shipto_customer_name, $shipto_address1, $shipto_address2, $shipto_city, $shipto_state, $shipto_zip, $shipto_comments, $shipto_adr_seqno, $order_id);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}
}


  if (empty($ponum)) {
    $ponum = $default_po;
  }

  $sql = "select PROCESS_PART.pp_part_id_comp, PROCESS_PART.process_id, PROCESS_PART.process_rev, PROCESS_PART.pp_part_id, PROCESS_PART.pp_part_name, PROCESS_PART.pp_part_descript, PROCESS_PART.picture_id, PROCESS_PART.pp_part_weight, process_part.request_days, process_part.price, process_part.price_code, process_part.min_value, seqno, process_part.quote_id, process_part.part_specifications, lbs_per_ld, qty_per_ld, containers_per_ld, sq_in_per_ld, material, dimension1, dimension2, dimension3, dimension4, dimension5, dim2_string, thickness from PROCESS_PART WHERE (seqno = ?)";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $part_id_comp = $row['pp_part_id_comp'];
  $process_id = $row['process_id'];
  $process_rev = $row['process_rev'];
  $part_id = $row['pp_part_id'];
  $part_name = $row['pp_part_name'];
  $part_descript = $row['pp_part_descript'];
  $picture_id = $row['picture_id'];
  $part_weight = $row['pp_part_weight'];
  $request_days = $row['request_days'];
  $price = $row['price'];
  $price_code = $row['price_code'];
  $min_value = $row['min_value'];
  $seqno2 = $row['seqno'];
  $quote_id = 0;
  $part_specifications = $row['part_specifications'];
  $lbs_per_ld = $row['lbs_per_ld'];
  $qty_per_ld = $row['qty_per_ld'];
  $containers_per_ld = $row['containers_per_ld'];
  $sq_in_per_ld = $row['sq_in_per_ld'];
  $material = $row['material'];
  $dimension1 = $row['dimension1'];
  $dimension2 = $row['dimension2'];
  $dimension3 = $row['dimension3'];
  $dimension4 = $row['dimension4'];
  $dimension5 = $row['dimension5'];
  $dim2_string = $row['dim2_string'];
  $thickness = $row['thickness'];
  $part_total_weight = 0;

  if ($lbs_per_ld === null) {
    $lbs_per_ld = 0;
  }

  if ($qty_per_ld === null) {
    $qty_per_ld = 0;
  }

  if ($containers_per_ld === null) {
    $containers_per_ld = 0;
  }

  if (empty($process_id)) {
    
  $process_match = "N";

  $sql = "select count(*) as count1 from process_part_process_price where part_seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);

  $count1 = $row['count1'];

  if ($count1 === null) {
    $count1 = 0;
  }

  if ($count1 === 0) {

    $sql = "select count(*) as count2 from process_part_process where part_seqno = ?";

    $params = array($seqno);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);

    $count2 = $row['count2'];

    if ($count2 === null) {
      $count2 = 0;
    }

    if ($count2 > 0) {
      $process_match = "Y";
    }
  }
}
else {
  $process_match = "Y";
}

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category, process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2 WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);
  
  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $po_number = $row['po_number'];
  $q_exp_date = $row['q_exp_date'];
  $q_work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $shipto_address_seqno = $row['shipto_address_seqno'];
  $finish = $row['finish'];
  $freight_bill_id = '';
  $feright_charge = '0';
  $packing_list_num = '';
  $customer_job_num = '';
  $other_cust_num_1 = '';
  $other_cust_num_2 = '';
  $order_contact = '';
  $material_trade_name = '';
  $process_code = '';
  $from_order_id = 0;
  $duped_header = '';
  $total_containers = 0;
  $total_move_tickets = 1;
  $picture_id_num = 0;
  $picture_file = '';
  $order_comments = '';
  $process_dupe = 'Y';
  $current_area = '';
  $cod_dollars = 0;
  $total_dollars = 0;
  $price_ok = 'N';
  $quote_seqno = 0;
  $prepriced = 'N';
  $kanban_yn = 'N';
  $aircraft_num = '';
  $unit_number = '';
  $reference_number = '';
  $finish_ins = '';
  $tracking_num = '';
  $tc_type = 'V';

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 27;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) 
    VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_id_comp, $part_id, $process_id, $process_rev, $process_match, $add_part_to_process, $job_number, $description, $act_part_qty, $quantity, $part_weight, $part_weight, $part_weight, $act_part_tot_wt, $part_total_weight, $part_total_weight, $act_part_qty, $picture_id, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $type, $size2, $length, $thick, $per, $material, $sq_inches, $cu_inches, $size, $material, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $lbs_per_ld, $qty_per_ld, $containers_per_ld, $seqno2, $sq_in_per_ld, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $outgoing_part_id, $part_type, $part_category, $billing_quote_id, $billing_quote_price_seqno, $part_specifications, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

 }

 elseif (empty($_POST['seqno'][26]) & !empty($_POST['quantity'][26])) {
  
$quantity = $_POST['quantity'][26];
$part_number = $_POST['part_number'][26];
$seqno = $_POST['seqno'][26];
$size2 = $_POST['size'][26];
$thick = $_POST['thick'][26];
$length = $_POST['length'][26];
$job_number = $_POST['job_number'][26];
$description = $_POST['description'][26];
$repeating_part = $_POST['repeating_part'][26];


  
  
  $part_number_compress = str_replace(' ', '', $part_number);


  if (!empty($recv_from)) {
    
    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($recv_from);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $recv_customer_name = $row['company_name'];
    $address1 = $row['address_1'];
    $address2 = $row['address_2'];
    $city = $row['city'];
    $state = $row['state'];
    $zip = $row['zip_code'];
    $recv_from_comments = $row['comments'];
    $recv_adr_type = 'R';
    $recv_adr_seqno = $recv_from;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';

    if (empty($shipto_adr_seqno)) {

    $shipto_adr_seqno = $def_shipto;
  }
}

  if (empty($ponum)) {
    $ponum = $default_po;
  }

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 27;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;
  $no_data = '';
  $one = 1;
  $no = 'N';
  $zero = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_number_compress, $part_number, $no_data, $one, $no, $no, $job_number, $description, $act_part_qty, $quantity, $zero, $zero, $zero, $act_part_tot_wt, $zero, $zero, $quantity, $zero, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $no_data, $size2, $length, $thick, $per, $no_data, $zero, $zero, $zero, $no_data, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $zero, $zero, $zero, $zero, $zero, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $no_data, $no_data, $no_data, $billing_quote_id, $billing_quote_price_seqno, $no_data, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  

 }

 #--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

   if (!empty($_POST['seqno'][27]) & !empty($_POST['quantity'][27])) {

$quantity = $_POST['quantity'][27];
$part_number = $_POST['part_number'][27];
$seqno = $_POST['seqno'][27];
$size2 = $_POST['size'][27];
$thick = $_POST['thick'][27];
$length = $_POST['length'][27];
$job_number = $_POST['job_number'][27];
$description = $_POST['description'][27];
$repeating_part = $_POST['repeating_part'][27];

  

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category,   
          process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2  WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $part_po_number = $row['po_number'];
  $exp_date = $row['q_exp_date'];
  $work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $finish = $row['finish'];
  $shipto_part_seqno = $row['shipto_address_seqno'];
  
  if (!empty($shipto_part_seqno)) {
    $def_shipto = $shipto_part_seqno;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';
    $shipto_adr_seqno = $def_shipto;

    $sql = "update SALESORDER_HEADER set shipto_adr_type = ?, shipto_name = ?, shipto_address_1 = ?, shipto_address_2 = ?, shipto_city = ?, shipto_state = ?, shipto_zip = ?, shipto_comments = ?, shipto_adr_seqno = ? where order_id = ?";

    $params = array($shipto_adr_type, $shipto_customer_name, $shipto_address1, $shipto_address2, $shipto_city, $shipto_state, $shipto_zip, $shipto_comments, $shipto_adr_seqno, $order_id);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}
}


  if (empty($ponum)) {
    $ponum = $default_po;
  }

  $sql = "select PROCESS_PART.pp_part_id_comp, PROCESS_PART.process_id, PROCESS_PART.process_rev, PROCESS_PART.pp_part_id, PROCESS_PART.pp_part_name, PROCESS_PART.pp_part_descript, PROCESS_PART.picture_id, PROCESS_PART.pp_part_weight, process_part.request_days, process_part.price, process_part.price_code, process_part.min_value, seqno, process_part.quote_id, process_part.part_specifications, lbs_per_ld, qty_per_ld, containers_per_ld, sq_in_per_ld, material, dimension1, dimension2, dimension3, dimension4, dimension5, dim2_string, thickness from PROCESS_PART WHERE (seqno = ?)";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $part_id_comp = $row['pp_part_id_comp'];
  $process_id = $row['process_id'];
  $process_rev = $row['process_rev'];
  $part_id = $row['pp_part_id'];
  $part_name = $row['pp_part_name'];
  $part_descript = $row['pp_part_descript'];
  $picture_id = $row['picture_id'];
  $part_weight = $row['pp_part_weight'];
  $request_days = $row['request_days'];
  $price = $row['price'];
  $price_code = $row['price_code'];
  $min_value = $row['min_value'];
  $seqno2 = $row['seqno'];
  $quote_id = 0;
  $part_specifications = $row['part_specifications'];
  $lbs_per_ld = $row['lbs_per_ld'];
  $qty_per_ld = $row['qty_per_ld'];
  $containers_per_ld = $row['containers_per_ld'];
  $sq_in_per_ld = $row['sq_in_per_ld'];
  $material = $row['material'];
  $dimension1 = $row['dimension1'];
  $dimension2 = $row['dimension2'];
  $dimension3 = $row['dimension3'];
  $dimension4 = $row['dimension4'];
  $dimension5 = $row['dimension5'];
  $dim2_string = $row['dim2_string'];
  $thickness = $row['thickness'];
  $part_total_weight = 0;

  if ($lbs_per_ld === null) {
    $lbs_per_ld = 0;
  }

  if ($qty_per_ld === null) {
    $qty_per_ld = 0;
  }

  if ($containers_per_ld === null) {
    $containers_per_ld = 0;
  }

  if (empty($process_id)) {
    
  $process_match = "N";

  $sql = "select count(*) as count1 from process_part_process_price where part_seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);

  $count1 = $row['count1'];

  if ($count1 === null) {
    $count1 = 0;
  }

  if ($count1 === 0) {

    $sql = "select count(*) as count2 from process_part_process where part_seqno = ?";

    $params = array($seqno);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);

    $count2 = $row['count2'];

    if ($count2 === null) {
      $count2 = 0;
    }

    if ($count2 > 0) {
      $process_match = "Y";
    }
  }
}
else {
  $process_match = "Y";
}

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category, process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2 WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);
  
  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $po_number = $row['po_number'];
  $q_exp_date = $row['q_exp_date'];
  $q_work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $shipto_address_seqno = $row['shipto_address_seqno'];
  $finish = $row['finish'];
  $freight_bill_id = '';
  $feright_charge = '0';
  $packing_list_num = '';
  $customer_job_num = '';
  $other_cust_num_1 = '';
  $other_cust_num_2 = '';
  $order_contact = '';
  $material_trade_name = '';
  $process_code = '';
  $from_order_id = 0;
  $duped_header = '';
  $total_containers = 0;
  $total_move_tickets = 1;
  $picture_id_num = 0;
  $picture_file = '';
  $order_comments = '';
  $process_dupe = 'Y';
  $current_area = '';
  $cod_dollars = 0;
  $total_dollars = 0;
  $price_ok = 'N';
  $quote_seqno = 0;
  $prepriced = 'N';
  $kanban_yn = 'N';
  $aircraft_num = '';
  $unit_number = '';
  $reference_number = '';
  $finish_ins = '';
  $tracking_num = '';
  $tc_type = 'V';

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 28;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) 
    VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_id_comp, $part_id, $process_id, $process_rev, $process_match, $add_part_to_process, $job_number, $description, $act_part_qty, $quantity, $part_weight, $part_weight, $part_weight, $act_part_tot_wt, $part_total_weight, $part_total_weight, $act_part_qty, $picture_id, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $type, $size2, $length, $thick, $per, $material, $sq_inches, $cu_inches, $size, $material, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $lbs_per_ld, $qty_per_ld, $containers_per_ld, $seqno2, $sq_in_per_ld, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $outgoing_part_id, $part_type, $part_category, $billing_quote_id, $billing_quote_price_seqno, $part_specifications, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

 }

 elseif (empty($_POST['seqno'][27]) & !empty($_POST['quantity'][27])) {
  
$quantity = $_POST['quantity'][27];
$part_number = $_POST['part_number'][27];
$seqno = $_POST['seqno'][27];
$size2 = $_POST['size'][27];
$thick = $_POST['thick'][27];
$length = $_POST['length'][27];
$job_number = $_POST['job_number'][27];
$description = $_POST['description'][27];
$repeating_part = $_POST['repeating_part'][27];

  
  
  $part_number_compress = str_replace(' ', '', $part_number);


  if (!empty($recv_from)) {
    
    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($recv_from);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $recv_customer_name = $row['company_name'];
    $address1 = $row['address_1'];
    $address2 = $row['address_2'];
    $city = $row['city'];
    $state = $row['state'];
    $zip = $row['zip_code'];
    $recv_from_comments = $row['comments'];
    $recv_adr_type = 'R';
    $recv_adr_seqno = $recv_from;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';

    if (empty($shipto_adr_seqno)) {

    $shipto_adr_seqno = $def_shipto;
  }
}

  if (empty($ponum)) {
    $ponum = $default_po;
  }

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 28;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;
  $no_data = '';
  $one = 1;
  $no = 'N';
  $zero = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_number_compress, $part_number, $no_data, $one, $no, $no, $job_number, $description, $act_part_qty, $quantity, $zero, $zero, $zero, $act_part_tot_wt, $zero, $zero, $quantity, $zero, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $no_data, $size2, $length, $thick, $per, $no_data, $zero, $zero, $zero, $no_data, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $zero, $zero, $zero, $zero, $zero, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $no_data, $no_data, $no_data, $billing_quote_id, $billing_quote_price_seqno, $no_data, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

 }

    if (!empty($_POST['seqno'][28]) & !empty($_POST['quantity'][28])) {

$quantity = $_POST['quantity'][28];
$part_number = $_POST['part_number'][28];
$seqno = $_POST['seqno'][28];
$size2 = $_POST['size'][28];
$thick = $_POST['thick'][28];
$length = $_POST['length'][28];
$job_number = $_POST['job_number'][28];
$description = $_POST['description'][28];
$repeating_part = $_POST['repeating_part'][28];

  

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category,   
          process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2  WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $part_po_number = $row['po_number'];
  $exp_date = $row['q_exp_date'];
  $work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $finish = $row['finish'];
  $shipto_part_seqno = $row['shipto_address_seqno'];
  
  if (!empty($shipto_part_seqno)) {
    $def_shipto = $shipto_part_seqno;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';
    $shipto_adr_seqno = $def_shipto;

    $sql = "update SALESORDER_HEADER set shipto_adr_type = ?, shipto_name = ?, shipto_address_1 = ?, shipto_address_2 = ?, shipto_city = ?, shipto_state = ?, shipto_zip = ?, shipto_comments = ?, shipto_adr_seqno = ? where order_id = ?";

    $params = array($shipto_adr_type, $shipto_customer_name, $shipto_address1, $shipto_address2, $shipto_city, $shipto_state, $shipto_zip, $shipto_comments, $shipto_adr_seqno, $order_id);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}
}


  if (empty($ponum)) {
    $ponum = $default_po;
  }

  $sql = "select PROCESS_PART.pp_part_id_comp, PROCESS_PART.process_id, PROCESS_PART.process_rev, PROCESS_PART.pp_part_id, PROCESS_PART.pp_part_name, PROCESS_PART.pp_part_descript, PROCESS_PART.picture_id, PROCESS_PART.pp_part_weight, process_part.request_days, process_part.price, process_part.price_code, process_part.min_value, seqno, process_part.quote_id, process_part.part_specifications, lbs_per_ld, qty_per_ld, containers_per_ld, sq_in_per_ld, material, dimension1, dimension2, dimension3, dimension4, dimension5, dim2_string, thickness from PROCESS_PART WHERE (seqno = ?)";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $part_id_comp = $row['pp_part_id_comp'];
  $process_id = $row['process_id'];
  $process_rev = $row['process_rev'];
  $part_id = $row['pp_part_id'];
  $part_name = $row['pp_part_name'];
  $part_descript = $row['pp_part_descript'];
  $picture_id = $row['picture_id'];
  $part_weight = $row['pp_part_weight'];
  $request_days = $row['request_days'];
  $price = $row['price'];
  $price_code = $row['price_code'];
  $min_value = $row['min_value'];
  $seqno2 = $row['seqno'];
  $quote_id = 0;
  $part_specifications = $row['part_specifications'];
  $lbs_per_ld = $row['lbs_per_ld'];
  $qty_per_ld = $row['qty_per_ld'];
  $containers_per_ld = $row['containers_per_ld'];
  $sq_in_per_ld = $row['sq_in_per_ld'];
  $material = $row['material'];
  $dimension1 = $row['dimension1'];
  $dimension2 = $row['dimension2'];
  $dimension3 = $row['dimension3'];
  $dimension4 = $row['dimension4'];
  $dimension5 = $row['dimension5'];
  $dim2_string = $row['dim2_string'];
  $thickness = $row['thickness'];
  $part_total_weight = 0;

  if ($lbs_per_ld === null) {
    $lbs_per_ld = 0;
  }

  if ($qty_per_ld === null) {
    $qty_per_ld = 0;
  }

  if ($containers_per_ld === null) {
    $containers_per_ld = 0;
  }

  if (empty($process_id)) {
    
  $process_match = "N";

  $sql = "select count(*) as count1 from process_part_process_price where part_seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);

  $count1 = $row['count1'];

  if ($count1 === null) {
    $count1 = 0;
  }

  if ($count1 === 0) {

    $sql = "select count(*) as count2 from process_part_process where part_seqno = ?";

    $params = array($seqno);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);

    $count2 = $row['count2'];

    if ($count2 === null) {
      $count2 = 0;
    }

    if ($count2 > 0) {
      $process_match = "Y";
    }
  }
}
else {
  $process_match = "Y";
}

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category, process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2 WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);
  
  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $po_number = $row['po_number'];
  $q_exp_date = $row['q_exp_date'];
  $q_work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $shipto_address_seqno = $row['shipto_address_seqno'];
  $finish = $row['finish'];
  $freight_bill_id = '';
  $feright_charge = '0';
  $packing_list_num = '';
  $customer_job_num = '';
  $other_cust_num_1 = '';
  $other_cust_num_2 = '';
  $order_contact = '';
  $material_trade_name = '';
  $process_code = '';
  $from_order_id = 0;
  $duped_header = '';
  $total_containers = 0;
  $total_move_tickets = 1;
  $picture_id_num = 0;
  $picture_file = '';
  $order_comments = '';
  $process_dupe = 'Y';
  $current_area = '';
  $cod_dollars = 0;
  $total_dollars = 0;
  $price_ok = 'N';
  $quote_seqno = 0;
  $prepriced = 'N';
  $kanban_yn = 'N';
  $aircraft_num = '';
  $unit_number = '';
  $reference_number = '';
  $finish_ins = '';
  $tracking_num = '';
  $tc_type = 'V';

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 29;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) 
    VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_id_comp, $part_id, $process_id, $process_rev, $process_match, $add_part_to_process, $job_number, $description, $act_part_qty, $quantity, $part_weight, $part_weight, $part_weight, $act_part_tot_wt, $part_total_weight, $part_total_weight, $act_part_qty, $picture_id, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $type, $size2, $length, $thick, $per, $material, $sq_inches, $cu_inches, $size, $material, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $lbs_per_ld, $qty_per_ld, $containers_per_ld, $seqno2, $sq_in_per_ld, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $outgoing_part_id, $part_type, $part_category, $billing_quote_id, $billing_quote_price_seqno, $part_specifications, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

 }

 elseif (empty($_POST['seqno'][28]) & !empty($_POST['quantity'][28])) {
  
$quantity = $_POST['quantity'][28];
$part_number = $_POST['part_number'][28];
$seqno = $_POST['seqno'][28];
$size2 = $_POST['size'][28];
$thick = $_POST['thick'][28];
$length = $_POST['length'][28];
$job_number = $_POST['job_number'][28];
$description = $_POST['description'][28];
$repeating_part = $_POST['repeating_part'][28];


  
  
  $part_number_compress = str_replace(' ', '', $part_number);


  if (!empty($recv_from)) {
    
    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($recv_from);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $recv_customer_name = $row['company_name'];
    $address1 = $row['address_1'];
    $address2 = $row['address_2'];
    $city = $row['city'];
    $state = $row['state'];
    $zip = $row['zip_code'];
    $recv_from_comments = $row['comments'];
    $recv_adr_type = 'R';
    $recv_adr_seqno = $recv_from;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';

    if (empty($shipto_adr_seqno)) {

    $shipto_adr_seqno = $def_shipto;
  }
}

  if (empty($ponum)) {
    $ponum = $default_po;
  }

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 29;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;
  $no_data = '';
  $one = 1;
  $no = 'N';
  $zero = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_number_compress, $part_number, $no_data, $one, $no, $no, $job_number, $description, $act_part_qty, $quantity, $zero, $zero, $zero, $act_part_tot_wt, $zero, $zero, $quantity, $zero, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $no_data, $size2, $length, $thick, $per, $no_data, $zero, $zero, $zero, $no_data, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $zero, $zero, $zero, $zero, $zero, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $no_data, $no_data, $no_data, $billing_quote_id, $billing_quote_price_seqno, $no_data, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

 }

    if (!empty($_POST['seqno'][29]) & !empty($_POST['quantity'][29])) {

$quantity = $_POST['quantity'][29];
$part_number = $_POST['part_number'][29];
$seqno = $_POST['seqno'][29];
$size2 = $_POST['size'][29];
$thick = $_POST['thick'][29];
$length = $_POST['length'][29];
$job_number = $_POST['job_number'][29];
$description = $_POST['description'][29];
$repeating_part = $_POST['repeating_part'][29];
  

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category,   
          process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2  WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $part_po_number = $row['po_number'];
  $exp_date = $row['q_exp_date'];
  $work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $finish = $row['finish'];
  $shipto_part_seqno = $row['shipto_address_seqno'];
  
  if (!empty($shipto_part_seqno)) {
    $def_shipto = $shipto_part_seqno;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';
    $shipto_adr_seqno = $def_shipto;

    $sql = "update SALESORDER_HEADER set shipto_adr_type = ?, shipto_name = ?, shipto_address_1 = ?, shipto_address_2 = ?, shipto_city = ?, shipto_state = ?, shipto_zip = ?, shipto_comments = ?, shipto_adr_seqno = ? where order_id = ?";

    $params = array($shipto_adr_type, $shipto_customer_name, $shipto_address1, $shipto_address2, $shipto_city, $shipto_state, $shipto_zip, $shipto_comments, $shipto_adr_seqno, $order_id);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}
}


  if (empty($ponum)) {
    $ponum = $default_po;
  }

  $sql = "select PROCESS_PART.pp_part_id_comp, PROCESS_PART.process_id, PROCESS_PART.process_rev, PROCESS_PART.pp_part_id, PROCESS_PART.pp_part_name, PROCESS_PART.pp_part_descript, PROCESS_PART.picture_id, PROCESS_PART.pp_part_weight, process_part.request_days, process_part.price, process_part.price_code, process_part.min_value, seqno, process_part.quote_id, process_part.part_specifications, lbs_per_ld, qty_per_ld, containers_per_ld, sq_in_per_ld, material, dimension1, dimension2, dimension3, dimension4, dimension5, dim2_string, thickness from PROCESS_PART WHERE (seqno = ?)";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $part_id_comp = $row['pp_part_id_comp'];
  $process_id = $row['process_id'];
  $process_rev = $row['process_rev'];
  $part_id = $row['pp_part_id'];
  $part_name = $row['pp_part_name'];
  $part_descript = $row['pp_part_descript'];
  $picture_id = $row['picture_id'];
  $part_weight = $row['pp_part_weight'];
  $request_days = $row['request_days'];
  $price = $row['price'];
  $price_code = $row['price_code'];
  $min_value = $row['min_value'];
  $seqno2 = $row['seqno'];
  $quote_id = 0;
  $part_specifications = $row['part_specifications'];
  $lbs_per_ld = $row['lbs_per_ld'];
  $qty_per_ld = $row['qty_per_ld'];
  $containers_per_ld = $row['containers_per_ld'];
  $sq_in_per_ld = $row['sq_in_per_ld'];
  $material = $row['material'];
  $dimension1 = $row['dimension1'];
  $dimension2 = $row['dimension2'];
  $dimension3 = $row['dimension3'];
  $dimension4 = $row['dimension4'];
  $dimension5 = $row['dimension5'];
  $dim2_string = $row['dim2_string'];
  $thickness = $row['thickness'];
  $part_total_weight = 0;

  if ($lbs_per_ld === null) {
    $lbs_per_ld = 0;
  }

  if ($qty_per_ld === null) {
    $qty_per_ld = 0;
  }

  if ($containers_per_ld === null) {
    $containers_per_ld = 0;
  }

  if (empty($process_id)) {
    
  $process_match = "N";

  $sql = "select count(*) as count1 from process_part_process_price where part_seqno = ?";

  $params = array($seqno);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);

  $count1 = $row['count1'];

  if ($count1 === null) {
    $count1 = 0;
  }

  if ($count1 === 0) {

    $sql = "select count(*) as count2 from process_part_process where part_seqno = ?";

    $params = array($seqno);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);

    $count2 = $row['count2'];

    if ($count2 === null) {
      $count2 = 0;
    }

    if ($count2 > 0) {
      $process_match = "Y";
    }
  }
}
else {
  $process_match = "Y";
}

  $sql = "select PROCESS_PART_2.on_hold, PROCESS_PART_2.po_number, process_part_2.q_exp_date, process_part_2.q_work_rec, process_part_2.outgoing_part_id, process_part_2.part_type, process_part_2.part_category, process_part_2.shipto_address_seqno, process_part_2.finish from PROCESS_PART_2 WHERE PROCESS_PART_2.seqno = ?";

  $params = array($seqno);
  
  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

  $row = sqlsrv_fetch_array($result);
  $on_hold = $row['on_hold'];
  $po_number = $row['po_number'];
  $q_exp_date = $row['q_exp_date'];
  $q_work_rec = $row['q_work_rec'];
  $outgoing_part_id = $row['outgoing_part_id'];
  $part_type = $row['part_type'];
  $part_category = $row['part_category'];
  $shipto_address_seqno = $row['shipto_address_seqno'];
  $finish = $row['finish'];
  $freight_bill_id = '';
  $feright_charge = '0';
  $packing_list_num = '';
  $customer_job_num = '';
  $other_cust_num_1 = '';
  $other_cust_num_2 = '';
  $order_contact = '';
  $material_trade_name = '';
  $process_code = '';
  $from_order_id = 0;
  $duped_header = '';
  $total_containers = 0;
  $total_move_tickets = 1;
  $picture_id_num = 0;
  $picture_file = '';
  $order_comments = '';
  $process_dupe = 'Y';
  $current_area = '';
  $cod_dollars = 0;
  $total_dollars = 0;
  $price_ok = 'N';
  $quote_seqno = 0;
  $prepriced = 'N';
  $kanban_yn = 'N';
  $aircraft_num = '';
  $unit_number = '';
  $reference_number = '';
  $finish_ins = '';
  $tracking_num = '';
  $tc_type = 'V';

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 30;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) 
    VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_id_comp, $part_id, $process_id, $process_rev, $process_match, $add_part_to_process, $job_number, $description, $act_part_qty, $quantity, $part_weight, $part_weight, $part_weight, $act_part_tot_wt, $part_total_weight, $part_total_weight, $act_part_qty, $picture_id, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $type, $size2, $length, $thick, $per, $material, $sq_inches, $cu_inches, $size, $material, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $lbs_per_ld, $qty_per_ld, $containers_per_ld, $seqno2, $sq_in_per_ld, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $outgoing_part_id, $part_type, $part_category, $billing_quote_id, $billing_quote_price_seqno, $part_specifications, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

 }

 elseif (empty($_POST['seqno'][29]) & !empty($_POST['quantity'][29])) {
  
$quantity = $_POST['quantity'][29];
$part_number = $_POST['part_number'][29];
$seqno = $_POST['seqno'][29];
$size2 = $_POST['size'][29];
$thick = $_POST['thick'][29];
$length = $_POST['length'][29];
$job_number = $_POST['job_number'][29];
$description = $_POST['description'][29];
$repeating_part = $_POST['repeating_part'][29];

  
  
  $part_number_compress = str_replace(' ', '', $part_number);


  if (!empty($recv_from)) {
    
    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($recv_from);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $recv_customer_name = $row['company_name'];
    $address1 = $row['address_1'];
    $address2 = $row['address_2'];
    $city = $row['city'];
    $state = $row['state'];
    $zip = $row['zip_code'];
    $recv_from_comments = $row['comments'];
    $recv_adr_type = 'R';
    $recv_adr_seqno = $recv_from;
  }

  if (!empty($def_shipto)) {

    $sql = "select ADDRESS_CONTACT.company_name, ADDRESS_CONTACT.address_1, ADDRESS_CONTACT.address_2, ADDRESS_CONTACT.city, ADDRESS_CONTACT.state, ADDRESS_CONTACT.zip_code, ADDRESS_CONTACT.comments from ADDRESS_CONTACT WHERE (ADDRESS_CONTACT.record_type = 'A') AND (ADDRESS_CONTACT.ac_seqno = ?)";

    $params = array($def_shipto);

    $result = sqlsrv_query($conn, $sql, $params);

        if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

    $row = sqlsrv_fetch_array($result);
    $shipto_customer_name = $row['company_name'];
    $shipto_address1 = $row['address_1'];
    $shipto_address2 = $row['address_2'];
    $shipto_city = $row['city'];
    $shipto_state = $row['state'];
    $shipto_zip = $row['zip_code'];
    $shipto_comments = $row['comments'];
    $shipto_adr_type = 'S';

    if (empty($shipto_adr_seqno)) {

    $shipto_adr_seqno = $def_shipto;
  }
}

  if (empty($ponum)) {
    $ponum = $default_po;
  }

  if (empty($recv_customer_name)) {
    $recv_customer_name = $customer_name;
  }

  $load_id = 1;
  $part_seqno_1 = 30;
  $add_part_to_process = 'N';
  $act_part_qty = 0;
  $act_part_tot_wt = 0;
  $part_comment = '';
  $part_condition = '';
  $shipped_qty = 0;
  $shipped_wt = 0;
  $shipped_now_qty = 0;
  $shipped_now_wt = 0;
  $type = '';
  $per = '';
  $sq_inches = 0;
  $cu_inches = 0;
  $size = 0;
  $process_code = '';
  $Inspection_code = '';
  $scale = '';
  $min_value_2 = 0;
  $max_value = 0;
  $value = 0;
  $plating_type = '';
  $rack_id = '';
  $price_per = 'N';
  $price = 0;
  $price_min = 0;
  $price_setup = 0;
  $sq_feet = 0;
  $price_code_2 = '';
  $total_price = 0;
  $process_method = '';
  $price_method = '';
  $surface_req = 0;
  $thickness = 0;
  $equip = 0;
  $certify = '';
  $cu_in_per_ld = 0;
  $shipped_status = '';
  $picture_frame_no = 0;
  $mask_inst = '';
  $dimension5_2 = 0;
  $billing_quote_id = 0;
  $billing_quote_price_seqno = 0;
  $no_data = '';
  $one = 1;
  $no = 'N';
  $zero = 0;


  $sql = "INSERT INTO SALESORDER_PART ( order_id, load_id, part_seqno, part_id_compressed, part_id, process_id, revision_no, process_match, add_part_to_process, part_name, part_description, act_part_qty, cp_part_qty, act_part_each_wt, cp_part_each_wt, proc_part_each_wt, act_part_tot_wt, cp_part_tot_wt, part_total_weight, part_total_qty, picture_id, part_comment, part_condition, shipped_qty, shipped_wt, shipped_now_qty, shipped_now_wt, type, type_condition, dimension1, dimension2, dimension3, per, type_category, sq_inches, cu_inches, size, material, process_code, Inspection_code, scale, min_value, max_value, value, plating_type, rack_id, price_per, price, price_min, price_setup, sq_feet, price_code, total_price, process_method, price_method, surface_req, thickness, equip, certify, lbs_per_ld, qty_per_ld, containers_per_ld, seqno1, sq_in_per_ld, cu_in_per_ld, shipped_status, picture_frame_no, mask_inst, dimension5, dim2_string, outgoing_part_id, part_type, part_category, billing_quote_id, billing_quote_price_seqno, part_specifications, mask_part ) VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($order_id, $load_id, $part_seqno_1, $part_number_compress, $part_number, $no_data, $one, $no, $no, $job_number, $description, $act_part_qty, $quantity, $zero, $zero, $zero, $act_part_tot_wt, $zero, $zero, $quantity, $zero, $part_comment, $part_condition, $shipped_qty, $shipped_wt, $shipped_now_qty, $shipped_now_wt, $type, $no_data, $size2, $length, $thick, $per, $no_data, $zero, $zero, $zero, $no_data, $process_code, $Inspection_code, $scale, $min_value_2, $max_value, $value, $plating_type, $rack_id, $price_per, $price, $price_min, $price_setup, $sq_feet, $price_code_2, $total_price, $process_method, $price_method, $surface_req, $thickness, $equip, $certify, $zero, $zero, $zero, $zero, $zero, $cu_in_per_ld, $shipped_status, $picture_frame_no, $mask_inst, $dimension5_2, $length, $no_data, $no_data, $no_data, $billing_quote_id, $billing_quote_price_seqno, $no_data, $repeating_part);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

 }

 if (!empty($process) or !empty($material_type) or !empty($hardness_range) or !empty($hardness_scale) or !empty($case_depth) or $straighten === "Y" or $draw_shank === "Yes" or $draw_shank === "Both Ends" or !empty($special_process) or !empty($special_instructions)) {

  $zero = 0;

   $sql = "INSERT INTO VN_PROCESS_INFO ( tc_number, order_id, process_id, material, hardness, scale, case_depth, minimum, maximum, straighten, straighten_max, draw_shank, draw_shank_hardness, draw_shank_scale, length_a, length_b, special_process, special_instructions ) VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

  $params = array($tc_number, $zero, $process, $material_type, $hardness_range, $hardness_scale, $case_depth, $minimum, $maximum, $straighten, $s_maximum, $draw_shank, $draw_hrange, $draw_hscale, $draw_lengtha, $draw_lengthb, $special_process, $special_instructions);

  $result = sqlsrv_query($conn, $sql, $params);

      if (!$result) { 
 $errors = sqlsrv_errors();
  foreach( $errors as $error ) {
   $_SESSION['sql_error_code'] = $error['message'];
  }
 $_SESSION['sql_error'] = "error";
 header("Location: /../pages/new-order-entry");
 die();
}

 }

   $_SESSION['success'] = "success";
    header("Location: /../pages/new-order-entry");
    die(); ?>