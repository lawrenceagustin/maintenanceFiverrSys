<?php  

require_once 'Database.php';
class Category extends Database {

    public function createCategory($category_name, $description = '') {
        $sql = "INSERT INTO categories (category_name, description) VALUES (?, ?)";
        return $this->executeNonQuery($sql, [$category_name, $description]);
    }

    public function createSubcategory($category_id, $subcategory_name, $description = '') {
        $sql = "INSERT INTO subcategories (category_id, subcategory_name, description) VALUES (?, ?, ?)";
        return $this->executeNonQuery($sql, [$category_id, $subcategory_name, $description]);
    }

    public function getAllCategories() {
        $sql = "SELECT * FROM categories ORDER BY category_name ASC";
        return $this->executeQuery($sql);
    }

    public function getCategoryById($category_id) {
        $sql = "SELECT * FROM categories WHERE category_id = ?";
        return $this->executeQuerySingle($sql, [$category_id]);
    }

    public function getSubcategoriesByCategory($category_id) {
        $sql = "SELECT * FROM subcategories WHERE category_id = ? ORDER BY subcategory_name ASC";
        return $this->executeQuery($sql, [$category_id]);
    }

    public function getAllSubcategories() {
        $sql = "SELECT s.*, c.category_name FROM subcategories s 
                JOIN categories c ON s.category_id = c.category_id 
                ORDER BY c.category_name ASC, s.subcategory_name ASC";
        return $this->executeQuery($sql);
    }

    public function getSubcategoryById($subcategory_id) {
        $sql = "SELECT s.*, c.category_name FROM subcategories s 
                JOIN categories c ON s.category_id = c.category_id 
                WHERE s.subcategory_id = ?";
        return $this->executeQuerySingle($sql, [$subcategory_id]);
    }

    public function updateCategory($category_id, $category_name, $description = '') {
        $sql = "UPDATE categories SET category_name = ?, description = ? WHERE category_id = ?";
        return $this->executeNonQuery($sql, [$category_name, $description, $category_id]);
    }

    public function updateSubcategory($subcategory_id, $category_id, $subcategory_name, $description = '') {
        $sql = "UPDATE subcategories SET category_id = ?, subcategory_name = ?, description = ? WHERE subcategory_id = ?";
        return $this->executeNonQuery($sql, [$category_id, $subcategory_name, $description, $subcategory_id]);
    }

    public function deleteCategory($category_id) {
        $sql = "DELETE FROM subcategories WHERE category_id = ?";
        $this->executeNonQuery($sql, [$category_id]);
        
        $sql = "DELETE FROM categories WHERE category_id = ?";
        return $this->executeNonQuery($sql, [$category_id]);
    }

    public function deleteSubcategory($subcategory_id) {
        $sql = "DELETE FROM subcategories WHERE subcategory_id = ?";
        return $this->executeNonQuery($sql, [$subcategory_id]);
    }

    public function categoryNameExists($category_name, $exclude_id = null) {
        if ($exclude_id) {
            $sql = "SELECT COUNT(*) as count FROM categories WHERE category_name = ? AND category_id != ?";
            $result = $this->executeQuerySingle($sql, [$category_name, $exclude_id]);
        } else {
            $sql = "SELECT COUNT(*) as count FROM categories WHERE category_name = ?";
            $result = $this->executeQuerySingle($sql, [$category_name]);
        }
        return $result['count'] > 0;
    }

    public function subcategoryNameExists($subcategory_name, $category_id, $exclude_id = null) {
        if ($exclude_id) {
            $sql = "SELECT COUNT(*) as count FROM subcategories WHERE subcategory_name = ? AND category_id = ? AND subcategory_id != ?";
            $result = $this->executeQuerySingle($sql, [$subcategory_name, $category_id, $exclude_id]);
        } else {
            $sql = "SELECT COUNT(*) as count FROM subcategories WHERE subcategory_name = ? AND category_id = ?";
            $result = $this->executeQuerySingle($sql, [$subcategory_name, $category_id]);
        }
        return $result['count'] > 0;
    }
}
?>
