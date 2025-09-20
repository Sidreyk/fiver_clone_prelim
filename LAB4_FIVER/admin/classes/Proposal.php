<?php  
require_once 'Database.php';

class Proposal extends Database {
    public function getProposals($id = null) {
        if ($id) {
            $sql = "SELECT * FROM Proposals JOIN fiverr_clone_users on Proposals.user_id = fiverr_clone_users.user_id WHERE Proposal_id = ?";
            return $this->executeQuerySingle($sql, [$id]);
        }
        $sql = "SELECT Proposals.*, fiverr_clone_users.*, 
                Proposals.date_added AS proposals_date_added,
                categories.category_name, subcategories.subcategory_name
                FROM Proposals 
                JOIN fiverr_clone_users ON Proposals.user_id = fiverr_clone_users.user_id
                LEFT JOIN categories ON Proposals.category_id = categories.category_id
                LEFT JOIN subcategories ON Proposals.subcategory_id = subcategories.subcategory_id
                ORDER BY Proposals.date_added DESC";
        return $this->executeQuery($sql);
    }

    public function getProposalsBySubcategory($subcategory_id) {
        $sql = "SELECT Proposals.*, fiverr_clone_users.*, 
                Proposals.date_added AS proposals_date_added,
                categories.category_name, subcategories.subcategory_name
                FROM Proposals 
                JOIN fiverr_clone_users ON Proposals.user_id = fiverr_clone_users.user_id
                LEFT JOIN categories ON Proposals.category_id = categories.category_id
                LEFT JOIN subcategories ON Proposals.subcategory_id = subcategories.subcategory_id
                WHERE Proposals.subcategory_id = ?
                ORDER BY Proposals.date_added DESC";
        return $this->executeQuery($sql, [$subcategory_id]);
    }

    public function getProposalsByCategory($category_id) {
        $sql = "SELECT Proposals.*, fiverr_clone_users.*, 
                Proposals.date_added AS proposals_date_added,
                categories.category_name, subcategories.subcategory_name
                FROM Proposals 
                JOIN fiverr_clone_users ON Proposals.user_id = fiverr_clone_users.user_id
                LEFT JOIN categories ON Proposals.category_id = categories.category_id
                LEFT JOIN subcategories ON Proposals.subcategory_id = subcategories.subcategory_id
                WHERE Proposals.category_id = ?
                ORDER BY Proposals.date_added DESC";
        return $this->executeQuery($sql, [$category_id]);
    }
}
?>

