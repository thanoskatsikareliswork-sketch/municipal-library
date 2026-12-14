const loginForm = document.getElementById("loginForm");

loginForm.addEventListener("submit", function(event) {

    const email = document.getElementById("email").value.trim();
    const password = document.getElementById("password").value;

    // Check empty fields
    if (email === "" || password === "") {

        alert("Παρακαλώ συμπληρώστε όλα τα πεδία.");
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