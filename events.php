<?php
// session_start();
// $lang = $_SESSION['lang'] ?? 'en';
// $text = include "languages/$lang.php";

include 'header.php';
?>

<main class="events-page">

  <section class="event-hero">
    <h1>Taco Night: From Tortilla to Topping</h1>
      
      <?php
      $imagePath = "images/tacos.jpg";
      if (file_exists($imagePath)):
    ?>
      <div class="event-image-wrapper">
        <img
          src="<?= $imagePath ?>"
          alt="Freshly prepared tacos with tortillas, fillings, and toppings"
          class="event-image"
          loading="lazy"
        >
      </div>
    <?php endif; ?>
    <p class="event-subtitle">
      Learn how to make authentic tacos from scratch — tortillas, fillings, and fresh toppings.
    </p>
  </section>

  <section class="event-details">
    <div class="event-card">
      <h2>Event Details</h2>

      <ul>
        <li><strong>Date:</strong> Thursday, July 18</li>
        <li><strong>Time:</strong> 6:00 – 7:30 PM</li>
        <li><strong>Location:</strong> Prince Memorial Library Community Room</li>
        <li><strong>Ages:</strong> Adults (18+)</li>
        <li><strong>Cost:</strong> Free (Registration Required)</li>
      </ul>

      <a href="#" class="register-btn">Register Now</a>
    </div>

    <div class="event-description">
      <h2>About the Program</h2>
      <p>
        Join us for a hands-on cooking experience exploring Mexican cuisine.
        Participants will learn the basics of making tortillas, preparing classic taco
        fillings, and building balanced, flavorful toppings.
      </p>

      <p>
        This program is part of our <strong>Worldwide Cooking Series</strong>, celebrating
        global cultures through food and community learning.
      </p>
    </div>
  </section>

</main>

<?php include 'footer.php'; ?>
