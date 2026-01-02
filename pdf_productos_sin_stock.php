<?php
require_once "../modelo/Producto.php";
require_once "../libs/fpdf/fpdf.php";

$productos = Producto::listarSinStock();

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 14);

$pdf->Cell(0, 10, 'Productos sin Stock - Repartos Catalina', 0, 1, 'C');
$pdf->Ln(5);

$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(120, 8, 'Producto', 1);
$pdf->Cell(50, 8, 'Estado', 1);
$pdf->Ln();

$pdf->SetFont('Arial', '', 11);

foreach ($productos as $p) {
    $pdf->Cell(120, 8, utf8_decode($p['nombre']), 1);
    $pdf->Cell(50, 8, 'SIN STOCK', 1);
    $pdf->Ln();
}

$pdf->Output('I', 'productos_sin_stock.pdf');