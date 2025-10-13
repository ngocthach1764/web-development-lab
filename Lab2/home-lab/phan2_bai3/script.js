const daySelect = document.getElementById("day");
const monthSelect = document.getElementById("month");
const yearSelect = document.getElementById("year");

for (let i = 1; i <= 31; i++) {
  daySelect.innerHTML += `<option value="${i}">${i}</option>`;
}

const months = [
  "January","February","March","April","May","June",
  "July","August","September","October","November","December"
];
for (let i = 0; i < months.length; i++) {
  monthSelect.innerHTML += `<option value="${i+1}">${months[i]}</option>`;
} 

const currentYear = new Date().getFullYear();
for (let y = currentYear; y >= 1900; y--) {
  yearSelect.innerHTML += `<option value="${y}">${y}</option>`;
}

document.getElementById("registerForm").addEventListener("submit", function(e) {
  e.preventDefault();
  
  let isValid = true;
  document.getElementById("successMessage").textContent = "";

  function showError(id, message) {
    document.getElementById(id).textContent = message;
    if (message) isValid = false;
  }

  document.querySelectorAll("p[id$='Error']").forEach(p => p.textContent = "");

  const firstName = document.getElementById("firstName").value.trim();
  const lastName = document.getElementById("lastName").value.trim();
  const email = document.getElementById("email").value.trim();
  const password = document.getElementById("password").value.trim();
  const day = daySelect.value;
  const month = monthSelect.value;
  const year = yearSelect.value;
  const gender = document.querySelector("input[name='gender']:checked");
  const country = document.getElementById("country").value;
  const about = document.getElementById("about").value.trim();
  const terms = document.getElementById("terms").checked;

  if (firstName.length < 2 || firstName.length > 30)
    showError("firstNameError", "First name must be 2–30 characters.");

  if (lastName.length < 2 || lastName.length > 30)
    showError("lastNameError", "Last name must be 2–30 characters.");

  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  if (!emailRegex.test(email))
    showError("emailError", "Invalid email format.");

  if (password.length < 2 || password.length > 30)
    showError("passwordError", "Password must be 2–30 characters.");

  if (!day || !month || !year)
    showError("birthdayError", "Please select a complete birthday.");

  if (!gender)
    showError("genderError", "Please select a gender.");

  if (!country)
    showError("countryError", "Please select a country.");

  if (about.length > 10000)
    showError("aboutError", "About section exceeds 10000 characters.");

  if (!terms)
    showError("termsError", "You must agree to the terms.");

  if (isValid) {
    document.getElementById("successMessage").textContent = "Complete!";
    document.getElementById("registerForm").reset();
  }
});
