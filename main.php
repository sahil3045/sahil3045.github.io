<?php
session_start();
$isLoggedIn = isset($_SESSION['username']);

$credits = 0;
if ($isLoggedIn) {
    include('db.php');
    $stmt = $pdo->prepare("SELECT credits FROM users WHERE username = ?");
    $stmt->execute([$_SESSION['username']]);
    $credits = $stmt->fetchColumn();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Proton - Protein Rich Food Delivery</title>
  <link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;700&family=Poppins:wght@400;600&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="style.css" />
  <style>
    .credits-display {
      font-size: 14px;
      color: #444;
      margin-right: 16px;
      background-color: #FFECDF;
      padding: 6px 12px;
      border-radius: 12px;
      font-weight: 600;
    }
  </style>
</head>
<body>

  <!-- Header -->
  <div class="header">
    <div>
      <h2 class="logo">PROTON</h2>
      <h6 class="tagline">INDIA'S FIRST PROTEIN RICH FOOD DELIVERY APP</h6>
    </div>
    <div class="nav-buttons">
      <?php if ($isLoggedIn): ?>
        <span class="credits-display">💰 Rs <?php echo number_format($credits, 2); ?></span>
      <?php endif; ?>

      <?php if (!$isLoggedIn): ?>
        <a href="./login.html" class="cta-button login">Login</a>
      <?php else: ?>
        <form action="users.php" method="POST" style="display:inline;">
          <button type="submit" class="cta-button logout" style="background-color: #ccc; color: #333;">Users</button>
        </form>
      <?php endif; ?>

      <a href="menu.html" class="cta-button">ORDER NOW</a>
      <a href="faq.html" class="faq-link"><h5>FAQ</h5></a>
      <a href="user.html" class="user-icon" title="Profile">
        <svg xmlns="http://www.w3.org/2000/svg" height="24" width="24">
          <path d="M12 12c2.7 0 4.5-1.8 4.5-4.5S14.7 3 12 3 7.5 4.8 7.5 7.5 9.3 12 12 12zm0 1.5c-3 0-9 1.5-9 4.5V21h18v-3c0-3-6-4.5-9-4.5z"/>
        </svg>
      </a>
    </div>
  </div>

  <!-- Hero -->
  <section class="hero">
    <h1>Healthy. Tasty. Protein-Packed.</h1>
    <p>We deliver fresh, delicious protein-rich meals to fuel your day.</p>
    <a href="pro.html" class="cta-button">Go Pro Mode!</a>
  </section>

  <!-- Featured Meals -->
  <section class="featured" id="featured">
    <h2>Featured Dishes</h2>
    <div class="cards">
      <div class="card">
        <img src="https://source.unsplash.com/280x200/?chicken,grilled" alt="Grilled Chicken Bowl">
        <h4>Grilled Chicken Bowl</h4>
        <p>High-protein meal with grilled chicken, veggies & quinoa.</p>
      </div>
      <div class="card">
        <img src="https://source.unsplash.com/280x200/?tofu,salad" alt="Tofu Power Salad">
        <h4>Tofu Power Salad</h4>
        <p>Plant-based protein with crunchy greens and a zingy dressing.</p>
      </div>
      <div class="card">
        <img src="https://source.unsplash.com/280x200/?eggs,breakfast" alt="Protein-Packed Breakfast">
        <h4>Protein-Packed Breakfast</h4>
        <p>Start your day with eggs, beans, and whole grains.</p>
      </div>
    </div>
  </section>

</body>
</html>
