
<!DOCTYPE html>
<html lang="el">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Δημοτική Βιβλιοθήκη</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet"
      href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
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

    <main>

        <section class="hero">
            <h2>Καλώς ήρθατε στη Δημοτική Βιβλιοθήκη</h2>

            <p>Ανακαλύψτε τον κόσμο της γνώσης και της ανάγνωσης.</p>

            <a href="register.php" class="button">Γίνετε Μέλος</a>
        </section>

        <section class="about">

    <h2>Σχετικά με εμάς</h2>

    <div class="about-container">

        <img src="pictures/reading-room.png"
             alt="Χώρος ανάγνωσης βιβλιοθήκης"
             class="about-image">

        <div class="about-text">
            <p>
                Η δημοτική βιβλιοθήκη μας προσφέρει πρόσβαση
                σε βιβλία, εκπαιδευτικό υλικό και χώρους
                ανάγνωσης για όλα τα μέλη της κοινότητας.
            </p>

            <p>
                Στόχος μας είναι η προώθηση της γνώσης,
                της εκπαίδευσης και του πολιτισμού,
                μέσα από ένα φιλόξενο περιβάλλον.
            </p>
        </div>

    </div>

</section>

        <section class="services">
            <h2>Οι Υπηρεσίες μας</h2>

            <div class="service-container">

                <article class="service">
                    <h3>Κατάλογος Βιβλίων</h3>
                    <p>Εξερευνήστε τη συλλογή βιβλίων μας.</p>
                </article>

                <article class="service">
                    <h3>Κρατήσεις Βιβλίων</h3>
                    <p>Κρατήστε τα αγαπημένα σας βιβλία ηλεκτρονικά.</p>
                </article>

                <article class="service">
                    <h3>Δανεισμός Βιβλίων</h3>
                    <p>Δανειστείτε βιβλία από τη βιβλιοθήκη μας.</p>
                </article>

            </div>
        </section>

        <section class="location">
            <h2>Πού θα μας βρείτε</h2>
            <div id="map"></div>
        </section>

    </main>

    <footer>
        <p>&copy; 2026 Δημοτική Βιβλιοθήκη</p>
    </footer>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="js/map.js"></script>
</body>
</html>
