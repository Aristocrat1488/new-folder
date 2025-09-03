<?php
require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Prepare SQL statement
        $sql = "INSERT INTO form_submissions (first_name, last_name, phone, email, country, message, source, created_at) 
                VALUES (:first_name, :last_name, :phone, :email, :country, :message, :source, NOW())";
        
        $stmt = $pdo->prepare($sql);
        
        // Bind parameters
        $stmt->bindParam(':first_name', $_POST['firstName']);
        $stmt->bindParam(':last_name', $_POST['lastName']);
        $stmt->bindParam(':phone', $_POST['phone']);
        $stmt->bindParam(':email', $_POST['email']);
        $stmt->bindParam(':country', $_POST['country']);
        $stmt->bindParam(':message', $_POST['message']);
        $stmt->bindParam(':source', $_POST['source']);
        
        // Execute the statement
        $stmt->execute();
        
        // Send success response
        http_response_code(200);
        echo json_encode(['success' => true, 'message' => 'Form submitted successfully']);
        
    } catch(PDOException $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
}
?>