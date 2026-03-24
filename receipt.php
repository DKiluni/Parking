<?php
require('fpdf/fpdf.php');
include_once 'db/connect.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    die("Invalid ID");
}

try {
    $select = $pdo->prepare("SELECT * FROM report WHERE id = :id");
    $select->bindParam(':id', $id, PDO::PARAM_INT);
    $select->execute();

    $row = $select->fetch(PDO::FETCH_OBJ);
    if (!$row) {
        die("Record not found.");
    }

    $pdf = new FPDF('P', 'mm', array(180, 180));
    $pdf->AddPage();

	
    $pdf->SetFont('Times', 'B', 16);
    $pdf->Cell(180, 10, 'Strathmore University Parking Receipt', 0, 1, 'C');

    $pdf->Line(10, 18, 170, 18);
    $pdf->Line(10, 19, 170, 19);

	$pdf->SetFont('Times', 'B', 10);
	$pdf->Cell(190, 3, 'CONTACT US', 0, 1, 'C');
    $pdf->SetFont('Times', '', 8);
    $pdf->Cell(190, 4, 'Madaraka Estate Ole Sangale Road', 0, 1, 'C');
    $pdf->Cell(190, 4, 'PO Box 59857, 00200 City Square Nairobi, Kenya', 0, 1, 'C');
    $pdf->Cell(190, 4, 'Phone (+254) (0)703-034000 (+254) (0)703-034200 (+254) (0)703-034300', 0, 1, 'C');
    $pdf->Cell(190, 4, 'E-mail parking@strathmore.edu', 0, 1, 'C');

    $pdf->Line(10, 40, 170, 40);
    $pdf->Line(10, 41, 170, 41);

    $pdf->SetY(41);
    $pdf->SetFont('Times', 'B', 10);
    $pdf->Cell(150, 6, 'PARKING DETAILS', 0, 1, 'C');

    $pdf->SetFont('Times', '', 9);
    $pdf->Cell(90, 4, 'Was Served by :', 0, 0, 'C');
    $pdf->SetFont('Times', '', 9);
    $pdf->Cell(30, 4, $row->served_by, 0, 1, 'C');

    $pdf->SetFont('Times', '', 9);
    $pdf->Cell(90, 4, 'Parking Date :', 0, 0, 'C');
    $pdf->SetFont('Times', '', 9);
    $pdf->Cell(30, 4, $row->date, 0, 1, 'C');

    $pdf->SetFont('Times', '', 9);
    $pdf->Cell(90, 4, 'Vehicle Time in :', 0, 0, 'C');
    $pdf->SetFont('Times', '', 9);
    $pdf->Cell(30, 4, $row->time_in, 0, 1, 'C');
	
	$pdf->SetFont('Times', '', 9);
    $pdf->Cell(90, 4, 'Vehicle Time out :', 0, 0, 'C');
    $pdf->SetFont('Times', '', 9);
    $pdf->Cell(30, 4, $row->time_out, 0, 1, 'C');

    $pdf->SetY(70);
    $pdf->SetX(4);
    $pdf->SetFont('Times', 'B', 10);
    $pdf->Cell(29, 8, 'Registration Plate', 1, 0, 'C');
    $pdf->Cell(25, 8, 'Brand', 1, 0, 'C');
    $pdf->Cell(15, 8, 'Model', 1, 0, 'C');
    $pdf->Cell(15, 8, 'Colour', 1, 0, 'C');
    $pdf->Cell(17, 8, 'Owner', 1, 0, 'C');
    $pdf->Cell(20, 8, 'Contact', 1, 0, 'C');
    $pdf->Cell(15, 8, 'Gender', 1, 0, 'C');
	$pdf->Cell(15, 8, 'Role', 1, 0, 'C');
	$pdf->Cell(20, 8, 'Slot Number', 1, 1, 'C');

    $select = $pdo->prepare("SELECT * FROM report WHERE id = :id");
    $select->bindParam(':id', $id, PDO::PARAM_INT);
    $select->execute();
    while ($item = $select->fetch(PDO::FETCH_OBJ)) {
        $pdf->SetX(4);
        $pdf->SetFont('Times', '', 10);
        $pdf->Cell(29, 5, $item->registration_plate, 1, 0, 'C');
        $pdf->Cell(25, 5, $item->brand, 1, 0, 'C');
        $pdf->Cell(15, 5, $item->model, 1, 0, 'C');
        $pdf->Cell(15, 5, $item->colour, 1, 0, 'C');
        $pdf->Cell(17, 5, $item->owner, 1, 0, 'C');
        $pdf->Cell(20, 5, $item->contact, 1, 0, 'C');
        $pdf->Cell(15, 5, $item->gender, 1, 0, 'C');
		$pdf->Cell(15, 5, $item->roles, 1, 0, 'C');
		$pdf->Cell(20, 5, $item->slot_number, 1, 1, 'C');
        }
$pdf->Image('img/logo.png', 10, 10, 40);

    $pdf->Output();

} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>
