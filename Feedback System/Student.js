function logout() {
  if (confirm("Are you sure you want to log out?")) {
    alert("You have logged out.");
    window.location.href = "FrontPage.php";
  }
}

const container = document.getElementById("formsContainer");

function fetchForms(year = "all") {
  fetch("get_forms.php?year=" + year)
    .then((res) => res.json())
    .then((forms) => {
      container.innerHTML = "";
      if (forms.length === 0) {
        container.innerHTML = `
        <div class="empty-state">
          <div class="empty-state-icon">📝</div>
          <h3>No Feedback Forms Available</h3>
          <p>When an admin publishes forms, they will appear here.</p>
        </div>`;
        return;
      }

      forms.forEach((form) => {
        const div = document.createElement("div");
        div.className = "form-card";
        div.dataset.year = form.year;
        div.innerHTML = `
        <div class="form-card-header">
          <h3>${form.subject}</h3>
          <p>${form.lecturer_name} | Year ${form.year}, Term ${form.term}</p>
          <small>Created: ${new Date(
            form.created_at
          ).toLocaleDateString()}</small>
        </div>
        <div class="form-card-questions">
          <h4>Questions:</h4>
          <ul>${form.questions
            .map((q) => "<li>" + q.question_text + "</li>")
            .join("")}</ul>
          <button class="view-btn" onclick='showFeedbackModal(${
            form.id
          })'>Submit Feedback</button>
        </div>`;
        container.appendChild(div);
      });
    })
    .catch((error) => {
      container.innerHTML = `
      <div class="empty-state">
        <div class="empty-state-icon">❌</div>
        <h3>Error Loading Forms</h3>
        <p>Please try refreshing the page.</p>
      </div>`;
    });
}

// Year filter
document.querySelectorAll(".year-btn").forEach((btn) => {
  btn.addEventListener("click", function () {
    document
      .querySelectorAll(".year-btn")
      .forEach((b) => b.classList.remove("active"));
    this.classList.add("active");
    fetchForms(this.dataset.year);
  });
});

fetchForms();

// Show feedback modal
function showFeedbackModal(formId) {
  document.getElementById("formId").value = formId;
  document.getElementById("studentName").value = "";

  // Fetch questions for this form
  fetch("get_questions.php?form_id=" + formId)
    .then((response) => response.json())
    .then((questions) => {
      const container = document.getElementById("questionsContainer");
      container.innerHTML = "";

      questions.forEach((question, index) => {
        const questionDiv = document.createElement("div");
        questionDiv.className = "form-group";
        questionDiv.innerHTML = `
          <label>${index + 1}. ${question.question_text}</label>
          <div class="radio-group">
            <label><input type="radio" name="question_${
              question.id
            }" value="1" required> 1 (Poor)</label>
            <label><input type="radio" name="question_${
              question.id
            }" value="2"> 2 (Fair)</label>
            <label><input type="radio" name="question_${
              question.id
            }" value="3"> 3 (Good)</label>
            <label><input type="radio" name="question_${
              question.id
            }" value="4"> 4 (Very Good)</label>
            <label><input type="radio" name="question_${
              question.id
            }" value="5"> 5 (Excellent)</label>
          </div>
        `;
        container.appendChild(questionDiv);
      });

      document.getElementById("feedbackModal").style.display = "block";
    })
    .catch((error) => {
      alert("Error loading form questions. Please try again.");
    });
}

// Close feedback modal
function closeFeedbackModal() {
  document.getElementById("feedbackModal").style.display = "none";
}

// Submit feedback form
document
  .getElementById("feedbackForm")
  .addEventListener("submit", function (e) {
    e.preventDefault();

    const formId = document.getElementById("formId").value;
    const studentName = document.getElementById("studentName").value;
    const responses = [];

    if (!studentName.trim()) {
      alert("Please enter your name");
      return;
    }

    // Collect all responses
    const questionInputs = document.querySelectorAll(
      'input[type="radio"]:checked'
    );
    if (questionInputs.length === 0) {
      alert("Please answer at least one question");
      return;
    }

    questionInputs.forEach((input) => {
      const questionId = input.name.replace("question_", "");
      responses.push({
        question_id: questionId,
        rating: input.value,
      });
    });

    // Show loading state
    const submitBtn = document.querySelector("#feedbackForm .btn-save");
    const originalText = submitBtn.textContent;
    submitBtn.innerHTML = '<span class="loading"></span> Submitting...';
    submitBtn.disabled = true;

    // Submit data
    fetch("submit_feedback.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
      },
      body: JSON.stringify({
        form_id: formId,
        student_name: studentName,
        responses: responses,
      }),
    })
      .then((response) => response.json())
      .then((data) => {
        if (data.success) {
          alert(
            "Feedback submitted successfully! Thank you for your feedback."
          );
          closeFeedbackModal();
        } else {
          alert("Error submitting feedback: " + data.error);
        }
      })
      .catch((error) => {
        console.error("Error:", error);
        alert("Error submitting feedback. Please try again.");
      })
      .finally(() => {
        // Restore button state
        submitBtn.textContent = originalText;
        submitBtn.disabled = false;
      });
  });
