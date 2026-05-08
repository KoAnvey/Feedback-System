let questions = [];
let isSubmitting = false;
const container = document.getElementById("formsContainer");

function showCreateModal() {
  document.getElementById("formModal").style.display = "block";
  questions = [];
  document.getElementById("questionsList").innerHTML = "";
  // Reset form fields
  document.getElementById("feedbackForm").reset();
}
function logout() {
  if (confirm("Are you sure you want to log out?")) {
    alert("You have logged out.");
    window.location.href = "FrontPage.php";
  }
}
function closeModal() {
  document.getElementById("formModal").style.display = "none";
  questions = [];
  document.getElementById("questionsList").innerHTML = "";
}

function addQuestion() {
  const qInput = document.getElementById("newQuestionInput");
  const q = qInput.value.trim();
  if (!q) {
    alert("Enter question");
    return;
  }
  questions.push(q);
  qInput.value = "";
  renderQuestions();
}

function renderQuestions() {
  const container = document.getElementById("questionsList");
  container.innerHTML = "";

  if (questions.length === 0) {
    container.innerHTML = '<p class="no-questions">No questions added yet</p>';
    return;
  }

  questions.forEach((item, i) => {
    const div = document.createElement("div");
    div.className = "question-item";
    div.innerHTML = `
            <div class="question-text">${i + 1}. ${item}</div>
            <button type="button" class="remove-question-btn" onclick="removeQuestion(${i})">×</button>
        `;
    container.appendChild(div);
  });
}

function removeQuestion(i) {
  questions.splice(i, 1);
  renderQuestions();
}

document
  .getElementById("feedbackForm")
  .addEventListener("submit", function (e) {
    e.preventDefault();

    if (isSubmitting) return;

    if (questions.length === 0) {
      alert("Add at least one question");
      return;
    }

    const lecturerName = document.getElementById("lecturerName").value.trim();
    const subject = document.getElementById("subject").value.trim();
    const year = document.getElementById("formYear").value;
    const term = document.getElementById("formTerm").value;

    if (!lecturerName || !subject || !year || !term) {
      alert("Please fill in all fields");
      return;
    }

    const data = {
      lecturerName: lecturerName,
      subject: subject,
      year: year,
      term: term,
      questions: questions,
    };

    // Show loading state
    isSubmitting = true;
    const submitBtn = document.querySelector(".btn-save");
    const originalText = submitBtn.textContent;
    submitBtn.innerHTML = '<span class="loading"></span> Publishing...';
    submitBtn.disabled = true;

    fetch("process_form.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(data),
    })
      .then((res) => res.json())
      .then((res) => {
        if (res.success) {
          alert(res.message);
          closeModal();
          fetchForms(); // Reload forms after creating a new one
        } else {
          alert("Error: " + res.error);
        }
      })
      .catch((error) => {
        alert("Network error: " + error);
      })
      .finally(() => {
        // Restore button state
        isSubmitting = false;
        submitBtn.textContent = originalText;
        submitBtn.disabled = false;
      });
  });

// View form function
function viewForm(formId) {
  window.location.href = "view_responses.php?form_id=" + formId;
}

// Delete form function
function deleteForm(formId) {
  if (
    confirm(
      "Are you sure you want to delete this form? All associated questions and responses will also be deleted."
    )
  ) {
    fetch("delete_form.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ form_id: formId }),
    })
      .then((response) => response.json())
      .then((data) => {
        if (data.success) {
          alert("Form deleted successfully!");
          fetchForms(); // Reload forms after deletion
        } else {
          alert("Error deleting form: " + data.error);
        }
      })
      .catch((error) => {
        console.error("Error:", error);
        alert("Error deleting form");
      });
  }
}

// Fetch forms with year filter
function fetchForms(year = "all") {
  fetch("get_forms.php?year=" + year)
    .then((res) => res.json())
    .then((forms) => {
      container.innerHTML = "";

      if (forms.length === 0) {
        container.innerHTML = `
          <div class="empty-state">
            <div class="empty-state-icon">📝</div>
            <h3>No Feedback Forms ${
              year === "all" ? "" : "for Year " + year
            }</h3>
            <p>${
              year === "all"
                ? "Create your first form using the + button."
                : "No forms found for this year."
            }</p>
          </div>`;
        return;
      }

      forms.forEach((form) => {
        const div = document.createElement("div");
        div.className = "form-card";
        div.dataset.year = form.year;

        // Format questions list
        const questionsList = form.questions
          .map((q) => `<li>${q.question_text}</li>`)
          .join("");

        // Show only first 3 questions with "and X more" if needed
        let questionsPreview = "";
        if (form.questions.length <= 3) {
          questionsPreview = questionsList;
        } else {
          questionsPreview =
            form.questions
              .slice(0, 3)
              .map((q) => `<li>${q.question_text}</li>`)
              .join("") + `<li>...and ${form.questions.length - 3} more</li>`;
        }

        div.innerHTML = `
          <div class="form-card-header">
            <h3>${form.subject}</h3>
            <p>${form.lecturer_name} | Year ${form.year}, Term ${form.term}</p>
          </div>
          <div class="form-card-questions">
            <h4>Questions Preview:</h4>
            <ul>${questionsPreview}</ul>
          </div>
          <div class="form-card-actions">
            <button class="view-btn" onclick="viewForm(${form.id})">View Responses</button>
            <button class="delete-btn" onclick="deleteForm(${form.id})">Delete Form</button>
          </div>
        `;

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
      console.error("Error fetching forms:", error);
    });
}

// Year filter functionality
document.querySelectorAll(".year-btn").forEach((btn) => {
  btn.addEventListener("click", function () {
    document
      .querySelectorAll(".year-btn")
      .forEach((b) => b.classList.remove("active"));
    this.classList.add("active");
    fetchForms(this.dataset.year);
  });
});

// Initial load
fetchForms();
