<?php
// session_start();

// $lang = $_GET['lang'] ?? $_SESSION['lang'] ?? 'en';
// $_SESSION['lang'] = $lang;

// $langFile = "../languages/$lang.php";
// $text = file_exists($langFile)
//   ? include $langFile
//   : include "languages/en.php";

include 'header.php';
?>

<main>
  <section class="hero">
    <h1>Taco Night Fiesta!</h1>
    <p>Join us for a fun evening of tacos, music, and community at the library.</p>
    <a href="events.php" class="btn">View Events</a>
  </section>
</main>

<?php include 'footer.php'; ?>
