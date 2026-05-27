<?php

session_start();

$tc_number = $_SESSION['tc_number'];

require_once __DIR__ . '/../../src/handler/customer_settings.php';

  if( $conn === false ) {
      die();
    header("Location: login");
}

$sql = "select po_number, certs_req, container_id, container_number from SALESORDER_HEADER, SALESORDER_CONTAINER where SALESORDER_HEADER.order_id = ? and SALESORDER_HEADER.order_id = SALESORDER_CONTAINER.order_id and order_type = 'V'";

 $params = array($tc_number);

 $result = sqlsrv_query($conn, $sql, $params);

 $row = sqlsrv_fetch_array ($result);

 $ponum = trim($row['po_number']);
 $cert = $row['certs_req'];
 $container = $row['container_id'];
 $con_number = $row['container_number'];

 if ($cert === 'Y') {
     $cert = 'Yes';
 }
 elseif ($cert === 'N') {
     $cert = 'No';
 }

 $sql = "select tc_number, order_id, process_id, material, hardness, scale, case_depth, minimum, maximum, straighten, straighten_max, draw_shank, draw_shank_hardness, draw_shank_scale, length_a, length_b, special_process, special_instructions from VN_PROCESS_INFO where tc_number = ?";

 $params = array($tc_number);

 $result = sqlsrv_query($conn, $sql, $params);

 $row = sqlsrv_fetch_array ($result);

if (isset($row['process_id']) or isset($row['material']) or isset($row['hardness']) or isset($row['scale']) or isset($row['case_depth']) or isset($row['straighten']) or isset($row['draw_shank']) or isset($row['special_process']) or isset($row['special_instructions'])) {

 $process_id = trim($row['process_id']);
 $material = trim($row['material']);
 $hardness = trim($row['hardness']);
 $scale = trim($row['scale']);
 $case_depth = trim($row['case_depth']);
 $minimum = trim($row['minimum']);
 $maximum = trim($row['maximum']);
 $straighten = trim($row['straighten']);
 $straighten_max = trim($row['straighten_max']);
 $draw_shank = trim($row['draw_shank']);
 $draw_shank_hardness = trim($row['draw_shank_hardness']);
 $draw_shank_scale = trim($row['draw_shank_scale']);
 $length_a = trim($row['length_a']);
 $length_b = trim($row['length_b']);
 $special_process = trim($row['special_process']);
 $special_instructions = trim($row['special_instructions']);

 if ($straighten === 'N') {
        $straighten = 'No';
    }
 elseif($straighten === 'Y') {
           $straighten = 'Yes';
    }
   } 
                                                             

 $sql = "select cp_part_qty, part_id, dimension1, dimension3, dim2_string, seqno1, part_name, part_description, mask_part from SALESORDER_PART where SALESORDER_PART.order_id = ?";

 $params = array($tc_number);

 $result = sqlsrv_query($conn, $sql, $params);

$rows = [];

while ($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)) {
    $rows[] = $row;
}

$quantity = [];
$part_number = [];
$size = [];
$thick = [];
$length = [];
$job_number = [];
$description = [];
$repeating_part = [];
$verified = [];

