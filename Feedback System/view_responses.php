<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>View Responses - Feedback System</title>
  <link rel="stylesheet" href="Admin.css">
  <style>
    .response-container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 20px;
    }
    
    .form-header {
      background: linear-gradient(135deg, #4b6cb7 0%, #182848 100%);
      color: white;
      padding: 25px;
      border-radius: 10px;
      margin-bottom: 25px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    
    .form-header h2 {
      margin: 0 0 10px 0;
      font-size: 28px;
    }
    
    .form-meta {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      margin-top: 15px;
    }
    
    .meta-item {
      background: rgba(255, 255, 255, 0.2);
      padding: 8px 15px;
      border-radius: 20px;
      font-size: 14px;
    }
    
    .stats-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
      margin-bottom: 30px;
    }
    
    .stat-card {
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.08);
      text-align: center;
    }
    
    .stat-value {
      font-size: 32px;
      font-weight: bold;
      color: #4b6cb7;
      margin: 10px 0;
    }
    
    .stat-label {
      color: #666;
      font-size: 14px;
    }
    
    .responses-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
    }
    
    .export-btn {
      background: #28a745;
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 5px;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 8px;
      font-weight: 600;
    }
    
    .export-btn:hover {
      background: #218838;
    }
    
    .responses-list {
      display: flex;
      flex-direction: column;
      gap: 20px;
    }
    
    .response-card {
      background: white;
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.06);
      overflow: hidden;
      transition: transform 0.2s, box-shadow 0.2s;
    }
    
    .response-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 6px 15px rgba(0,0,0,0.1);
    }
    
    .response-header {
      background: #f8f9fa;
      padding: 15px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      border-bottom: 1px solid #eee;
    }
    
    .student-name {
      font-weight: 600;
      color: #4b6cb7;
      font-size: 18px;
    }
    
    .response-date {
      color: #666;
      font-size: 14px;
    }
    
    .response-body {
      padding: 20px;
    }
    
    .question-row {
      display: grid;
      grid-template-columns: 3fr 1fr;
      gap: 15px;
      padding: 12px 0;
      border-bottom: 1px solid #f0f0f0;
    }
    
    .question-row:last-child {
      border-bottom: none;
    }
    
    .question-text {
      font-weight: 500;
    }
    
    .rating-display {
      display: flex;
      align-items: center;
      gap: 5px;
    }
    
    .rating-stars {
      color: #ffc107;
      font-size: 16px;
    }
    
    .rating-value {
      font-weight: 600;
      color: #4b6cb7;
      min-width: 30px;
      text-align: center;
    }
    
    .no-responses {
      text-align: center;
      padding: 50px 20px;
      background: white;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.08);
    }
    
    .no-responses-icon {
      font-size: 60px;
      margin-bottom: 20px;
      opacity: 0.5;
    }
    
    .back-btn {
      background: #6c757d;
      color: white;
      border: none;
      padding: 12px 25px;
      border-radius: 5px;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      font-weight: 600;
      margin-bottom: 20px;
      text-decoration: none;
    }
    
    .back-btn:hover {
      background: #5a6268;
    }
    
    .question-analysis {
      margin-top: 30px;
    }
    
    .analysis-header {
      font-size: 20px;
      margin-bottom: 20px;
      color: #333;
      padding-bottom: 10px;
      border-bottom: 2px solid #4b6cb7;
    }
    
    .analysis-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 20px;
    }
    
    .analysis-card {
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.08);
    }
    
    .analysis-question {
      font-weight: 600;
      margin-bottom: 15px;
      color: #333;
    }
    
    .analysis-stats {
      display: flex;
      justify-content: space-between;
      margin-bottom: 10px;
      font-size: 14px;
    }
    
    .average-rating {
      font-size: 24px;
      font-weight: bold;
      color: #4b6cb7;
      text-align: center;
      margin: 15px 0;
    }
    
    .rating-bar {
      height: 8px;
      background: #e9ecef;
      border-radius: 4px;
      margin: 5px 0;
      overflow: hidden;
    }
    
    .rating-fill {
      height: 100%;
      background: #4b6cb7;
      border-radius: 4px;
    }
    
    @media (max-width: 768px) {
      .stats-container {
        grid-template-columns: 1fr;
      }
      
      .response-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
      }
      
      .question-row {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>
<div class="header">
    <h1>Feedback Responses</h1>
    <button class="logout-btn" onclick="goBack()">Back to Dashboard</button>
</div>

<div class="response-container">
  <?php
  if (isset($_GET['form_id'])) {
    $form_id = intval($_GET['form_id']);
    
    // Get form details
    $form_sql = "SELECT * FROM forms WHERE id = $form_id";
    $form_result = $conn->query($form_sql);
    
    if ($form_result->num_rows === 0) {
      echo "<div class='no-responses'><div class='no-responses-icon'>📝</div><h3>Form Not Found</h3><p>The requested form does not exist.</p><a href='Admin.php' class='back-btn'>← Back to Dashboard</a></div>";
    } else {
      $form = $form_result->fetch_assoc();
      
      // Get questions
      $questions_sql = "SELECT * FROM questions WHERE form_id = $form_id";
      $questions_result = $conn->query($questions_sql);
      $questions = array();
      
      while ($question = $questions_result->fetch_assoc()) {
        $questions[$question['id']] = $question;
      }
      
      // Get responses count
      $responses_count_sql = "SELECT COUNT(*) as count FROM responses WHERE form_id = $form_id";
      $responses_count_result = $conn->query($responses_count_sql);
      $responses_count = $responses_count_result->fetch_assoc()['count'];
      
      // Get average ratings
      $avg_ratings_sql = "SELECT 
                          q.id as question_id,
                          AVG(a.rating) as avg_rating
                        FROM questions q
                        LEFT JOIN answers a ON q.id = a.question_id
                        LEFT JOIN responses r ON a.response_id = r.id
                        WHERE q.form_id = $form_id AND r.form_id = $form_id
                        GROUP BY q.id";
      $avg_ratings_result = $conn->query($avg_ratings_sql);
      $avg_ratings = array();
      
      while ($row = $avg_ratings_result->fetch_assoc()) {
        $avg_ratings[$row['question_id']] = round($row['avg_rating'], 2);
      }
      
      // Get rating distribution
      $rating_dist_sql = "SELECT 
                          q.id as question_id,
                          a.rating,
                          COUNT(*) as count
                        FROM questions q
                        LEFT JOIN answers a ON q.id = a.question_id
                        LEFT JOIN responses r ON a.response_id = r.id
                        WHERE q.form_id = $form_id AND r.form_id = $form_id
                        GROUP BY q.id, a.rating
                        ORDER BY q.id, a.rating";
      $rating_dist_result = $conn->query($rating_dist_sql);
      $rating_distribution = array();
      
      while ($row = $rating_dist_result->fetch_assoc()) {
        if (!isset($rating_distribution[$row['question_id']])) {
          $rating_distribution[$row['question_id']] = array();
        }
        $rating_distribution[$row['question_id']][$row['rating']] = $row['count'];
      }
  ?>
  
  <div class="form-header">
    <h2><?php echo htmlspecialchars($form['subject']); ?></h2>
    <p>Lecturer: <?php echo htmlspecialchars($form['lecturer_name']); ?></p>
    <div class="form-meta">
      <span class="meta-item">Year <?php echo $form['year']; ?></span>
      <span class="meta-item">Term <?php echo $form['term']; ?></span>
      <span class="meta-item">Created: <?php echo date('M j, Y', strtotime($form['created_at'])); ?></span>
    </div>
  </div>
  
  <div class="stats-container">
    <div class="stat-card">
      <div class="stat-value"><?php echo $responses_count; ?></div>
      <div class="stat-label">Total Responses</div>
    </div>
    
    <div class="stat-card">
      <div class="stat-value"><?php echo count($questions); ?></div>
      <div class="stat-label">Questions</div>
    </div>
    
    <div class="stat-card">
      <div class="stat-value">
        <?php 
        if (count($avg_ratings) > 0) {
          echo round(array_sum($avg_ratings) / count($avg_ratings), 2); 
        } else {
          echo "0.00";
        }
        ?>
      </div>
      <div class="stat-label">Average Rating</div>
    </div>
  </div>
  
  <?php if ($responses_count > 0): ?>
  <div class="question-analysis">
    <h3 class="analysis-header">Question Analysis</h3>
    <div class="analysis-grid">
      <?php foreach ($questions as $question_id => $question): ?>
      <div class="analysis-card">
        <div class="analysis-question"><?php echo htmlspecialchars($question['question_text']); ?></div>
        <div class="average-rating">
          <?php echo isset($avg_ratings[$question_id]) ? $avg_ratings[$question_id] : "0.00"; ?>/5
        </div>
        
        <?php if (isset($rating_distribution[$question_id])): ?>
          <?php for ($i = 5; $i >= 1; $i--): 
            $count = isset($rating_distribution[$question_id][$i]) ? $rating_distribution[$question_id][$i] : 0;
            $percentage = $responses_count > 0 ? ($count / $responses_count) * 100 : 0;
          ?>
          <div class="analysis-stats">
            <span><?php echo $i; ?> star</span>
            <span><?php echo $count; ?> (<?php echo round($percentage, 1); ?>%)</span>
          </div>
          <div class="rating-bar">
            <div class="rating-fill" style="width: <?php echo $percentage; ?>%"></div>
          </div>
          <?php endfor; ?>
        <?php else: ?>
          <p>No ratings yet</p>
        <?php endif; ?>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
  
  <div class="responses-header">
    <h3>Individual Responses (<?php echo $responses_count; ?>)</h3>
    <button class="export-btn" onclick="exportResponses()">📊 Export Data</button>
  </div>
  
  <div class="responses-list">
    <?php
    // Get all responses with answers
    $responses_sql = "SELECT 
                      r.*,
                      GROUP_CONCAT(CONCAT(a.question_id, ':', a.rating) SEPARATOR ',') as answers
                    FROM responses r
                    LEFT JOIN answers a ON r.id = a.response_id
                    WHERE r.form_id = $form_id
                    GROUP BY r.id
                    ORDER BY r.submitted_at DESC";
    $responses_result = $conn->query($responses_sql);
    
    while ($response = $responses_result->fetch_assoc()) {
      $answers = array();
      if (!empty($response['answers'])) {
        $answer_pairs = explode(',', $response['answers']);
        foreach ($answer_pairs as $pair) {
          list($qid, $rating) = explode(':', $pair);
          $answers[$qid] = $rating;
        }
      }
    ?>
    <div class="response-card">
      <div class="response-header">
        <div class="student-name"><?php echo htmlspecialchars($response['student_name']); ?></div>
        <div class="response-date"><?php echo date('M j, Y g:i A', strtotime($response['submitted_at'])); ?></div>
      </div>
      <div class="response-body">
        <?php foreach ($questions as $question_id => $question): ?>
        <div class="question-row">
          <div class="question-text"><?php echo htmlspecialchars($question['question_text']); ?></div>
          <div class="rating-display">
            <?php if (isset($answers[$question_id])): 
              $rating = $answers[$question_id];
              $stars = str_repeat('★', $rating) . str_repeat('☆', 5 - $rating);
            ?>
            <span class="rating-stars" title="<?php echo $rating; ?> out of 5"><?php echo $stars; ?></span>
            <span class="rating-value"><?php echo $rating; ?>/5</span>
            <?php else: ?>
            <span class="rating-value">Not answered</span>
            <?php endif; ?>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php } ?>
  </div>
  
  <?php else: ?>
  <div class="no-responses">
    <div class="no-responses-icon">🙁</div>
    <h3>No Responses Yet</h3>
    <p>This form hasn't received any feedback yet.</p>
  </div>
  <?php endif; ?>
  
  <?php
    }
  } else {
    echo "<div class='no-responses'><div class='no-responses-icon'>❌</div><h3>No Form Selected</h3><p>Please select a form from the admin dashboard.</p><a href='Admin.php' class='back-btn'>← Back to Dashboard</a></div>";
  }
  ?>
</div>

<script>
function goBack() {
  window.location.href = "Admin.php";
}

function exportResponses() {
  alert("Export functionality would be implemented here. This could export to CSV or PDF format.");
  // In a real implementation, this would redirect to an export script
  // window.location.href = "export_responses.php?form_id=<?php echo $form_id; ?>";
}
</script>
</body>
</html>