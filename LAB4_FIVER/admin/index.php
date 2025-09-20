<?php require_once 'classloader.php'; ?>
<?php if (!$userObj->isLoggedIn()) { header('Location: login.php'); exit; } ?>
<?php if (!$userObj->isAdmin()) { header('Location: ../client/index.php'); exit; } ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <title>Admin</title>
</head>
<body>
  <?php include 'includes/navbar.php'; ?>
  <div class="container py-5">
    <div class="row">
      <div class="col-md-12">
        <h1 class="mb-4">Welcome, <?php echo $_SESSION['username']; ?>!</h1>
        <p class="lead">Use the tools below to manage the marketplace.</p>
      </div>
      <div class="col-md-4">
        <div class="card mb-4 shadow-sm">
          <div class="card-body">
            <h4 class="card-title">Categories</h4>
            <p class="card-text">Add, view, and manage categories and subcategories.</p>
            <a href="categories.php" class="btn btn-primary">Manage Categories</a>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card mb-4 shadow-sm">
          <div class="card-body">
            <h4 class="card-title">Switch to Client</h4>
            <p class="card-text">Admins can submit offers as a client.</p>
            <a href="../client/index.php" class="btn btn-secondary">Go to Client Panel</a>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card mb-4 shadow-sm">
          <div class="card-body">
            <h4 class="card-title">Switch to Freelancer</h4>
            <p class="card-text">View proposals and freelancer tools.</p>
            <a href="../freelancer/index.php" class="btn btn-secondary">Go to Freelancer Panel</a>
          </div>
        </div>
      </div>
    </div>
    
    <!-- Categories and Subcategories Overview -->
    <div class="row mt-5">
      <div class="col-md-12">
        <h2 class="mb-4">Categories & Subcategories Overview</h2>
        <?php $categories = $categoriesObj->getAllWithSubcategoriesAndCounts(); ?>
        <?php foreach ($categories as $category) { ?>
        <div class="card mb-3">
          <div class="card-header">
            <h4><?php echo $category['category_name']; ?></h4>
          </div>
          <div class="card-body">
            <div class="row">
              <?php foreach ($category['subcategories'] as $subcategory) { ?>
              <div class="col-md-3 mb-2">
                <div class="card border-primary">
                  <div class="card-body text-center">
                    <h6 class="card-title"><?php echo $subcategory['subcategory_name']; ?></h6>
                    <p class="card-text">
                      <span class="badge badge-primary"><?php echo $subcategory['proposal_count']; ?> proposals</span>
                    </p>
                    <a href="../freelancer/index.php?subcategory_id=<?php echo $subcategory['subcategory_id']; ?>" class="btn btn-sm btn-outline-primary">View Proposals</a>
                  </div>
                </div>
              </div>
              <?php } ?>
            </div>
          </div>
        </div>
        <?php } ?>
      </div>
    </div>
  </div>
</body>
</html>

