<?php

// Import database connection file
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data from JSON or POST request
$input = json_decode(file_get_contents('php://input'), true) ?: $_POST;

// Validate input data
if (!isset($input['id']) && !isset($input['amount']) && !isset($input['payment_date']) && !isset($input['user_id'])) {
    http_response_code(400);
    echo json_encode(array('error' => 'Invalid request data'));
    exit;
}

// Sanitize input data
$input['amount'] = (float) $input['amount'];
$input['payment_date'] = date('Y-m-d', strtotime($input['payment_date']));

// Define PDO connection
$db = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASSWORD);

// Define SQL queries
$createQuery = 'INSERT INTO payments (amount, payment_date, user_id) VALUES (:amount, :payment_date, :user_id)';
$readQuery = 'SELECT * FROM payments WHERE id = :id';
$updateQuery = 'UPDATE payments SET amount = :amount, payment_date = :payment_date WHERE id = :id';
$deleteQuery = 'DELETE FROM payments WHERE id = :id';

// Handle CRUD operations
if (isset($input['action'])) {
    switch ($input['action']) {
        case 'create':
            // Create new payment
            $stmt = $db->prepare($createQuery);
            $stmt->bindParam(':amount', $input['amount']);
            $stmt->bindParam(':payment_date', $input['payment_date']);
            $stmt->bindParam(':user_id', $_SESSION['user_id']);
            $stmt->execute();
            http_response_code(201);
            echo json_encode(array('message' => 'Payment created successfully'));
            break;
        case 'read':
            // Read payment by ID
            if (!isset($input['id'])) {
                http_response_code(400);
                echo json_encode(array('error' => 'Invalid request data'));
                exit;
            }
            $stmt = $db->prepare($readQuery);
            $stmt->bindParam(':id', $input['id']);
            $stmt->execute();
            $payment = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($payment) {
                http_response_code(200);
                echo json_encode($payment);
            } else {
                http_response_code(404);
                echo json_encode(array('error' => 'Payment not found'));
            }
            break;
        case 'update':
            // Update payment
            if (!isset($input['id']) || $_SESSION['user_role'] !== 'admin') {
                http_response_code(403);
                echo json_encode(array('error' => 'Forbidden'));
                exit;
            }
            $stmt = $db->prepare($updateQuery);
            $stmt->bindParam(':amount', $input['amount']);
            $stmt->bindParam(':payment_date', $input['payment_date']);
            $stmt->bindParam(':id', $input['id']);
            $stmt->execute();
            http_response_code(200);
            echo json_encode(array('message' => 'Payment updated successfully'));
            break;
        case 'delete':
            // Delete payment
            if (!isset($input['id']) || $_SESSION['user_role'] !== 'admin') {
                http_response_code(403);
                echo json_encode(array('error' => 'Forbidden'));
                exit;
            }
            $stmt = $db->prepare($deleteQuery);
            $stmt->bindParam(':id', $input['id']);
            $stmt->execute();
            http_response_code(200);
            echo json_encode(array('message' => 'Payment deleted successfully'));
            break;
        default:
            http_response_code(400);
            echo json_encode(array('error' => 'Invalid request data'));
    }
} else {
    // Get all payments
    $stmt = $db->prepare('SELECT * FROM payments');
    $stmt->execute();
    $payments = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    echo json_encode($payments);
}

// Close PDO connection
$db = null;

?>



// db.php
<?php

// Database connection settings
define('DB_HOST', 'localhost');
define('DB_NAME', 'database_name');
define('DB_USER', 'database_user');
define('DB_PASSWORD', 'database_password');

?>