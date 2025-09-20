<?php require_once 'classloader.php'; ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <title>Create Admin</title>
</head>
<body>
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-7">
        <div class="card shadow">
          <div class="card-header"><h4>Create Admin Account</h4></div>
          <div class="card-body">
            <?php  
              if (isset($_SESSION['message']) && isset($_SESSION['status'])) {
                $color = $_SESSION['status'] == '200' ? 'green' : 'red';
                echo "<p style='color: $color'>{$_SESSION['message']}</p>";
                unset($_SESSION['message']); unset($_SESSION['status']);
              }
            ?>
            <form action="core/handleForms.php" method="POST">
              <div class="form-group"><label>Username</label><input type="text" class="form-control" name="username" required></div>
              <div class="form-group"><label>Email</label><input type="email" class="form-control" name="email" required></div>
              <div class="form-group"><label>Contact Number</label><input type="text" class="form-control" name="contact_number"></div>
              <div class="form-group"><label>Password</label><input type="password" class="form-control" name="password" required></div>
              <div class="form-group"><label>Confirm Password</label><input type="password" class="form-control" name="confirm_password" required></div>
              <button class="btn btn-primary" name="insertNewAdminBtn">Create Admin</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>

