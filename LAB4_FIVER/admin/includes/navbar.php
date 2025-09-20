<nav class="navbar navbar-expand-lg navbar-dark p-4" style="background-color: #0a3d62;">
  <a class="navbar-brand" href="index.php">Admin Panel</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav">
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          Categories
        </a>
        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
          <?php $cats = $categoriesObj->getAllWithSubcategoriesAndCounts(); foreach($cats as $cat){ ?>
            <a class="dropdown-item font-weight-bold" href="../freelancer/index.php?category_id=<?php echo $cat['category_id']; ?>"><?php echo $cat['category_name']; ?></a>
            <?php foreach($cat['subcategories'] as $sub){ ?>
              <a class="dropdown-item pl-4" href="../freelancer/index.php?subcategory_id=<?php echo $sub['subcategory_id']; ?>">
                <?php echo $sub['subcategory_name']; ?> 
                <span class="badge badge-primary ml-2"><?php echo $sub['proposal_count']; ?></span>
              </a>
            <?php } ?>
            <div class="dropdown-divider"></div>
          <?php } ?>
        </div>
      </li>
      <li class="nav-item"><a class="nav-link" href="categories.php">Manage Categories</a></li>
      <li class="nav-item"><a class="nav-link" href="../client/index.php">Client Panel</a></li>
      <li class="nav-item"><a class="nav-link" href="../freelancer/index.php">Freelancer Panel</a></li>
      <li class="nav-item">
        <a class="nav-link" href="core/handleForms.php?logoutUserBtn=1">Logout</a>
      </li>
    </ul>
  </div>
</nav>
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>