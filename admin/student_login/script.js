// Function to handle form submission
function login(event) {
  event.preventDefault(); // Prevent page reload

  // Get input values (in real app, you should validate these)
  const inputs = document.querySelectorAll(".input-group input");
  const studentID = inputs[0].value.trim();
  const password = inputs[1].value.trim();

  const message = document.getElementById("message");

  // Basic fake login logic (replace with real backend)
  if (studentID === "pratap123" && password === "password") {
    message.style.color = "limegreen";
    message.innerText = "✅ Login successful!";
  } else {
    message.style.color = "crimson";
    message.innerText = "❌ Invalid Student ID or Password.";
  }

  // Clear message after 3 seconds
  setTimeout(() => {
    message.innerText = "";
  }, 3000);
}
