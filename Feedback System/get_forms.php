<?php
include 'config.php';

$year = isset($_GET['year']) ? $_GET['year'] : 'all';

if ($year === 'all') {
    $sql = "SELECT * FROM forms ORDER BY created_at DESC";
    $stmt = $conn->prepare($sql);
} else {
    $sql = "SELECT * FROM forms WHERE year = ? ORDER BY created_at DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $year);
}

$stmt->execute();
$result = $stmt->get_result();

$forms = array();
while ($form = $result->fetch_assoc()) {
    // Get questions for this form
    $qsql = "SELECT * FROM questions WHERE form_id = " . $form['id'];
    $qresult = $conn->query($qsql);
    
    $questions = array();
    while ($question = $qresult->fetch_assoc()) {
        $questions[] = $question;
    }
    
    $form['questions'] = $questions;
    $forms[] = $form;
}

echo json_encode($forms);

$stmt->close();
$conn->close();
?>