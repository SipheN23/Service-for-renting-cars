<?php $cars = require 'cars.php'; $types = array_unique(array_column($cars, 'type')); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Rent a Car</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>
<header class="nav">
  <a class="logo" href="#top">Rent a Car</a>
  <nav><a href="#cars">Cars</a><a href="#how">How it works</a><a href="#contact">Contact</a></nav>
</header>

<section class="hero" id="top">
  <div class="hero-text">
    <h1>Pick a car. Pick your dates. Drive.</h1>
    <p>Affordable car rental with no hidden fees. Book online in under a minute.</p>
    <a class="btn" href="#cars">Browse cars</a>
  </div>
  <svg class="hero-car" viewBox="0 0 200 80" aria-hidden="true"><path d="M10 58h180v-8c0-6-4-10-10-12l-28-6-22-18H78L56 32l-36 6c-6 1-10 6-10 12z" fill="#fff"/><circle cx="52" cy="60" r="14" fill="#0a1f44"/><circle cx="148" cy="60" r="14" fill="#0a1f44"/><circle cx="52" cy="60" r="6" fill="#fff"/><circle cx="148" cy="60" r="6" fill="#fff"/></svg>
</section>

<main>
  <section id="cars" class="section">
    <h2>Choose your car</h2>
    <div class="filters" role="group" aria-label="Filter by car type">
      <button class="chip active" data-type="All">All</button>
      <?php foreach ($types as $t): ?><button class="chip" data-type="<?= htmlspecialchars($t) ?>"><?= htmlspecialchars($t) ?></button><?php endforeach; ?>
    </div>
    <div class="grid">
      <?php foreach ($cars as $c): ?>
      <article class="card" data-type="<?= htmlspecialchars($c['type']) ?>">
        <div class="card-top"><span class="tag"><?= htmlspecialchars($c['type']) ?></span></div>
        <h3><?= htmlspecialchars($c['name']) ?></h3>
        <p class="specs"><?= $c['seats'] ?> seats, <?= $c['gear'] ?></p>
        <p class="price">R<?= number_format($c['price']) ?> <small>per day</small></p>
        <button class="btn full book-btn" data-id="<?= $c['id'] ?>" data-name="<?= htmlspecialchars($c['name']) ?>" data-price="<?= $c['price'] ?>">Book this car</button>
      </article>
      <?php endforeach; ?>
    </div>
  </section>

  <section id="how" class="section alt">
    <h2>How it works</h2>
    <ol class="steps">
      <li><strong>Choose a car</strong> that fits your trip and budget.</li>
      <li><strong>Enter your dates</strong> and details to see your total price.</li>
      <li><strong>Collect and go.</strong> We will confirm your booking by phone or email.</li>
    </ol>
  </section>
</main>

<footer id="contact" class="footer">
  <p><strong>Rent a Car</strong> | Phone: 011 000 0000 | Email: hello@rentacar.example</p>
  <p>&copy; <?= date('Y') ?> Rent a Car. All rights reserved.</p>
</footer>

<div class="modal" id="modal" hidden>
  <div class="dialog" role="dialog" aria-modal="true" aria-labelledby="mtitle">
    <button class="close" id="close" aria-label="Close">&times;</button>
    <h2 id="mtitle">Book</h2>
    <form action="book.php" method="post" id="form" novalidate>
      <input type="hidden" name="car_id" id="car_id">
      <label>Full name<input name="name" required></label>
      <label>Email<input type="email" name="email" required></label>
      <label>Phone<input type="tel" name="phone" required></label>
      <div class="row">
        <label>Pick-up date<input type="date" name="start" id="start" required></label>
        <label>Return date<input type="date" name="end" id="end" required></label>
      </div>
      <p class="total" id="total">Select your dates to see the total.</p>
      <p class="error" id="error" role="alert"></p>
      <button class="btn full" type="submit">Confirm booking</button>
    </form>
  </div>
</div>
<script src="script.js"></script>
</body>
</html>
