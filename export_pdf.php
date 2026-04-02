<?php
include 'includes/db.php';
require 'fpdf/fpdf.php';

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);
$pdf->cell(190,10,'Inventory Report',0,'C');
$pdf->Ln(10);

$pdf->setFont('Arial','B',12);
$pdf->Cell(40,10,'Product Name',1,);
$pdf->cell(40,10,'Category',1);
$pdf->cell(30,10,'Price',1);
$pdf->cell(30,10,'Quantity',1);
$pdf->cell(50,10,'Date Added',1);

$pdf->Ln();

$sql = "SELECT products.*, categories.name AS category
 FROM products
  LEFT JOIN categories
   ON products.category_id = categories.id";

   $result = $conn->query($sql);

   $pdf->SetFont("Arial","",12);

   while($row = $result->fetch_assoc()) {
    $pdf->Cell(40,10,$row['product_name'],1);
    $pdf->cell(40,10,$row['category'],1);
    $pdf->cell(30,10,$row['price'],1);
    $pdf->cell(30,10,$row['quantity'],1);
    $pdf->cell(50,10,$row['created_at'],1);
    $pdf->Ln();
   }

   $pdf->Output();
?>