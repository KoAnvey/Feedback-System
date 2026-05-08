<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if ($data && isset($data['form_id'])) {
        $form_id = intval($data['form_id']);
        
        // Begin transaction
        $conn->begin_transaction();
        
        try {
            // Delete answers first (due to foreign key constraints)
            $sql = "DELETE answers FROM answers 
                    INNER JOIN responses ON answers.response_id = responses.id 
                    WHERE responses.form_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $form_id);
            $stmt->execute();
            $stmt->close();
            
            // Delete responses
            $sql = "DELETE FROM responses WHERE form_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $form_id);
            $stmt->execute();
            $stmt->close();
            
            // Delete questions
            $sql = "DELETE FROM questions WHERE form_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $form_id);
            $stmt->execute();
            $stmt->close();
            
            // Delete form
            $sql = "DELETE FROM forms WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $form_id);
            $stmt->execute();
            $stmt->close();
            
            // Commit transaction
            $conn->commit();
            
            echo json_encode(['success' => true, 'message' => 'Form deleted successfully']);
        } catch (Exception $e) {
            // Rollback transaction on error
            $conn->rollback();
            echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
        }
    } else {
        echo json_encode(['success' => false, 'error' => 'Invalid data']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid request method']);
}

$conn->close();
?>