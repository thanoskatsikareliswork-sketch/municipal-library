
<?php

session_start();

// Check if user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION["username"];
$roleId = (int) $_SESSION["role_id"];

// Check user role
if ($roleId === 1) {
    $roleName = "Μέλος";
} elseif ($roleId === 2) {
    $roleName = "Βιβλιοθηκονόμος";
} else {
    http_response_code(403);
    exit("Forbidden Action");
}

?>

<!DOCTYPE html>
<html lang="el">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Πίνακας Ελέγχου - Δημοτική Βιβλιοθήκη</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <header>
        <nav>
            <h1>Δημοτική Βιβλιοθήκη</h1>

            <div class="nav-links">
                <a href="logout.php">Αποσύνδεση</a>
            </div>
        </nav>
    </header>

    <div class="dashboard-container">

        <aside class="sidebar">

            <h3>Μενού</h3>

            <a href="dashboard.php">Κεντρική σελίδα</a>

            <?php if ($roleId === 1): ?>

                <a href="member/catalogue.php">
                    Κατάλογος βιβλίων
                </a>

                <a href="member/reservations.php">
                    Οι κρατήσεις μου
                </a>

                <a href="member/loans.php">
                    Οι δανεισμοί μου
                </a>

            <?php elseif ($roleId === 2): ?>

                <a href="librarian/books.php">
                    Διαχείριση βιβλίων
                </a>

                <a href="librarian/reservations.php">
                    Διαχείριση κρατήσεων
                </a>

                <a href="librarian/loans.php">
                    Διαχείριση δανεισμών
                </a>

            <?php endif; ?>

        </aside>

        <main class="dashboard-content">

            <h2>
                Καλώς ήρθες,
                <?php echo htmlspecialchars($username); ?>!
            </h2>

            <p>
                Ρόλος:
                <?php echo htmlspecialchars($roleName); ?>
            </p>

            <div class="dashboard-card">

                <h3>Πίνακας Ελέγχου</h3>

                <p>
                    Καλώς ήρθατε στο σύστημα διαχείρισης
                    της δημοτικής βιβλιοθήκης.
                    Χρησιμοποιήστε το μενού για να
                    περιηγηθείτε στις διαθέσιμες λειτουργίες.
                </p>

            </div>

        </main>

    </div>

    <footer>
        <p>&copy; 2026 Δημοτική Βιβλιοθήκη</p>
    </footer>

</body>
</html>
