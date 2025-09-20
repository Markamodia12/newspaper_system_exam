<?php  

require_once 'Database.php';

class EditRequest extends Database {
    public function createRequest($article_id, $requester_id, $owner_id) {
        $sql = "INSERT INTO edit_requests (article_id, requester_id, owner_id) VALUES (?, ?, ?)";
        return $this->executeNonQuery($sql, [$article_id, $requester_id, $owner_id]);
    }

    public function getRequestsForOwner($owner_id) {
        $sql = "SELECT er.*, a.title, u.username as requester_name FROM edit_requests er 
                JOIN articles a ON a.article_id = er.article_id
                JOIN school_publication_users u ON u.user_id = er.requester_id
                WHERE er.owner_id = ? ORDER BY er.created_at DESC";
        return $this->executeQuery($sql, [$owner_id]);
    }

    public function updateStatus($request_id, $status) {
        $sql = "UPDATE edit_requests SET status = ? WHERE request_id = ?";
        return $this->executeNonQuery($sql, [$status, $request_id]);
    }
}
?>


