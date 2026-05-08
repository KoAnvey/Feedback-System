<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if ($data) {
        $form_id = $data['form_id'];
        $student_name = $data['student_name'];
        $responses = $data['responses'];
        
        // Insert response
        $stmt = $conn->prepare("INSERT INTO responses (form_id, student_name) VALUES (?, ?)");
        $stmt->bind_param("is", $form_id, $student_name);
        
        if ($stmt->execute()) {
            $response_id = $stmt->insert_id;
            
            // Insert answers
            $answer_stmt = $conn->prepare("INSERT INTO answers (response_id, question_id, rating) VALUES (?, ?, ?)");
            
            foreach ($responses as $response) {
                $answer_stmt->bind_param("iii", $response_id, $response['question_id'], $response['rating']);
                $answer_stmt->execute();
            }
            
            $answer_stmt->close();
            
            echo json_encode(['success' => true, 'message' => 'Feedback submitted successfully']);
        } else {
            echo json_encode(['success' => false, 'error' => 'Failed to submit feedback']);
        }
        
        $stmt->close();
    } else {
        echo json_encode(['success' => false, 'error' => 'Invalid data']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid request method']);
}

$conn->close();
?>