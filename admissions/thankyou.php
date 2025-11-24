<?php
// admissions/thankyou.php
error_reporting(0);
$track = trim($_GET['track'] ?? '');
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Thank you — UGHE Admissions</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="../vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg-light">
<div class="container py-5">
  <div class="bg-white p-4 rounded shadow-sm">
    <h3>Thank you for your application</h3>
    <?php if ($track): ?>
      <p>Your tracking ID is:</p>
      <p class="fs-4"><strong><?php echo htmlspecialchars($track, ENT_QUOTES, 'UTF-8'); ?></strong></p>
      <a class="btn btn-primary" href="status.php?track=<?php echo urlencode($track); ?>">Check Application Status</a>
    <?php else: ?>
      <p>Your application has been received.</p>
      <a class="btn btn-primary" href="status.php">Check Application Status</a>
    <?php endif; ?>
  </div>
</div>
</body>
</html>
