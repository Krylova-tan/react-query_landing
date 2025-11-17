<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $subid = $_POST['subid'] ?? '';
    $offerId = $_POST['offerId'] ?? '';

    error_log("API Form submitted: Name=$name, Phone=$phone, SubID=$subid, OfferID=$offerId");

    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'message' => 'Order processed successfully'
    ]);
    exit;
} else {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method Not Allowed'
    ]);
}
?>