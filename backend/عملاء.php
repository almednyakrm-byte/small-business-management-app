<?php

require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Check if user is admin
if (isset($_SESSION['role']) && $_SESSION['role'] != 'admin') {
    http_response_code(403);
    echo json_encode(['error' => 'Forbidden']);
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Handle GET request
if (isset($_GET['id'])) {
    $stmt = $pdo->prepare('SELECT * FROM عملاء WHERE id = :id');
    $stmt->bindParam(':id', $_GET['id']);
    $stmt->execute();
    $result = $stmt->fetch();
    if ($result) {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($result);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Not Found']);
    }
} elseif (isset($_GET['all'])) {
    $stmt = $pdo->prepare('SELECT * FROM عملاء');
    $stmt->execute();
    $results = $stmt->fetchAll();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($results);
} else {
    http_response_code(400);
    echo json_encode(['error' => 'Bad Request']);
}

// Handle POST request
if (isset($input['name']) && isset($input['email']) && isset($input['phone'])) {
    $name = filter_var($input['name'], FILTER_SANITIZE_STRING);
    $email = filter_var($input['email'], FILTER_VALIDATE_EMAIL);
    $phone = filter_var($input['phone'], FILTER_SANITIZE_STRING);
    
    if ($name && $email && $phone) {
        $stmt = $pdo->prepare('INSERT INTO عملاء (name, email, phone) VALUES (:name, :email, :phone)');
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':phone', $phone);
        $stmt->execute();
        http_response_code(201);
        echo json_encode(['message' => 'Created successfully']);
    } else {
        http_response_code(400);
        echo json_encode(['error' => 'Bad Request']);
    }
} else {
    http_response_code(400);
    echo json_encode(['error' => 'Bad Request']);
}

// Handle PUT request
if (isset($input['id']) && isset($input['name']) && isset($input['email']) && isset($input['phone'])) {
    $id = filter_var($input['id'], FILTER_SANITIZE_NUMBER_INT);
    $name = filter_var($input['name'], FILTER_SANITIZE_STRING);
    $email = filter_var($input['email'], FILTER_VALIDATE_EMAIL);
    $phone = filter_var($input['phone'], FILTER_SANITIZE_STRING);
    
    if ($id && $name && $email && $phone) {
        $stmt = $pdo->prepare('UPDATE عملاء SET name = :name, email = :email, phone = :phone WHERE id = :id');
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':phone', $phone);
        $stmt->execute();
        http_response_code(200);
        echo json_encode(['message' => 'Updated successfully']);
    } else {
        http_response_code(400);
        echo json_encode(['error' => 'Bad Request']);
    }
} else {
    http_response_code(400);
    echo json_encode(['error' => 'Bad Request']);
}

// Handle DELETE request
if (isset($_GET['id'])) {
    $id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);
    
    if ($id) {
        $stmt = $pdo->prepare('DELETE FROM عملاء WHERE id = :id');
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        http_response_code(200);
        echo json_encode(['message' => 'Deleted successfully']);
    } else {
        http_response_code(400);
        echo json_encode(['error' => 'Bad Request']);
    }
} else {
    http_response_code(400);
    echo json_encode(['error' => 'Bad Request']);
}