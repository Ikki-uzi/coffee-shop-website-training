<?php
// Set error handling SEBELUM output apapun
error_reporting(E_ALL);
ini_set('display_errors', 0);
ob_start();

// Start session
session_start();

// Set JSON header
header('Content-Type: application/json; charset=utf-8');

try {
    // Load config
    if (!file_exists('config.php')) {
        throw new Exception('config.php tidak ditemukan');
    }
    require_once 'config.php';
    
    // Load FPDF
    if (!file_exists('fpdf_loader.php')) {
        throw new Exception('fpdf_loader.php tidak ditemukan');
    }
    require_once 'fpdf_loader.php';
    
    // Cek apakah user sudah login
    if (!isset($_SESSION['user_id'])) {
        throw new Exception('User tidak login. Silakan login terlebih dahulu');
    }
    
    // Cek apakah request adalah POST
    if ($_SERVER['REQUEST_METHOD'] != 'POST') {
        throw new Exception('Method harus POST');
    }
    
    // Ambil data dari AJAX
    $input = file_get_contents('php://input');
    if (empty($input)) {
        throw new Exception('Request body kosong');
    }
    
    $data = json_decode($input, true);
    if ($data === null) {
        throw new Exception('Invalid JSON: ' . json_last_error_msg());
    }
    
    if (!isset($data['orders']) || empty($data['orders'])) {
        throw new Exception('Tidak ada pesanan untuk di-checkout');
    }
    
    $orders = $data['orders'];
    $user_id = $_SESSION['user_id'];
    $user_name = $_SESSION['name'];
    $user_email = $_SESSION['email'] ?? 'no-email@example.com';
    $total_price = 0;
    
    // Hitung total harga
    foreach ($orders as $order) {
        $price = 0;
        if (strpos($order['price'], 'Rp') !== false) {
            $price = (int)str_replace(['Rp', '.', ' '], '', $order['price']);
        } else {
            $price = (int)str_replace('$', '', $order['price']);
        }
        $total_price += $price * $order['quantity'];
    }
    
    // Simpan order ke database
    $order_date = date('Y-m-d H:i:s');
    $status = 'pending';
    
    // Gunakan prepared statement untuk keamanan
    $stmt = $conn->prepare("INSERT INTO orders (user_id, total_price, status, order_date) VALUES (?, ?, ?, ?)");
    if (!$stmt) {
        throw new Exception("Prepare statement error: " . $conn->error);
    }
    
    $stmt->bind_param("iiss", $user_id, $total_price, $status, $order_date);
    
    if (!$stmt->execute()) {
        throw new Exception("Execute error: " . $stmt->error);
    }
    
    $order_id = $stmt->insert_id;
    
    // Simpan order items
    $stmt_item = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price, subtotal) VALUES (?, ?, ?, ?, ?)");
    if (!$stmt_item) {
        throw new Exception("Prepare order_items error: " . $conn->error);
    }
    
    foreach ($orders as $order) {
        $product_name = $order['productName'];
        $price = 0;
        
        // Parse price dengan lebih robust
        if (isset($order['price'])) {
            $priceStr = (string)$order['price'];
            if (strpos($priceStr, 'Rp') !== false) {
                $price = (int)str_replace(['Rp', '.', ' '], '', $priceStr);
            } else {
                $price = (int)str_replace('$', '', $priceStr);
            }
        }
        
        $quantity = (int)$order['quantity'];
        $subtotal = $price * $quantity;
        
        // Cari product_id berdasarkan nama
        $product_result = $conn->query("SELECT id FROM products WHERE name = '" . $conn->real_escape_string($product_name) . "' LIMIT 1");
        $product_id = 1; // default
        
        if ($product_result && $product_result->num_rows > 0) {
            $product_row = $product_result->fetch_assoc();
            $product_id = $product_row['id'];
        }
        
        $stmt_item->bind_param("iiiii", $order_id, $product_id, $quantity, $price, $subtotal);
        if (!$stmt_item->execute()) {
            throw new Exception("Execute order_items error: " . $stmt_item->error);
        }
    }
    $stmt_item->close();
    $stmt->close();
    
    // Generate PDF
    try {
        $pdf = new FPDF();
        $pdf->AddPage();
        $pdf->SetFont('Arial', 'B', 16);
        
        // Header
        $pdf->Cell(0, 10, 'INVOICE PEMESANAN KOPI', 0, 1, 'C');
        $pdf->SetFont('Arial', '', 10);
        $pdf->Ln(5);
        
        // Informasi Pesanan
        $pdf->SetFont('Arial', 'B', 11);
        $pdf->Cell(0, 6, 'Informasi Pesanan', 0, 1);
        $pdf->SetFont('Arial', '', 10);
        
        $pdf->Cell(40, 6, 'No. Invoice');
        $pdf->Cell(0, 6, ': ' . $order_id, 0, 1);
        
        $pdf->Cell(40, 6, 'Nama Pemesan');
        $pdf->Cell(0, 6, ': ' . $user_name, 0, 1);
        
        $pdf->Cell(40, 6, 'Email');
        $pdf->Cell(0, 6, ': ' . $user_email, 0, 1);
        
        $pdf->Cell(40, 6, 'Tanggal');
        $pdf->Cell(0, 6, ': ' . date('d/m/Y H:i:s'), 0, 1);
        
        $pdf->Cell(40, 6, 'Status');
        $pdf->Cell(0, 6, ': PENDING', 0, 1);
        
        $pdf->Ln(5);
        
        // Tabel Item Pesanan
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->SetFillColor(200, 200, 200);
        
        $pdf->Cell(60, 7, 'Nama Produk', 1, 0, 'L', true);
        $pdf->Cell(30, 7, 'Harga', 1, 0, 'C', true);
        $pdf->Cell(30, 7, 'Qty', 1, 0, 'C', true);
        $pdf->Cell(40, 7, 'Subtotal', 1, 1, 'C', true);
        
        $pdf->SetFont('Arial', '', 9);
        $pdf->SetFillColor(255, 255, 255);
        
        $item_total = 0;
        foreach ($orders as $order) {
            $price = 0;
            if (strpos($order['price'], 'Rp') !== false) {
                $price = (int)str_replace(['Rp', '.', ' '], '', $order['price']);
                $price_display = 'Rp ' . number_format($price, 0, ',', '.');
            } else {
                $price = (int)str_replace('$', '', $order['price']);
                $price_display = '$' . $price;
            }
            
            $quantity = (int)$order['quantity'];
            $subtotal = $price * $quantity;
            $item_total += $subtotal;
            
            $pdf->Cell(60, 6, substr($order['productName'], 0, 30), 1, 0, 'L');
            $pdf->Cell(30, 6, $price_display, 1, 0, 'C');
            $pdf->Cell(30, 6, $quantity, 1, 0, 'C');
            
            if (strpos($order['price'], 'Rp') !== false) {
                $pdf->Cell(40, 6, 'Rp ' . number_format($subtotal, 0, ',', '.'), 1, 1, 'C');
            } else {
                $pdf->Cell(40, 6, '$' . $subtotal, 1, 1, 'C');
            }
        }
        
        // Total
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(120, 7, 'TOTAL', 1, 0, 'R');
        
        if ($orders[0]['price'] && strpos($orders[0]['price'], 'Rp') !== false) {
            $pdf->Cell(40, 7, 'Rp ' . number_format($total_price, 0, ',', '.'), 1, 1, 'C');
        } else {
            $pdf->Cell(40, 7, '$' . $total_price, 1, 1, 'C');
        }
        
        $pdf->Ln(10);
        
        // Footer
        $pdf->SetFont('Arial', '', 9);
        $pdf->Cell(0, 5, 'Terima kasih telah berbelanja di Coffee Shop kami!', 0, 1, 'C');
        $pdf->Cell(0, 5, 'Pesanan Anda sedang kami proses.', 0, 1, 'C');
        
        // Clear any buffered output
        ob_clean();
        
        // IMPORTANT: Send JSON response FIRST before PDF generation
        http_response_code(200);
        echo json_encode([
            'success' => true, 
            'message' => 'Pesanan berhasil dibuat! Order ID: ' . $order_id,
            'order_id' => $order_id,
            'pdf_status' => 'generating'
        ]);
        
        // Flush output untuk send JSON response
        flush();
        
        // THEN try to generate PDF - jika error, user sudah dapat response JSON
        try {
            // Generate PDF file download (may or may not work, but JSON already sent)
            $filename = 'Invoice_' . $order_id . '_' . date('YmdHis') . '.pdf';
            @$pdf->Output('D', $filename);
        } catch (Exception $pdf_error) {
            // Ignore PDF errors - JSON already sent to client
            error_log('PDF Error: ' . $pdf_error->getMessage());
        }
        exit();
        
    } catch (Exception $e) {
        // PDF error - order sudah tersimpan, return success dengan warning
        ob_clean();
        http_response_code(200);
        echo json_encode([
            'success' => true, 
            'message' => 'Pesanan berhasil dibuat! (Order ID: ' . $order_id . ')',
            'order_id' => $order_id,
            'warning' => $e->getMessage()
        ]);
        exit();
    }
    
} catch (Exception $e) {
    // Clear buffered output
    ob_clean();
    
    // Return error as JSON
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage(),
        'debug_line' => $e->getLine()
    ]);
    exit();
}

// Close connection
if (isset($conn)) {
    $conn->close();
}

ob_end_clean();
?>
