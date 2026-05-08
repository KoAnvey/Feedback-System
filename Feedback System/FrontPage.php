<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>FeedBack System</title>
    <link rel="stylesheet" href="Frontpage.css" />
  </head>
  <body>
      <div class="header">
      <h2>Welcome To Feedback System</h2>
    </div>

    <div class="main-content">
      <div class="info">
        <h2>Choose your Role</h2>
        <p>
          Select your role to access the appropriate feedback interface.
          Administrators can manage feedback and view analytics, while students
          can submit their feedback.
        </p>
      </div>

      <div class="btnclass">
        <button type="button" class="role-btn adminbtn" onclick="showModal('admin')">
          <div class="role-icon">👨‍💼</div>
          <div>Administrator</div>
          <div class="role-description">Manage system & view feedback</div>
        </button>
        <button type="button" class="role-btn stbtn" onclick="showModal('student')">
          <div class="role-icon">🎓</div>
          <div>Student</div>
          <div class="role-description">Submit feedback</div>
        </button>
      </div>
    </div>

    <div id="passcodeModal" class="modal">
      <div class="modal-content">
        <h3 id="modalTitle">Enter Passcode</h3>
        <input type="password" id="passcodeInput" placeholder="Enter passcode" /><br /><br />
        <div class="modal-buttons">
          <button class="submit-btn" onclick="checkPasscode()">Submit</button>
          <button class="cancel-btn" onclick="cancel()">Cancel</button>
        </div>

        <div id="errorMessage" class="error-message">Incorrect passcode. Please try again.</div>
      </div>
    </div>
<script src="Frontpage.js"></script>



  </body>
</html>
