<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the raw POST data
    $data = json_decode(file_get_contents('php://input'), true);
    
    if ($data) {
        // Insert form data
        $stmt = $conn->prepare("INSERT INTO forms (subject, lecturer_name, year, term) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssii", $data['subject'], $data['lecturerName'], $data['year'], $data['term']);
        
        if ($stmt->execute()) {
            $form_id = $stmt->insert_id;
            
            // Insert questions
            $question_stmt = $conn->prepare("INSERT INTO questions (form_id, question_text) VALUES (?, ?)");
            
            foreach ($data['questions'] as $question) {
                $question_stmt->bind_param("is", $form_id, $question);
                $question_stmt->execute();
            }
            
            $question_stmt->close();
            
            echo json_encode(['success' => true, 'message' => 'Form created and published successfully! It is now available to students.']);
        } else {
            echo json_encode(['success' => false, 'error' => 'Failed to create form: ' . $conn->error]);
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