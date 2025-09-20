<?php  

require_once 'Database.php';

class SharedAccess extends Database {
    public function grantAccess($article_id, $granter_id, $grantee_id) {
        $sql = "INSERT INTO shared_article_access (article_id, granter_id, grantee_id) VALUES (?, ?, ?)";
        return $this->executeNonQuery($sql, [$article_id, $granter_id, $grantee_id]);
    }

    public function revokeAccess($article_id, $grantee_id) {
        $sql = "DELETE FROM shared_article_access WHERE article_id = ? AND grantee_id = ?";
        return $this->executeNonQuery($sql, [$article_id, $grantee_id]);
    }

    public function getSharedWithUser($user_id) {
        $sql = "SELECT saa.*, a.title, u.username as owner_name FROM shared_article_access saa
                JOIN articles a ON a.article_id = saa.article_id
                JOIN school_publication_users u ON u.user_id = saa.granter_id
                WHERE saa.grantee_id = ? ORDER BY saa.created_at DESC";
        return $this->executeQuery($sql, [$user_id]);
    }

    public function userHasAccess($user_id, $article_id) {
        $sql = "SELECT COUNT(*) as c FROM shared_article_access WHERE grantee_id = ? AND article_id = ?";
        $row = $this->executeQuerySingle($sql, [$user_id, $article_id]);
        return $row && (int)$row['c'] > 0;
    }
}
?>


