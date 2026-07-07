<?php
header('Content-Type: application/json');
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_FILES['certificate']) && $_FILES['certificate']['error'] === UPLOAD_ERR_OK) {
        $tmp_path = $_FILES['certificate']['tmp_name'];
        $hash = hash_file('sha256', $tmp_path);
        
        // Immediately delete the uploaded file
        unlink($tmp_path);

        try {
            $stmt = $pdo->prepare("SELECT student_name, degree, issuance_date FROM certificates WHERE hash = ?");
            $stmt->execute([$hash]);
            $result = $stmt->fetch();

            if ($result) {
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Certificate verified.',
                    'data' => $result
                ]);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Tamper Alert: Certificate not found or altered.'
                ]);
            }
        } catch (\PDOException $e) {
            echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'File upload error.']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
}
?>