for ($i = 0; $i < count($rows); $i++) {
    $quantity[$i] = trim($rows[$i]['cp_part_qty']);
    $part_number[$i] = trim($rows[$i]['part_id']);
    $size[$i] = trim($rows[$i]['dimension1']);
    $thick[$i] = trim($rows[$i]['dimension3']);
    $length[$i] = trim($rows[$i]['dim2_string']);
    $job_number[$i] = trim($rows[$i]['part_name']);
    $description[$i] = trim($rows[$i]['part_description']);
    $repeating_part[$i] = trim($rows[$i]['mask_part']);

    if ($repeating_part[$i] === "N") {
        $repeating_part[$i] = "No";
    } elseif ($repeating_part[$i] === "Y") {
        $repeating_part[$i] = "Yes";
    }

    $verified[$i] = $rows[$i]['seqno1'];

    if (empty($verified[$i])) {
        $verified[$i] = 'No';
    } elseif (!empty($verified[$i])) {
        $verified[$i] = 'Yes';
    }
}

 $CID = $_SESSION['Customer_ID'];

 $sql = "SELECT CUSTOMER.cu_name, CUSTOMER.cu_address_1, CUSTOMER.cu_address_2, CUSTOMER.cu_city, CUSTOMER.cu_zip, CUSTOMER.cu_state, CUSTOMER.cu_phone_no, SALESORDER_HEADER.entry_date, SALESORDER_HEADER.tc_number, SALESORDER_HEADER.order_notes, SALESORDER_HEADER.po_number, SALESORDER_HEADER.certs_req, SALESORDER_CONTAINER.container_id, SALESORDER_CONTAINER.cont_qty, PLANT.pl_name, PLANT.pl_address_1, PLANT.pl_address_2, PLANT.pl_city, PLANT.pl_state, PLANT.pl_zip, PLANT.pl_phone, PLANT.pl_fax,  SALESORDER_CONTAINER.container_number FROM SALESORDER_HEADER LEFT OUTER JOIN SALESORDER_CONTAINER ON SALESORDER_HEADER.tc_number = SALESORDER_CONTAINER.order_id, CUSTOMER, PLANT WHERE ( CUSTOMER.customer_id = SALESORDER_HEADER.customer_id ) and ( CUSTOMER.plant_id = PLANT.plant_id ) and ( ( SALESORDER_HEADER.tc_number = ? ) AND ( SALESORDER_CONTAINER.part_seqno = 1 ) )";

 $params = array($tc_number);

 $result = sqlsrv_query($conn, $sql, $params);

 $row = sqlsrv_fetch_array ($result);

 $cust_name = $row['cu_name'];
 $cust_address_1 = $row['cu_address_1'];
 $cust_address_2 = $row['cu_address_2'];
 $cust_city = $row['cu_city'];
 $cust_zip = $row['cu_zip'];
 $cust_state = $row['cu_state'];
 $cust_phone = $row['cu_phone_no'];

 $plant_name = $row['pl_name'];
 $plant_address_1 = $row['pl_address_1'];
 $plant_address_2 = $row['pl_address_2'];
 $plant_city = $row['pl_city'];
 $plant_zip = $row['pl_zip'];
 $plant_state = $row['pl_state'];
 $plant_phone = $row['pl_phone'];
 $plant_fax = $row['pl_fax'];

 $plant_address_1_2_array = array($plant_address_1, " ", $plant_address_2);
 $plant_address_1_2 = implode($plant_address_1_2_array);

 $plant_address_3_array = array($plant_city, " ", $plant_zip, $plant_state);
 $plant_address_3 = implode($plant_address_3_array);

 $phone_fax_array = array("Phone: ", $plant_phone, " Fax: ", $plant_fax);
 $phone_fax = implode($phone_fax_array);

 $cust_address_1_2_array = array($cust_address_1, " ", $cust_address_2);
 $cust_address_1_2 = implode($cust_address_1_2_array);

 $cust_address_3_array = array($cust_city, " ", $cust_zip, $cust_state);
 $cust_address_3 = implode($cust_address_3_array);

 $date = date("m/d/y");


    require_once __DIR__ . '/../../src/fpdf185/fpdf.php';

    class PDF extends FPDF
{
// Page header
function Header()
{
      if ($this->page == 1)
          {
    global $plant_name;
    global $plant_address_1_2;
    global $plant_address_3;
    global $phone_fax;
    global $cust_name;
    global $cust_address_1_2;
    global $cust_address_3;
    global $cust_phone;
    global $date;
    global $tc_number;
    // Arial bold 15
    $this->SetFont('Arial','B',20);
    // Move to the right
    $this->Cell(50);
    // Title
    $this->Cell(80,10,$plant_name,0,'C');
    $this->SetFont('Arial','',15);
    $this->Cell(80,5,$plant_address_1_2,0,'C');
    $this->Cell(80,5,$plant_address_3,0,'C');
    $this->SetFont('Arial','',10);
    $this->Cell(80,5,$phone_fax,0,'C');
    $this->SetFont('Arial','B',15);
    $this->Cell(-50);
    $this->Ln(7);
    $this->Cell(80,7,$cust_name,0,0,'L');
    $this->SetFont('Arial','',10);
    $this->Cell(-80);
    $this->Cell(80,20,$cust_address_1_2,0,0,'L');
    $this->Cell(-80);
    $this->Cell(80,30,$cust_address_3,0,0,'L');
    $this->Cell(-30);
    $this->Cell(80,20,'Phone: '.$cust_phone.'',0,0,'L');
    $this->Cell(-37);
    $this->Cell(80,20,'Date: '.$date.'',0,0,'L');
    $this->SetFont('Arial','B',15);
    $this->Cell(-35);
    $this->Cell(80,7,'TC Number: '.$tc_number.'',0,0,'L');
    // Line break
    $this->Ln(20);
}
}

// Page footer
function Footer()
{
    // Position at 1.5 cm from bottom
    $this->SetY(-15);
    // Arial italic 8
    $this->SetFont('Arial','I',8);
    // Page number
    $this->Cell(0,10,'Page '.$this->PageNo().'/{nb}',0,0,'C');
}
}

