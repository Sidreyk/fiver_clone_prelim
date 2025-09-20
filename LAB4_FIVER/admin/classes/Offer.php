<?php  
require_once 'Database.php';

class Offer extends Database {
    public function getOffersByProposalID($proposal_id) {
        $sql = "SELECT offers.*, fiverr_clone_users.*, offers.date_added AS offer_date_added
                FROM offers JOIN fiverr_clone_users ON offers.user_id = fiverr_clone_users.user_id
                WHERE proposal_id = ? ORDER BY offers.date_added DESC";
        return $this->executeQuery($sql, [$proposal_id]);
    }
}
?>

