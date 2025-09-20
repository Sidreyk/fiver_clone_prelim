<?php  
require_once 'Database.php';

class Categories extends Database {
    public function addCategory($category_name) {
        $sql = "INSERT INTO categories (category_name) VALUES (?)";
        return $this->executeNonQuery($sql, [$category_name]);
    }

    public function addSubcategory($category_id, $subcategory_name) {
        $sql = "INSERT INTO subcategories (category_id, subcategory_name) VALUES (?, ?)";
        return $this->executeNonQuery($sql, [$category_id, $subcategory_name]);
    }

    public function getCategories() {
        $sql = "SELECT * FROM categories ORDER BY category_name";
        return $this->executeQuery($sql);
    }

    public function getSubcategoriesByCategory($category_id) {
        $sql = "SELECT * FROM subcategories WHERE category_id = ? ORDER BY subcategory_name";
        return $this->executeQuery($sql, [$category_id]);
    }

    public function getAllWithSubcategories() {
        $categories = $this->getCategories();
        foreach ($categories as &$cat) {
            $cat['subcategories'] = $this->getSubcategoriesByCategory($cat['category_id']);
        }
        return $categories;
    }

    public function getSubcategoryProposalCount($subcategory_id) {
        $sql = "SELECT COUNT(*) as count FROM proposals WHERE subcategory_id = ?";
        $result = $this->executeQuerySingle($sql, [$subcategory_id]);
        return $result['count'];
    }

    public function getAllWithSubcategoriesAndCounts() {
        $categories = $this->getCategories();
        foreach ($categories as &$cat) {
            $cat['subcategories'] = $this->getSubcategoriesByCategory($cat['category_id']);
            foreach ($cat['subcategories'] as &$sub) {
                $sub['proposal_count'] = $this->getSubcategoryProposalCount($sub['subcategory_id']);
            }
        }
        return $categories;
    }

    public function deleteCategory($category_id) {
        // First delete all subcategories in this category
        $sql = "DELETE FROM subcategories WHERE category_id = ?";
        $this->executeNonQuery($sql, [$category_id]);
        
        // Then delete the category
        $sql = "DELETE FROM categories WHERE category_id = ?";
        return $this->executeNonQuery($sql, [$category_id]);
    }

    public function deleteSubcategory($subcategory_id) {
        $sql = "DELETE FROM subcategories WHERE subcategory_id = ?";
        return $this->executeNonQuery($sql, [$subcategory_id]);
    }
}
?>

