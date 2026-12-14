
<?php

session_start();
require_once "config.php";

$error = "";

// Process login form
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    // Validate fields
    if ($email === "" || $password === "") {

        $error = "Παρακαλώ συμπληρώστε όλα τα πεδία.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Παρακαλώ εισάγετε έγκυρο email.";

    } else {

        // Find user in database
        $stmt = $conn->prepare(
            "SELECT user_id, username, password_hash, role_id
             FROM users WHERE email = ?"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        // Verify password
        if ($user && password_verify($password, $user["password_hash"])) {

            session_regenerate_id(true);

            // Store user information in session
            $_SESSION["user_id"] = $user["user_id"];
            $_SESSION["username"] = $user["username"];
            $_SESSION["role_id"] = $user["role_id"];

            $stmt->close();

            header("Location: dashboard.php");
            exit;

        } else {

            $error = "Λανθασμένο email ή κωδικός πρόσβασης.";
        }

        $stmt->close();
    }
}

?>

<!DOCTYPE html>
<html lang="el">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Σύνδεση - Δημοτική Βιβλιοθήκη</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <header>
        <nav>
            <h1>Δημοτική Βιβλιοθήκη</h1>

            <div class="nav-links">
                <a href="index.php">Αρχική</a>
                <a href="login.php">Σύνδεση</a>
                <a href="register.php">Εγγραφή</a>
            </div>
        </nav>
    </header>

    <main class="form-container">

        <h2>Σύνδεση Λογαριασμού</h2>

        <?php if ($error !== ""): ?>
            <p class="error-message">
                <?php echo htmlspecialchars($error); ?>
            </p>
        <?php endif; ?>

        <form method="POST" action="login.php" id="loginForm" novalidate>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>

            <label for="password">Κωδικός πρόσβασης</label>
            <input type="password" id="password"
                   name="password" required>

            <button type="submit" class="button">Σύνδεση</button>

        </form>

        <p class="form-link">
            Δεν έχετε λογαριασμό;
            <a href="register.php">Εγγραφείτε εδώ</a>
        </p>

    </main>

    <footer>
        <p>&copy; 2026 Δημοτική Βιβλιοθήκη</p>
    </footer>
    <script src="js/login-validation.js"></script>
</body>
</html>
