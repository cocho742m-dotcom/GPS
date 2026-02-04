<?php
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/db_users.php';
require_login();

// Verificar si tenemos FPDF instalado, si no, mostrar error
if (!file_exists(__DIR__ . '/fpdf/fpdf.php')) {
    die('Por favor, instala FPDF primero.');
}
require(__DIR__ . '/fpdf/fpdf.php');

class InfoPDF extends FPDF {
    function Header() {
        $this->SetFont('Arial', 'B', 15);
        $this->Cell(0, 10, 'WSS GPS - Información del Sistema', 0, 1, 'C');
        $this->Ln(10);
    }
    
    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Página ' . $this->PageNo() . ' - Generado el ' . date('d/m/Y H:i:s'), 0, 0, 'C');
    }
}

// Crear PDF
$pdf = new InfoPDF();
$pdf->AddPage();

// Información del usuario
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 10, 'Información del Usuario', 0, 1);
$pdf->SetFont('Arial', '', 11);
$pdf->Cell(0, 10, 'Usuario: ' . htmlspecialchars($_SESSION['username']), 0, 1);
$pdf->Cell(0, 10, 'Rol: ' . htmlspecialchars($_SESSION['role']), 0, 1);
$pdf->Cell(0, 10, 'Fecha y hora de acceso: ' . date('d/m/Y H:i:s'), 0, 1);

$pdf->Ln(10);

// Información del sistema
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 10, 'Información del Sistema', 0, 1);
$pdf->SetFont('Arial', '', 11);
$pdf->Cell(0, 10, 'Versión del sistema: 1.0', 0, 1);
$pdf->Cell(0, 10, 'Estado: Activo', 0, 1);

// Generar el PDF
$pdfContent = $pdf->Output('S');

// Si se solicita descargar
if (isset($_GET['download'])) {
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="wss_gps_info.pdf"');
    echo $pdfContent;
    exit;
}

// Si se solicita mostrar
header('Content-Type: application/pdf');
echo $pdfContent;