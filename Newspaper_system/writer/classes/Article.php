<?php  

require_once 'Database.php';
require_once 'User.php';

/**
 * Class for handling Article-related operations.
 * Inherits CRUD methods from the Database class.
 */
class Article extends Database {

    /**
     * Creates a new article.
     */
    public function createArticle($title, $content, $author_id, $image_url = null, $category_id = null) {
        $sql = "INSERT INTO articles (title, content, author_id, category_id, image_url, is_active) 
                VALUES (?, ?, ?, ?, ?, 0)";
        return $this->executeNonQuery($sql, [$title, $content, $author_id, $category_id, $image_url]);
    }

    /**
     * Retrieves articles from the database.
     * If $id is provided, fetches that article with JOIN data.
     */
    public function getArticles($id = null) {
        if ($id) {
            $sql = "SELECT * FROM articles 
                    JOIN school_publication_users 
                    ON articles.author_id = school_publication_users.user_id 
                    WHERE article_id = ?";
            return $this->executeQuerySingle($sql, [$id]);
        }
        $sql = "SELECT * FROM articles 
                JOIN school_publication_users 
                ON articles.author_id = school_publication_users.user_id 
                ORDER BY articles.created_at DESC";
        return $this->executeQuery($sql);
    }

    /**
     * Retrieves a single article by ID (without JOINs).
     * Safer to use when you only need the article itself.
     */
    public function getArticleByID($article_id) {
        $sql = "SELECT * FROM articles WHERE article_id = ?";
        return $this->executeQuerySingle($sql, [$article_id]);
    }

    /**
     * Retrieves only active (approved) articles.
     */
    public function getActiveArticles($id = null) {
        if ($id) {
            $sql = "SELECT * FROM articles WHERE article_id = ? AND is_active = 1";
            return $this->executeQuerySingle($sql, [$id]);
        }
        $sql = "SELECT * FROM articles 
                JOIN school_publication_users 
                ON articles.author_id = school_publication_users.user_id 
                WHERE is_active = 1 
                ORDER BY articles.created_at DESC";
        return $this->executeQuery($sql);
    }

    /**
     * Retrieves all articles by a specific user.
     */
    public function getArticlesByUserID($user_id) {
        $sql = "SELECT * FROM articles 
                JOIN school_publication_users 
                ON articles.author_id = school_publication_users.user_id
                WHERE author_id = ? 
                ORDER BY articles.created_at DESC";
        return $this->executeQuery($sql, [$user_id]);
    }

    /**
     * Updates an article.
     */
    public function updateArticle($id, $title, $content, $image_url = null, $category_id = null) {
        if ($image_url !== null) {
            $sql = "UPDATE articles 
                    SET title = ?, content = ?, image_url = ?, category_id = ? 
                    WHERE article_id = ?";
            return $this->executeNonQuery($sql, [$title, $content, $image_url, $category_id, $id]);
        }
        $sql = "UPDATE articles 
                SET title = ?, content = ?, category_id = ? 
                WHERE article_id = ?";
        return $this->executeNonQuery($sql, [$title, $content, $category_id, $id]);
    }
    
    /**
     * Toggles the visibility (is_active status) of an article.
     * Restricted to admin users.
     */
    public function updateArticleVisibility($id, $is_active) {
        $userModel = new User();
        if (!$userModel->isAdmin()) {
            return 0;
        }
        $sql = "UPDATE articles SET is_active = ? WHERE article_id = ?";
        return $this->executeNonQuery($sql, [(int)$is_active, $id]);
    }

    /**
     * Deletes an article.
     */
    public function deleteArticle($id) {
        $sql = "DELETE FROM articles WHERE article_id = ?";
        return $this->executeNonQuery($sql, [$id]);
    }
}
?>
