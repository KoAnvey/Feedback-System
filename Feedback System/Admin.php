<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="Admin.css">
</head>
<body>
<div class="header">
    <h1>Admin Dashboard</h1>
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
        $result = $conn->query("SELECT * FROM forms ORDER BY created_at DESC");
        if($result->num_rows === 0){
            echo '<div class="empty-state"><div class="empty-state-icon">📝</div><h3>No Feedback Forms Yet</h3></div>';
        } else {
            while($form = $result->fetch_assoc()){
                $qstmt = $conn->query("SELECT * FROM questions WHERE form_id=".$form['id']);
                echo '<div class="form-card" data-year="'.$form['year'].'">
                        <div class="form-card-header">
                            <h3>'.$form['subject'].'</h3>
                            <p>'.$form['lecturer_name'].' | Year '.$form['year'].', Term '.$form['term'].'</p>
                        </div>
                        <div class="form-card-questions"><h4>Questions Preview:</h4><ul>';
                
                $questions = [];
                while($q = $qstmt->fetch_assoc()){
                    $questions[] = $q;
                }

                foreach(array_slice($questions,0,3) as $q){
                    echo "<li>".$q['question_text']."</li>";
                }
                if(count($questions) > 3){
                    echo "<li>...and ".(count($questions)-3)." more</li>";
                }

                echo '</ul></div>
                        <div class="form-card-actions">
                            <button class="view-btn" onclick="viewForm('.$form['id'].')">View Responses</button>
                            <button class="delete-btn" onclick="deleteForm('.$form['id'].')">Delete Form</button>
                        </div>
                    </div>';
            }
        }
        ?>
    </div>
</div>

<div class="create-btn-container">
  <button class="create-btn" onclick="showCreateModal()">+</button>
</div>

<!-- Modal for creating form -->
<div class="modal" id="formModal">
  <div class="modal-content">
      <span class="close" onclick="closeModal()">&times;</span>
      <h2 id="modalTitle">Create New Feedback Form</h2>
      <form id="feedbackForm">
          <div class="form-group">
              <label for="lecturerName">Lecturer Name:</label>
              <input type="text" id="lecturerName" name="lecturerName" required>
          </div>
          <div class="form-group">
              <label for="subject">Subject:</label>
              <input type="text" id="subject" name="subject" required>
          </div>
          <div class="form-group">
              <label for="formYear">Year:</label>
              <select id="formYear" name="formYear" required>
                  <option value="">Select Year</option>
                  <option value="1">Year 1</option>
                  <option value="2">Year 2</option>
                  <option value="3">Year 3</option>
                  <option value="4">Year 4</option>
              </select>
          </div>
          <div class="form-group">
              <label for="formTerm">Term:</label>
              <select id="formTerm" name="formTerm" required>
                  <option value="">Select Term</option>
                  <option value="1">Term 1</option>
                  <option value="2">Term 2</option>
                  <option value="3">Term 3</option>
                  <option value="4">Term 4</option>
              </select>
          </div>
          <div class="questions-section">
              <h3>Questions</h3>
              <div id="questionsList"></div>
              <div class="add-question-container">
                  <input type="text" class="add-question-input" id="newQuestionInput" placeholder="Enter question">
                  <button type="button" class="add-question-btn" onclick="addQuestion()">Add Question</button>
              </div>
          </div>
          <div class="modal-actions">
              <button type="button" class="btn-cancel" onclick="closeModal()">Cancel</button>
              <button type="submit" class="btn-save">Save & Publish Form</button>
          </div>
      </form>
  </div>
</div>

<script src="Admin.js"></script>
</body>
</html>