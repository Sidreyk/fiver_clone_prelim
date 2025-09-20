<?php require_once 'classloader.php'; ?>
<?php 
if (!$userObj->isLoggedIn()) { header('Location: login.php'); }
if (!$userObj->isAdmin()) { header('Location: ../client/index.php'); }
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <title>Manage Categories</title>
</head>
<body>
  <?php include 'includes/navbar.php'; ?>
  <div class="container py-4">
    <h1>Manage Categories</h1>
    <?php  
    if (isset($_SESSION['message']) && isset($_SESSION['status'])) {
      if ($_SESSION['status'] == "200") {
        echo "<h5 style='color: green;'>{$_SESSION['message']}</h5>";
      } else {
        echo "<h5 style='color: red;'>{$_SESSION['message']}</h5>"; 
      }
    }
    unset($_SESSION['message']);
    unset($_SESSION['status']);
    ?>
    <div class="row">
      <div class="col-md-6">
        <div class="card mb-4"><div class="card-header">Add Category</div>
          <div class="card-body">
            <form action="core/handleForms.php" method="POST">
              <div class="form-group">
                <label>Category Name</label>
                <input type="text" class="form-control" name="category_name" required>
              </div>
              <button class="btn btn-primary" name="insertCategoryBtn">Add Category</button>
            </form>
          </div>
        </div>

        <div class="card mb-4"><div class="card-header">Add Subcategory</div>
          <div class="card-body">
            <form action="core/handleForms.php" method="POST">
              <div class="form-group">
                <label>Category</label>
                <select class="form-control" name="category_id" required>
                  <?php $cats = $categoriesObj->getCategories(); foreach($cats as $c){ ?>
                    <option value="<?php echo $c['category_id']; ?>"><?php echo $c['category_name']; ?></option>
                  <?php } ?>
                </select>
              </div>
              <div class="form-group">
                <label>Subcategory Name</label>
                <input type="text" class="form-control" name="subcategory_name" required>
              </div>
              <button class="btn btn-primary" name="insertSubcategoryBtn">Add Subcategory</button>
            </form>
          </div>
        </div>
      </div>
      <div class="col-md-6">
        <div class="card"><div class="card-header">Existing Categories</div>
          <div class="card-body">
            <?php $all = $categoriesObj->getAllWithSubcategories(); foreach ($all as $cat) { ?>
              <div class="card mb-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                  <h5 class="mb-0"><?php echo $cat['category_name']; ?></h5>
                  <form action="core/handleForms.php" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this category and all its subcategories?')">
                    <input type="hidden" name="category_id" value="<?php echo $cat['category_id']; ?>">
                    <button type="submit" class="btn btn-danger btn-sm" name="deleteCategoryBtn">Delete Category</button>
                  </form>
                </div>
                <div class="card-body">
                  <?php if (empty($cat['subcategories'])) { ?>
                    <p class="text-muted">No subcategories</p>
                  <?php } else { ?>
                    <ul class="list-group">
                      <?php foreach ($cat['subcategories'] as $sub) { ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                          <?php echo $sub['subcategory_name']; ?>
                          <form action="core/handleForms.php" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this subcategory?')">
                            <input type="hidden" name="subcategory_id" value="<?php echo $sub['subcategory_id']; ?>">
                            <button type="submit" class="btn btn-outline-danger btn-sm" name="deleteSubcategoryBtn">Delete</button>
                          </form>
                        </li>
                      <?php } ?>
                    </ul>
                  <?php } ?>
                </div>
              </div>
            <?php } ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>

