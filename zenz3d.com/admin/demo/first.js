// script.js

document.getElementById("myForm").addEventListener("submit", function(event) {
    event.preventDefault(); // Prevent the form from submitting normally

    // Get form data (just for demo purposes)
    const name = document.getElementById("name").value;
    const email = document.getElementById("email").value;

    // Show the alert message
    const alertBox = document.getElementById("alert");
    const alertMessage = document.getElementById("alertMessage");

    // Check if form data is valid
    if (name && email) {
        alertMessage.textContent = "Form submitted successfully!";
        alertBox.classList.remove("error");
        alertBox.classList.add("success");
    } else {
        alertMessage.textContent = "Please fill in all fields!";
        alertBox.classList.remove("success");
        alertBox.classList.add("error");
        
    }

    // Show the alert and hide it after 3 seconds
    alertBox.style.display = "block";

    // Hide the alert after 3 seconds
    setTimeout(function() {
        alertBox.style.display = "none";
    }, 3000);
});
