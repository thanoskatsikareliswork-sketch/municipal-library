// Registration form validation
const registerForm = document.getElementById("registerForm");

registerForm.addEventListener("submit", function(event) {

    const username = document.getElementById("username").value.trim();
    const email = document.getElementById("email").value.trim();
    const password = document.getElementById("password").value;
    const role = document.getElementById("role").value;
    const code = document.getElementById("registration_code").value.trim();

    // Check empty fields
    if (username === "" || email === "" || password === ""
        || role === "" || code === "") {

        alert("Παρακαλώ συμπληρώστε όλα τα πεδία.");
        event.preventDefault();
        return;
    }

    // Check password length
    if (password.length < 8) {
        alert("Ο κωδικός πρέπει να περιέχει τουλάχιστον 8 χαρακτήρες.");
        event.preventDefault();
        return;
    }

    // Check email format
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!emailPattern.test(email)) {
        alert("Παρακαλώ εισάγετε έγκυρο email.");
        event.preventDefault();
        return;
    }

});