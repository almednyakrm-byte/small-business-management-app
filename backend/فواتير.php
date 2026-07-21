<?php
require_once 'db.php';

// Get user role and ID from session
$userRole = $_SESSION['userRole'];
$userID = $_SESSION['userID'];

// Check if user is logged in
if (!$userID) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Handle GET request
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Check if user is admin for edit/deletion
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Get all invoices
    $stmt = $pdo->prepare('SELECT * FROM فواتير');
    $stmt->execute();
    $invoices = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Return invoices in JSON format
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($invoices);
}

// Handle POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get input data
    $inputData = json_decode(file_get_contents('php://input'), true);

    // Validate input data
    if (!isset($inputData['invoice_number']) || !isset($inputData['invoice_date']) || !isset($inputData['customer_name']) || !isset($inputData['total_amount'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid input data'));
        exit;
    }

    // Sanitize input data
    $invoiceNumber = filter_var($inputData['invoice_number'], FILTER_SANITIZE_STRING);
    $invoiceDate = filter_var($inputData['invoice_date'], FILTER_SANITIZE_STRING);
    $customerName = filter_var($inputData['customer_name'], FILTER_SANITIZE_STRING);
    $totalAmount = filter_var($inputData['total_amount'], FILTER_SANITIZE_NUMBER_FLOAT);

    // Insert new invoice
    $stmt = $pdo->prepare('INSERT INTO فواتير (invoice_number, invoice_date, customer_name, total_amount) VALUES (:invoice_number, :invoice_date, :customer_name, :total_amount)');
    $stmt->bindParam(':invoice_number', $invoiceNumber);
    $stmt->bindParam(':invoice_date', $invoiceDate);
    $stmt->bindParam(':customer_name', $customerName);
    $stmt->bindParam(':total_amount', $totalAmount);
    $stmt->execute();

    // Return new invoice in JSON format
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Invoice created successfully'));
}

// Handle PUT request
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Check if user is admin for edit
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Get input data
    $inputData = json_decode(file_get_contents('php://input'), true);

    // Validate input data
    if (!isset($inputData['invoice_id']) || !isset($inputData['invoice_number']) || !isset($inputData['invoice_date']) || !isset($inputData['customer_name']) || !isset($inputData['total_amount'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid input data'));
        exit;
    }

    // Sanitize input data
    $invoiceID = filter_var($inputData['invoice_id'], FILTER_SANITIZE_NUMBER_INT);
    $invoiceNumber = filter_var($inputData['invoice_number'], FILTER_SANITIZE_STRING);
    $invoiceDate = filter_var($inputData['invoice_date'], FILTER_SANITIZE_STRING);
    $customerName = filter_var($inputData['customer_name'], FILTER_SANITIZE_STRING);
    $totalAmount = filter_var($inputData['total_amount'], FILTER_SANITIZE_NUMBER_FLOAT);

    // Update existing invoice
    $stmt = $pdo->prepare('UPDATE فواتير SET invoice_number = :invoice_number, invoice_date = :invoice_date, customer_name = :customer_name, total_amount = :total_amount WHERE invoice_id = :invoice_id');
    $stmt->bindParam(':invoice_id', $invoiceID);
    $stmt->bindParam(':invoice_number', $invoiceNumber);
    $stmt->bindParam(':invoice_date', $invoiceDate);
    $stmt->bindParam(':customer_name', $customerName);
    $stmt->bindParam(':total_amount', $totalAmount);
    $stmt->execute();

    // Return updated invoice in JSON format
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Invoice updated successfully'));
}

// Handle DELETE request
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Check if user is admin for deletion
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Get input data
    $inputData = json_decode(file_get_contents('php://input'), true);

    // Validate input data
    if (!isset($inputData['invoice_id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid input data'));
        exit;
    }

    // Sanitize input data
    $invoiceID = filter_var($inputData['invoice_id'], FILTER_SANITIZE_NUMBER_INT);

    // Delete existing invoice
    $stmt = $pdo->prepare('DELETE FROM فواتير WHERE invoice_id = :invoice_id');
    $stmt->bindParam(':invoice_id', $invoiceID);
    $stmt->execute();

    // Return deleted invoice in JSON format
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Invoice deleted successfully'));
}