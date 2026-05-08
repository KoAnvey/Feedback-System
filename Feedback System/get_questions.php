<?php
include 'config.php';

if (isset($_GET['form_id'])) {
    $form_id = intval($_GET['form_id']);
    
    $sql = "SELECT * FROM questions WHERE form_id = $form_id";
    $result = $conn->query($sql);
    
    $questions = array();
    while ($row = $result->fetch_assoc()) {
        $questions[] = $row;
    }
    
    echo json_encode($questions);
} else {
    echo json_encode(array());
}

$conn->close();
?>