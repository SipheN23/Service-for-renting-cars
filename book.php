<?php
$cars = require 'cars.php';
$ok = false; $msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $f = fn($k) => trim($_POST[$k] ?? '');
  $car = null;
  foreach ($cars as $c) if ($c['id'] == $f('car_id')) $car = $c;
  $s = strtotime($f('start')); $e = strtotime($f('end'));
  if (!$car) $msg = 'Please choose a car.';
  elseif ($f('name') === '' || $f('phone') === '' || !filter_var($f('email'), FILTER_VALIDATE_EMAIL)) $msg = 'Please fill in your name, phone and a valid email.';
  elseif (!$s || !$e || $e < $s || $s < strtotime('today')) $msg = 'Please choose valid dates. The return date cannot be before pick-up.';
  else {
    $days = max(1, (int)(($e - $s) / 86400));
    $total = $days * $car['price'];
    $booking = ['ref'=>strtoupper(substr(uniqid(),-6)),'car'=>$car['name'],'name'=>$f('name'),'email'=>$f('email'),'phone'=>$f('phone'),'start'=>$f('start'),'end'=>$f('end'),'days'=>$days,'total'=>$total,'made'=>date('c')];
    file_put_contents('bookings.txt', json_encode($booking).PHP_EOL, FILE_APPEND | LOCK_EX);
    $ok = true;
  }
} else $msg = 'No booking submitted.';
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Booking | Rent a Car</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css"></head>
<body class="plain">
<div class="result">
<?php if ($ok): ?>
  <h1>Booking received</h1>
  <p>Thank you, <?= htmlspecialchars($booking['name']) ?>. Your reference is <strong><?= $booking['ref'] ?></strong>.</p>
  <p><?= htmlspecialchars($booking['car']) ?><br><?= htmlspecialchars($booking['start']) ?> to <?= htmlspecialchars($booking['end']) ?> (<?= $days ?> day<?= $days>1?'s':'' ?>)</p>
  <p class="price">Total: R<?= number_format($total) ?></p>
  <p>We will contact you on <?= htmlspecialchars($booking['phone']) ?> to confirm.</p>
<?php else: ?>
  <h1>We could not complete your booking</h1>
  <p class="error"><?= htmlspecialchars($msg) ?></p>
<?php endif; ?>
  <a class="btn" href="index.php">Back to cars</a>
</div></body></html>
