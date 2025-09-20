<?php require_once 'classloader.php'; ?>
<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
  exit;
}

if (!($userObj->isClient() || $userObj->isAdmin())) {
  header("Location: ../freelancer/index.php");
  exit;
} 
?>
<!doctype html>
  <html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <style>
      body {
        font-family: "Arial";
      }
    </style>
  </head>
  <body>
    <?php include 'includes/navbar.php'; ?>
    <div class="container-fluid">
      <div class="display-4 text-center">Hello there and welcome! Here are all the submitted project offers!</div>
      <div class="row justify-content-center">
        <div class="col-md-12">
          <?php $userOffers = $offerObj->getOffersByUserID($_SESSION['user_id']); ?>
          <?php if (empty($userOffers)) { ?>
            <div class="card shadow mt-4 mb-4">
              <div class="card-body text-center">
                <h3>No offers submitted yet</h3>
                <p>You haven't submitted any offers to freelancers yet.</p>
                <a href="index.php" class="btn btn-primary">Browse Proposals</a>
              </div>
            </div>
          <?php } else { ?>
            <?php foreach ($userOffers as $offer) { ?>
            <div class="card shadow mt-4 mb-4">
              <div class="card-body">
                <div class="row">
                  <div class="col-md-6">
                    <h3>Your Offer</h3>
                    <p><strong>Description:</strong> <?php echo $offer['description']; ?></p>
                    <p><strong>Submitted:</strong> <?php echo $offer['offer_date_added']; ?></p>
                    <div class="mb-2">
                      <span class="badge badge-primary"><?php echo $offer['category_name']; ?></span>
                      <?php if (!empty($offer['subcategory_name'])) { ?>
                        <span class="badge badge-secondary"><?php echo $offer['subcategory_name']; ?></span>
                      <?php } ?>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <h3>Proposal Details</h3>
                    <img src="<?php echo '../images/' . $offer['proposal_image']; ?>" class="img-fluid mb-3" alt="">
                    <p><strong>Description:</strong> <?php echo $offer['proposal_description']; ?></p>
                    <p><strong>Price Range:</strong> <?php echo number_format($offer['min_price']) . " - " . number_format($offer['max_price']); ?> PHP</p>
                    <p><strong>Freelancer:</strong> <?php echo $offer['username']; ?></p>
                  </div>
                </div>
              </div>
            </div>
            <?php } ?>
          <?php } ?>
        </div>
      </div>
    </div>
  </body>
</html>