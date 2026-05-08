let currentRole = "";

function showModal(role) {
  currentRole = role;
  const modal = document.getElementById("passcodeModal");
  const modalTitle = document.getElementById("modalTitle");
  const errorMessage = document.getElementById("errorMessage");

  if (role === "admin") {
    modalTitle.textContent = "Administrator - Enter Passcode";
  } else {
    modalTitle.textContent = "Student - Enter Passcode";
  }

  document.getElementById("passcodeInput").value = "";
  errorMessage.style.display = "none";
  modal.style.display = "flex";
}

function hideModal() {
  document.getElementById("passcodeModal").style.display = "none";
  currentRole = "";
}

function checkPasscode() {
  const passcode = document.getElementById("passcodeInput").value.trim();
  const errorMessage = document.getElementById("errorMessage");

  if (!passcode) {
    errorMessage.textContent = "Please enter a passcode.";
    errorMessage.style.display = "block";
    return;
  }

  if (currentRole === "admin" && passcode === "123123") {
    // Safe redirect
    window.location.href = "Admin.php";
  } else if (currentRole === "student" && passcode === "321321") {
    // Safe redirect
    window.location.href = "Student.php";
  } else {
    errorMessage.textContent = "Invalid passcode. Please try again.";
    errorMessage.style.display = "block";
    document.getElementById("passcodeInput").value = "";
  }
}

function cancel() {
  hideModal();
}

// Allow Enter key
document.addEventListener("DOMContentLoaded", function () {
  document
    .getElementById("passcodeInput")
    .addEventListener("keypress", function (event) {
      if (event.key === "Enter") {
        checkPasscode();
      }
    });

  // Check for error messages in URL parameters
  const urlParams = new URLSearchParams(window.location.search);
  const error = urlParams.get("error");
  if (error) {
    const errorMessage = document.getElementById("errorMessage");
    if (error === "invalid_admin") {
      errorMessage.textContent =
        "Invalid administrator passcode. Please try again.";
    } else if (error === "invalid_student") {
      errorMessage.textContent = "Invalid student passcode. Please try again.";
    }
    errorMessage.style.display = "block";
  }
});

// Close modal when clicking outside
window.onclick = function (event) {
  const modal = document.getElementById("passcodeModal");
  if (event.target === modal) {
    hideModal();
  }
};
