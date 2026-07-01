<?php
require_once __DIR__.'/../config/db.php';
require_once __DIR__.'/../includes/functions.php';
require_once __DIR__.'/../fpdf.php';
$id = (int)($_GET['id'] ?? 0);
$o = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM orders WHERE id=$id"));
if(!$o){ die('Order not found'); }
$items = mysqli_query($conn,"SELECT oi.*, p.name FROM order_items oi LEFT JOIN products p ON p.id=oi.product_id WHERE oi.order_id=$id");

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','',14);
$pdf->Cell(0,10,"Invoice #$id"); $pdf->Ln(10);
$pdf->Cell(0,10,"Customer: {$o['customer_name']}"); $pdf->Ln(8);
$pdf->Cell(0,10,"Email: {$o['customer_email']}"); $pdf->Ln(8);
$pdf->Cell(0,10,"Address: {$o['address']}, {$o['city']} {$o['pincode']}"); $pdf->Ln(10);
$pdf->Cell(0,10,"Items:"); $pdf->Ln(8);
$gt = 0;
while($it=mysqli_fetch_assoc($items)){
  $line = $it['name']." x ".$it['qty']." @ ₹".$it['price'];
  $pdf->Cell(0,10,$line); $pdf->Ln(6);
  $gt += $it['qty']*$it['price'];
}
$pdf->Ln(10);
$pdf->Cell(0,10,"Grand Total: ₹".$gt);
$pdf->Output('I',"invoice_$id.pdf");
