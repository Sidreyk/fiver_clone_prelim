<?php  
require_once 'Database.php';

class User extends Database {
    public function startSession() {
        if (session_status() == PHP_SESSION_NONE) { session_start(); }
    }

    public function usernameExists($username) {
        $sql = "SELECT COUNT(*) as username_count FROM fiverr_clone_users WHERE username = ?";
        $count = $this->executeQuerySingle($sql, [$username]);
        return $count && $count['username_count'] > 0;
    }

    public function registerUser($username, $email, $password, $contact_number, $role = 'fiverr_administrator') {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO fiverr_clone_users (username, email, password, role, contact_number) VALUES (?, ?, ?, ?, ?)";
        try {
            $this->executeNonQuery($sql, [$username, $email, $hashed_password, $role, $contact_number]);
            return true;
        } catch (\PDOException $e) { return false; }
    }

    public function loginUser($email, $password) {
        $sql = "SELECT user_id, username, password, role FROM fiverr_clone_users WHERE email = ?";
        $user = $this->executeQuerySingle($sql, [$email]);
        if ($user && password_verify($password, $user['password'])) {
            $this->startSession();
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['is_client'] = ($user['role'] === 'client');
            $_SESSION['is_freelancer'] = ($user['role'] === 'freelancer');
            $_SESSION['is_admin'] = ($user['role'] === 'fiverr_administrator');
            return true;
        }
        return false;
    }

    public function isLoggedIn() { $this->startSession(); return isset($_SESSION['user_id']); }
    public function isAdmin() { $this->startSession(); return !empty($_SESSION['is_admin']); }
    public function logout() { $this->startSession(); session_unset(); session_destroy(); }
}
?>

