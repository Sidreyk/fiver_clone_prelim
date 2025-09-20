<?php require_once 'classloader.php'; ?>
<?php if (!$userObj->isLoggedIn()) { header('Location: login.php'); exit; } ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <title>User Profile</title>
</head>
<body>
  <?php include 'includes/navbar.php'; ?>
  <div class="container py-4">
    <h3>Profile</h3>
    <p>Coming soon...</p>
  </div>
</body>
</html>

