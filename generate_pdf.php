<?php

ob_start();
// Set font path to correct directory
define('FPDF_FONTPATH', __DIR__ . '/font/');

require(__DIR__ . '/fpdf.php');

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: page_menu.php');
    exit;
}

if (!isset($_POST['data'])) {
    echo 'No data provided.';
    exit;
}

$payload = json_decode($_POST['data'], true);
if (!$payload) {
    echo 'Invalid data.';
    exit;
}

$customerName = isset($payload['name']) ? $payload['name'] : '';
$orders = isset($payload['orders']) ? $payload['orders'] : [];

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetAutoPageBreak(true, 20);
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, 'Pesanan Coffee Shop', 0, 1, 'C');
$pdf->Ln(4);

$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 7, 'Nama Pemesan: ' . $customerName, 0, 1);
$pdf->Ln(4);

// Table header
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(10, 8, 'No', 1, 0, 'C');
$pdf->Cell(80, 8, 'Nama Item', 1, 0);
$pdf->Cell(25, 8, 'Harga', 1, 0, 'R');
$pdf->Cell(25, 8, 'Jumlah', 1, 0, 'C');
$pdf->Cell(40, 8, 'Subtotal', 1, 1, 'R');

$pdf->SetFont('Arial', '', 12);
$grandTotal = 0;
$i = 1;

foreach ($orders as $order) {
    $productName = isset($order['productName']) ? $order['productName'] : '';
    $quantity = isset($order['quantity']) ? (int)$order['quantity'] : 0;
    $price = isset($order['price']) ? $order['price'] : 0;

    // Normalize price to numeric (strip non-numeric characters)
    if (!is_numeric($price)) {
        $price = preg_replace('/[^0-9,\.]/', '', $price);
        $price = str_replace(',', '.', str_replace('.', '', $price));
        $price = floatval($price);
    }

    $subtotal = $price * $quantity;
    $grandTotal += $subtotal;

    $pdf->Cell(10, 8, $i, 1, 0, 'C');
    $pdf->Cell(80, 8, $productName, 1, 0);
    $pdf->Cell(25, 8, 'Rp' . number_format($price, 0, ',', '.'), 1, 0, 'R');
    $pdf->Cell(25, 8, $quantity, 1, 0, 'C');
    $pdf->Cell(40, 8, 'Rp' . number_format($subtotal, 0, ',', '.'), 1, 1, 'R');

    $i++;
}

$pdf->Ln(6);
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(140, 8, 'Total', 1, 0, 'R');
$pdf->Cell(40, 8, 'Rp' . number_format($grandTotal, 0, ',', '.'), 1, 1, 'R');

// Output PDF inline (open in new tab)
if (ob_get_length()) {
    ob_end_clean();
}
$pdf->Output('I', 'pesanan.pdf');
exit;
?>
