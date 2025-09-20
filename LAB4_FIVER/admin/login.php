<?php require_once 'classloader.php'; ?>
<?php if ($userObj->isLoggedIn() && $userObj->isAdmin()) { header('Location: index.php'); exit; } ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <title>Admin Login</title>
  <style>body{font-family: Arial}</style>
  </head>
<body>
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-5">
        <div class="card shadow">
          <div class="card-header"><h4>Admin Login</h4></div>
          <div class="card-body">
            <?php  
              if (isset($_SESSION['message']) && isset($_SESSION['status'])) {
                $color = $_SESSION['status'] == '200' ? 'green' : 'red';
                echo "<p style='color: $color'>{$_SESSION['message']}</p>";
                unset($_SESSION['message']); unset($_SESSION['status']);
              }
            ?>
            <form action="core/handleForms.php" method="POST">
              <div class="form-group"><label>Email</label><input type="email" class="form-control" name="email" required></div>
              <div class="form-group"><label>Password</label><input type="password" class="form-control" name="password" required></div>
              <p>Don't have an account yet? You may <a href="register.php"> register here!</a></p>
              <button class="btn btn-primary" name="loginUserBtn">Login</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>

