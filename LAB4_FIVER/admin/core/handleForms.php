<?php  
require_once '../classloader.php';

// AUTH
if (isset($_POST['loginUserBtn'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    if (!empty($email) && !empty($password) && $userObj->loginUser($email, $password)) {
        // Redirect based on user role
        if ($userObj->isAdmin()) {
            header('Location: ../index.php');
        } elseif ($userObj->isClient()) {
            header('Location: ../../client/index.php');
        } elseif ($userObj->isFreelancer()) {
            header('Location: ../../freelancer/index.php');
        } else {
            header('Location: ../index.php'); // Default to admin
        }
        exit;
    }
    $_SESSION['status'] = '400';
    $_SESSION['message'] = 'Invalid credentials';
    header('Location: ../login.php');
    exit;
}

if (isset($_POST['insertNewAdminBtn'])) {
    $username = htmlspecialchars(trim($_POST['username']));
    $email = htmlspecialchars(trim($_POST['email']));
    $contact_number = htmlspecialchars(trim($_POST['contact_number']));
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    if ($username && $email && $password && $confirm_password && $password === $confirm_password) {
        if (!$userObj->usernameExists($username) && $userObj->registerUser($username, $email, $password, $contact_number, 'fiverr_administrator')) {
            $_SESSION['status'] = '200';
            $_SESSION['message'] = 'Admin created. You can now login.';
            header('Location: ../login.php');
            exit;
        }
        $_SESSION['status'] = '400';
        $_SESSION['message'] = 'Registration failed or username taken.';
        header('Location: ../register.php');
        exit;
    }
    $_SESSION['status'] = '400';
    $_SESSION['message'] = 'Please complete the form correctly.';
    header('Location: ../register.php');
    exit;
}

if (isset($_GET['logoutUserBtn'])) {
    $userObj->logout();
    header('Location: ../login.php');
    exit;
}

// ADMIN-ONLY ACTIONS BELOW
if (!$userObj->isAdmin()) { header('Location: ../login.php'); exit; }

if (isset($_POST['insertCategoryBtn'])) {
    $category_name = trim($_POST['category_name']);
    if (!empty($category_name)) {
        $categoriesObj->addCategory($category_name);
        $_SESSION['status'] = '200';
        $_SESSION['message'] = 'Category added';
    }
    header('Location: ../categories.php');
    exit;
}

if (isset($_POST['insertSubcategoryBtn'])) {
    $category_id = intval($_POST['category_id']);
    $subcategory_name = trim($_POST['subcategory_name']);
    if ($category_id && !empty($subcategory_name)) {
        $categoriesObj->addSubcategory($category_id, $subcategory_name);
        $_SESSION['status'] = '200';
        $_SESSION['message'] = 'Subcategory added';
    }
    header('Location: ../categories.php');
    exit;
}

if (isset($_POST['deleteCategoryBtn'])) {
    $category_id = intval($_POST['category_id']);
    if ($category_id) {
        if ($categoriesObj->deleteCategory($category_id)) {
            $_SESSION['status'] = '200';
            $_SESSION['message'] = 'Category and all its subcategories deleted successfully';
        } else {
            $_SESSION['status'] = '400';
            $_SESSION['message'] = 'Error deleting category';
        }
    }
    header('Location: ../categories.php');
    exit;
}

if (isset($_POST['deleteSubcategoryBtn'])) {
    $subcategory_id = intval($_POST['subcategory_id']);
    if ($subcategory_id) {
        if ($categoriesObj->deleteSubcategory($subcategory_id)) {
            $_SESSION['status'] = '200';
            $_SESSION['message'] = 'Subcategory deleted successfully';
        } else {
            $_SESSION['status'] = '400';
            $_SESSION['message'] = 'Error deleting subcategory';
        }
    }
    header('Location: ../categories.php');
    exit;
}
?>

