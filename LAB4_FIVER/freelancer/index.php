<?php require_once 'classloader.php'; ?>
<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
}

// Admins can assume client role; still allow viewing freelancer page if desired.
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
      <div class="display-4 text-center">Hello there and welcome! <span class="text-success"><?php echo $_SESSION['username']; ?></span>. Add Proposal Here!</div>
      <div class="row">
        <div class="col-md-5">
          <div class="card mt-4 mb-4">
            <div class="card-body">
              <form action="core/handleForms.php" method="POST" enctype="multipart/form-data">
                <div class="card-body">
                  <?php  
                  if (isset($_SESSION['message']) && isset($_SESSION['status'])) {

                    if ($_SESSION['status'] == "200") {
                      echo "<h1 style='color: green;'>{$_SESSION['message']}</h1>";
                    }

                    else {
                      echo "<h1 style='color: red;'>{$_SESSION['message']}</h1>"; 
                    }

                  }
                  unset($_SESSION['message']);
                  unset($_SESSION['status']);
                  ?>
                  <h1 class="mb-4 mt-4">Add Proposal Here!</h1>
                  <div class="form-group">
                    <label for="exampleInputEmail1">Description</label>
                    <input type="text" class="form-control" name="description" required>
                  </div>
                  <div class="form-group">
                    <label for="exampleInputEmail1">Minimum Price</label>
                    <input type="number" class="form-control" name="min_price" required>
                  </div>
                  <div class="form-group">
                    <label for="exampleInputEmail1">Max Price</label>
                    <input type="number" class="form-control" name="max_price" required>
                  </div>
                  <div class="form-group">
                    <label for="exampleInputEmail1">Image</label>
                    <input type="file" class="form-control" name="image">
                  </div>
                  <div class="form-group">
                    <label>Category</label>
                    <select name="category_id" id="categorySelect" class="form-control" required>
                      <option value="">Select a Category</option>
                      <?php $cats = $categoriesObj->getCategories(); foreach($cats as $cat){ ?>
                        <option value="<?php echo $cat['category_id']; ?>"><?php echo $cat['category_name']; ?></option>
                      <?php } ?>
                    </select>
                  </div>
                  
                  <div class="form-group">
                    <label>Subcategory</label>
                    <select name="subcategory_id" id="subcategorySelect" class="form-control" required>
                      <option value="">Select a Subcategory</option>
                    </select>
                  </div>
                  
                  <div class="form-group">
                    <input type="submit" class="btn btn-primary float-right mt-4" name="insertNewProposalBtn">
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
        <div class="col-md-7">
          <?php 
            $getProposals = [];
            $subcategoryInfo = null;
            if (isset($_GET['subcategory_id']) && intval($_GET['subcategory_id'])) {
              $getProposals = $proposalObj->getProposalsBySubcategory(intval($_GET['subcategory_id']));
              // Get subcategory info for display
              $subcategoryInfo = $categoriesObj->getSubcategoriesByCategory($_GET['subcategory_id'] ?? 0);
              if (!empty($getProposals)) {
                echo "<h3 class='mb-4'>Proposals in: " . $getProposals[0]['subcategory_name'] . " (" . $getProposals[0]['category_name'] . ")</h3>";
                echo "<a href='index.php' class='btn btn-secondary mb-3'>← Back to All Proposals</a>";
              }
            } elseif (isset($_GET['category_id']) && intval($_GET['category_id'])) {
              $getProposals = $proposalObj->getProposalsByCategory(intval($_GET['category_id']));
              if (!empty($getProposals)) {
                echo "<h3 class='mb-4'>Proposals in: " . $getProposals[0]['category_name'] . "</h3>";
                echo "<a href='index.php' class='btn btn-secondary mb-3'>← Back to All Proposals</a>";
              }
            } else {
              $getProposals = $proposalObj->getProposals();
              echo "<h3 class='mb-4'>All Proposals</h3>";
            }
          ?>
          <?php foreach ($getProposals as $proposal) { ?>
          <div class="card shadow mt-4 mb-4">
            <div class="card-body">
              <h2><a href="other_profile_view.php?user_id=<?php echo $proposal['user_id']; ?>"><?php echo $proposal['username']; ?></a></h2>
              <img src="<?php echo '../images/' . $proposal['image']; ?>" alt="">
              <p class="mt-4"><i><?php echo $proposal['proposals_date_added']; ?></i></p>
              <p class="mt-2"><?php echo $proposal['description']; ?></p>
              <div class="mb-2">
                <span class="badge badge-primary"><?php echo $proposal['category_name']; ?></span>
                <?php if (!empty($proposal['subcategory_name'])) { ?>
                  <span class="badge badge-secondary"><?php echo $proposal['subcategory_name']; ?></span>
                <?php } ?>
              </div>
              <h4><i><?php echo number_format($proposal['min_price']) . " - " . number_format($proposal['max_price']); ?> PHP</i></h4>
              <div class="float-right">
                <a href="#">Check out services</a>
              </div>
            </div>
          </div>
          <?php } ?>
        </div>
      </div>
    </div>
    
    <script>
      // Handle dynamic subcategory loading
      $('#categorySelect').on('change', function() {
        var categoryId = $(this).val();
        var subcategorySelect = $('#subcategorySelect');
        
        // Clear existing options
        subcategorySelect.html('<option value="">Select a Subcategory</option>');
        
        if (categoryId) {
          // Make AJAX request to get subcategories
          $.ajax({
            url: 'core/handleForms.php',
            method: 'GET',
            data: { action: 'get_subcategories', category_id: categoryId },
            dataType: 'json',
            success: function(response) {
              if (response.success) {
                $.each(response.subcategories, function(index, subcategory) {
                  subcategorySelect.append('<option value="' + subcategory.subcategory_id + '">' + subcategory.subcategory_name + '</option>');
                });
              }
            },
            error: function() {
              console.log('Error loading subcategories');
            }
          });
        }
      });
    </script>
  </body>
</html>