// Instanciation of inherited class
if (isset($process_id) or isset($material) or isset($hardness) or isset($scale) or isset($case_depth) or (isset($straighten) and $straighten === 'Yes') or (isset($draw_shank) and $draw_shank != 'No') or isset($special_process) or isset($special_instructions)) {
$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Times','B',15);
$pdf->Cell(0,10,'Heat Treat Process Requirements',0,1);
$pdf->SetFont('Times','',12);
$pdf->Cell(0,5,'All Non-Verified Parts will use the Information Below',0,1);
$pdf->SetFont('Times','',12);
$pdf->Cell(0,8,'Process: '.$process_id.'','T,L,R',1,1);
$pdf->Cell(0,8,'Material Type: '.$material.'','L,R',1,'L');
$pdf->Cell(0,-8,'Hardness Range: '.$hardness.'','L,R',1,'C');
$pdf->Cell(0,8,'Hardness Scale: '.$scale.'','L,R',1,'R');
$pdf->Cell(0,8,'Case Depth: '.$case_depth.'','L,R',1,'L');
$pdf->Cell(0,-8,'Minimum: '.$minimum.'','L,R',1,'C');
$pdf->Cell(0,8,'Maximum: '.$maximum.'','L,R',1,'R');
$pdf->Cell(0,8,'Straighten: '.$straighten.'','L,R',1,'L');
$pdf->Cell(0,-8,'Maximum: '.$straighten_max.'','L,R',1,'C');
$pdf->Cell(0,8,'','L,R',1,'R');
$pdf->Cell(0,8,'Draw Shank: '.$draw_shank.'','L,R',1,'L');
$pdf->Cell(0,-8,'Hardness Range: '.$draw_shank_hardness.'','L,R',1,'C');
$pdf->Cell(0,8,'Hardness Scale: '.$draw_shank_scale.'','L,R',1,'R');
$pdf->Cell(0,2,'Length A: '.$length_a.'','L,R',1,'C');
$pdf->Cell(0,-2,'Length B: '.$length_b.'','L,R',1,'R');
$pdf->Cell(0,8,'','L,R',1,'R');
$pdf->Cell(0,5,'Special Process: '.$special_process.'','B,L,R',1,1);
$pdf->SetFont('Times','B',15);
$pdf->Cell(0,10,'Special Instructions',0,1);
$pdf->SetFont('Times','',12);
$pdf->MultiCell(0,8, ''.$special_instructions.'','T,B,L,R',0,0);
$pdf->SetFont('Times','B',15);
$pdf->Cell(0,10,'Order Requirements',0,1);
$pdf->SetFont('Times','',12);
$pdf->Cell(0,10,'PO Number:  '.$ponum.'        Cert: '.$cert.'        Container: '.$container.'        Number of Containers: '.$con_number.'',1,1);
$pdf->SetFont('Times','B',15);
$pdf->Cell(0,10,'Part Requirements',0,1);
for ($i = 0; $i <= 1; $i++) {
    if (isset($quantity[$i]) && !empty($quantity[$i])) {
        $pdf->SetFont('Times','',12);
        $pdf->Cell(0,7,'Quantity:  '.$quantity[$i].'        Part Number: '.$part_number[$i].'        Size: '.$size[$i].'        Thick: '.$thick[$i].'        Length: '.$length[$i],'T,L,R',1,1);
        $pdf->Cell(0,7,'Job Number: '.$job_number[$i].'        Repeating Part: '.$repeating_part[$i].'        Verified: '.$verified[$i],'L,R',1,1);
        $pdf->Cell(0,7,'Description: '.$description[$i],'B,L,R',1,1);
        $pdf->Ln();
    }
}
if (isset($quantity[3]) && !empty($quantity[3])) {
    $pdf->AddPage();
}

for ($i = 2; $i <= 10; $i++) {
    if (isset($quantity[$i]) && !empty($quantity[$i])) {
        $pdf->SetFont('Times','',12);
        $pdf->Cell(0,7,'Quantity:  '.$quantity[$i].'        Part Number: '.$part_number[$i].'        Size: '.$size[$i].'        Thick: '.$thick[$i].'        Length: '.$length[$i],'T,L,R',1,1);
        $pdf->Cell(0,7,'Job Number: '.$job_number[$i].'        Repeating Part: '.$repeating_part[$i].'        Verified: '.$verified[$i],'L,R',1,1);
        $pdf->Cell(0,7,'Description: '.$description[$i],'B,L,R',1,1);
        $pdf->Ln();
    }
}
if (isset($quantity[12]) && !empty($quantity[13])) {
    $pdf->AddPage();
}
for ($i = 11; $i <= 19; $i++) {
    if (isset($quantity[$i]) && !empty($quantity[$i])) {
        $pdf->SetFont('Times','',12);
        $pdf->Cell(0,7,'Quantity:  '.$quantity[$i].'        Part Number: '.$part_number[$i].'        Size: '.$size[$i].'        Thick: '.$thick[$i].'        Length: '.$length[$i],'T,L,R',1,1);
        $pdf->Cell(0,7,'Job Number: '.$job_number[$i].'        Repeating Part: '.$repeating_part[$i].'        Verified: '.$verified[$i],'L,R',1,1);
        $pdf->Cell(0,7,'Description: '.$description[$i],'B,L,R',1,1);
        $pdf->Ln();
    }
}

if (isset($quantity[21]) && !empty($quantity[21])) {
    $pdf->AddPage();
}
for ($i = 20; $i <= 28; $i++) {
    if (isset($quantity[$i]) && !empty($quantity[$i])) {
        $pdf->SetFont('Times','',12);
        $pdf->Cell(0,7,'Quantity:  '.$quantity[$i].'        Part Number: '.$part_number[$i].'        Size: '.$size[$i].'        Thick: '.$thick[$i].'        Length: '.$length[$i],'T,L,R',1,1);
        $pdf->Cell(0,7,'Job Number: '.$job_number[$i].'        Repeating Part: '.$repeating_part[$i].'        Verified: '.$verified[$i],'L,R',1,1);
        $pdf->Cell(0,7,'Description: '.$description[$i],'B,L,R',1,1);
        $pdf->Ln();
  }
 }

if (isset($quantity[29]) && !empty($quantity[29])) {
    $pdf->AddPage();
}
for ($i = 29; $i <= 29; $i++) {
    if (isset($quantity[$i]) && !empty($quantity[$i])) {
        $pdf->SetFont('Times','',12);
        $pdf->Cell(0,7,'Quantity:  '.$quantity[$i].'        Part Number: '.$part_number[$i].'        Size: '.$size[$i].'        Thick: '.$thick[$i].'        Length: '.$length[$i],'T,L,R',1,1);
        $pdf->Cell(0,7,'Job Number: '.$job_number[$i].'        Repeating Part: '.$repeating_part[$i].'        Verified: '.$verified[$i],'L,R',1,1);
        $pdf->Cell(0,7,'Description: '.$description[$i],'B,L,R',1,1);
        $pdf->Ln();
  }
 }
}
else {
$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Times','B',15);
$pdf->Cell(0,10,'Order Requirements',0,1);
$pdf->SetFont('Times','',12);
$pdf->Cell(0,10,'PO Number:  '.$ponum.'        Cert: '.$cert.'        Container: '.$container.'        Number of Containers: '.$con_number.'',1,1);
$pdf->SetFont('Times','B',15);
$pdf->Cell(0,10,'Part Requirements',0,1);  
    for ($i = 0; $i <= 5; $i++) {
    if (isset($quantity[$i]) && !empty($quantity[$i])) {
        $pdf->SetFont('Times','',12);
        $pdf->Cell(0,7,'Quantity:  '.$quantity[$i].'        Part Number: '.$part_number[$i].'        Size: '.$size[$i].'        Thick: '.$thick[$i].'        Length: '.$length[$i],'T,L,R',1,1);
        $pdf->Cell(0,7,'Job Number: '.$job_number[$i].'        Repeating Part: '.$repeating_part[$i].'        Verified: '.$verified[$i],'L,R',1,1);
        $pdf->Cell(0,7,'Description: '.$description[$i],'B,L,R',1,1);
        $pdf->Ln();
    }
}
if (isset($quantity[7]) && !empty($quantity[7])) {
    $pdf->AddPage();
}

for ($i = 6; $i <= 14; $i++) {
    if (isset($quantity[$i]) && !empty($quantity[$i])) {
        $pdf->SetFont('Times','',12);
        $pdf->Cell(0,7,'Quantity:  '.$quantity[$i].'        Part Number: '.$part_number[$i].'        Size: '.$size[$i].'        Thick: '.$thick[$i].'        Length: '.$length[$i],'T,L,R',1,1);
        $pdf->Cell(0,7,'Job Number: '.$job_number[$i].'        Repeating Part: '.$repeating_part[$i].'        Verified: '.$verified[$i],'L,R',1,1);
        $pdf->Cell(0,7,'Description: '.$description[$i],'B,L,R',1,1);
        $pdf->Ln();
    }
}
if (isset($quantity[16]) && !empty($quantity[16])) {
    $pdf->AddPage();
}
for ($i = 15; $i <= 23; $i++) {
    if (isset($quantity[$i]) && !empty($quantity[$i])) {
        $pdf->SetFont('Times','',12);
        $pdf->Cell(0,7,'Quantity:  '.$quantity[$i].'        Part Number: '.$part_number[$i].'        Size: '.$size[$i].'        Thick: '.$thick[$i].'        Length: '.$length[$i],'T,L,R',1,1);
        $pdf->Cell(0,7,'Job Number: '.$job_number[$i].'        Repeating Part: '.$repeating_part[$i].'        Verified: '.$verified[$i],'L,R',1,1);
        $pdf->Cell(0,7,'Description: '.$description[$i],'B,L,R',1,1);
        $pdf->Ln();
    }
}

if (isset($quantity[25]) && !empty($quantity[25])) {
    $pdf->AddPage();
}
for ($i = 24; $i <= 29; $i++) {
    if (isset($quantity[$i]) && !empty($quantity[$i])) {
        $pdf->SetFont('Times','',12);
        $pdf->Cell(0,7,'Quantity:  '.$quantity[$i].'        Part Number: '.$part_number[$i].'        Size: '.$size[$i].'        Thick: '.$thick[$i].'        Length: '.$length[$i],'T,L,R',1,1);
        $pdf->Cell(0,7,'Job Number: '.$job_number[$i].'        Repeating Part: '.$repeating_part[$i].'        Verified: '.$verified[$i],'L,R',1,1);
        $pdf->Cell(0,7,'Description: '.$description[$i],'B,L,R',1,1);
        $pdf->Ln();
  }
 }
}

$pdf->Output('I', 'Packing Slip.pdf');

?>