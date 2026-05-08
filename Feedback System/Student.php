<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Dashboard</title>
<link rel="stylesheet" href="Admin.css">
</head>
<body>
<div class="header">
<h1>Student Dashboard</h1>
<button class="logout-btn" onclick="logout()">Logout</button>
</div>

<div class="main-content">
<div class="year-filter">
  <button class="year-btn active" data-year="all">All Years</button>
  <button class="year-btn" data-year="1">Year 1</button>
  <button class="year-btn" data-year="2">Year 2</button>
  <button class="year-btn" data-year="3">Year 3</button>
  <button class="year-btn" data-year="4">Year 4</button>
</div>

<div class="forms-container" id="formsContainer">
<?php
$sql = "SELECT * FROM forms ORDER BY created_at DESC";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($form = $result->fetch_assoc()) {
        echo '<div class="form-card" data-year="'.$form['year'].'">';
        echo '<div class="form-card-header">';
        echo '<h3>'.$form['subject'].'</h3>';
        echo '<p>'.$form['lecturer_name'].' | Year '.$form['year'].', Term '.$form['term'].'</p>';
        echo '<small>Created: '.date('M j, Y', strtotime($form['created_at'])).'</small>';
        echo '</div>';
        
        // Get questions for this form
        $qsql = "SELECT * FROM questions WHERE form_id = " . $form['id'];
        $qresult = $conn->query($qsql);
        
        if ($qresult->num_rows > 0) {
            echo '<div class="form-card-questions"><h4>Questions:</h4><ul>';
            while($question = $qresult->fetch_assoc()) {
                echo '<li>'.$question['question_text'].'</li>';
            }
            echo '</ul>';
            echo '<button class="view-btn" onclick="showFeedbackModal('.$form['id'].')">Submit Feedback</button>';
            echo '</div>';
        }
        
        echo '</div>';
    }
} else {
    echo '<div class="empty-state"><div class="empty-state-icon">📝</div><h3>No Feedback Forms Available</h3><p>When an admin publishes forms, they will appear here.</p></div>';
}
?>
</div>
</div>

<!-- Feedback Modal -->
<div class="modal feedback-modal" id="feedbackModal">
  <div class="modal-content">
    <span class="close" onclick="closeFeedbackModal()">&times;</span>
    <h2>Submit Feedback</h2>
    <form id="feedbackForm">
      <input type="hidden" id="formId" name="formId">
      <div class="form-group">
        <label for="studentName">Your Name:</label>
        <input type="text" id="studentName" name="studentName" required>
      </div>
      <div id="questionsContainer"></div>
      <div class="modal-actions">
        <button type="button" class="btn-cancel" onclick="closeFeedbackModal()">Cancel</button>
        <button type="submit" class="btn-save">Submit Feedback</button>
      </div>
    </form>
  </div>
</div>

<script src="Student.js"></script>
</body>
</html>