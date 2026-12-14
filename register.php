
<?php

require_once "config.php";

$error = "";
$success = "";

// Process registration form
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $role = $_POST["role"] ?? "";
    $code = trim($_POST["registration_code"] ?? "");

    // Validate empty fields
    if ($username === "" || $email === "" || $password === ""
        || $role === "" || $code === "") {

        $error = "Παρακαλώ συμπληρώστε όλα τα πεδία.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)
        || strlen($email) > 255) {

        $error = "Παρακαλώ εισάγετε έγκυρο email.";

    } elseif (mb_strlen($username) > 50) {

        $error = "Το όνομα χρήστη είναι πολύ μεγάλο.";

    } elseif (mb_strlen($password) < 8 || strlen($password) > 72
        || str_contains($password, "\0")) {

        $error = "Ο κωδικός πρέπει να έχει τουλάχιστον 8 χαρακτήρες και έως 72 bytes.";

    } elseif ($role !== "1" && $role !== "2") {

        $error = "Μη έγκυρος ρόλος χρήστη.";

    } elseif ($role === "1" && $code !== "MEMB2026") {

        $error = "Λανθασμένος κωδικός εγγραφής μέλους.";

    } elseif ($role === "2" && $code !== "LIBR2026") {

        $error = "Λανθασμένος κωδικός εγγραφής βιβλιοθηκονόμου.";

    } else {

        // Check existing users
        $stmt = $conn->prepare(
            "SELECT user_id FROM users WHERE email = ? OR username = ?"
        );

        $stmt->bind_param("ss", $email, $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {

            $error = "Το email ή το όνομα χρήστη χρησιμοποιείται ήδη.";
            $stmt->close();

        } else {

            $stmt->close();

            // Hash password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $roleId = (int) $role;

            // Insert new user
            $stmt = $conn->prepare(
                "INSERT INTO users (username, email, password_hash, role_id)
                 VALUES (?, ?, ?, ?)"
            );

            $stmt->bind_param("sssi", $username, $email, $hashedPassword, $roleId);

            try {
                $stmt->execute();
                $success = "Η εγγραφή ολοκληρώθηκε επιτυχώς!";
            } catch (mysqli_sql_exception $e) {
                if ($e->getCode() === 1062) {
                    $error = "Το email ή το όνομα χρήστη χρησιμοποιείται ήδη.";
                } else {
                    $error = "Παρουσιάστηκε σφάλμα κατά την εγγραφή.";
                }
            }

            $stmt->close();
        }
    }
}

?>

<!DOCTYPE html>
<html lang="el">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Εγγραφή - Δημοτική Βιβλιοθήκη</title>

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

        <h2>Δημιουργία Λογαριασμού</h2>

        <?php if ($error !== ""): ?>
    <p class="error-message">
        <?php echo htmlspecialchars($error); ?>
    </p>
<?php endif; ?>

<?php if ($success !== ""): ?>
    <p class="success-message">
        <?php echo htmlspecialchars($success); ?>
    </p>
<?php endif; ?>

        <form method="POST" action="register.php" id="registerForm" novalidate>

            <label for="username">Όνομα χρήστη</label>
            <input type="text" id="username" name="username"
                   maxlength="50" required>

            <label for="email">Email</label>
            <input type="email" id="email" name="email"
                   maxlength="255" required>

            <label for="password">Κωδικός πρόσβασης</label>
            <input type="password" id="password" name="password"
                   minlength="8" required>

            <label for="role">Επιλογή ρόλου</label>
            <select id="role" name="role" required>
                <option value="">Επιλέξτε ρόλο</option>
                <option value="1">Μέλος</option>
                <option value="2">Βιβλιοθηκονόμος</option>
            </select>

            <label for="registration_code">Κωδικός εγγραφής</label>
            <input type="password" id="registration_code"
                   name="registration_code" required>

            <button type="submit" class="button">Εγγραφή</button>

        </form>

        <p class="form-link">
            Έχετε ήδη λογαριασμό;
            <a href="login.php">Συνδεθείτε εδώ</a>
        </p>

    </main>

    <footer>
        <p>&copy; 2026 Δημοτική Βιβλιοθήκη</p>
    </footer>

    <script src="js/validation.js"></script>

</body>
</html>
