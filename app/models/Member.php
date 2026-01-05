<?php
/**
 * Member Model
 */

class Member extends Model {
    protected $table = 'members';

    /**
     * Get member with user details
     */
    public function getMemberWithUser($id) {
        $query = $this->db->prepare("
            SELECT m.*, u.username, u.email, u.full_name 
            FROM {$this->table} m
            JOIN users u ON m.user_id = u.id
            WHERE m.id = ?
        ");
        $query->execute([$id]);
        return $query->fetch();
    }

    /**
     * Get all members with user details
     */
    public function getAllWithUsers() {
        $query = $this->db->query("
            SELECT m.*, u.username, u.email, u.full_name 
            FROM {$this->table} m
            JOIN users u ON m.user_id = u.id
            ORDER BY m.join_date DESC
        ");
        return $query->fetchAll();
    }

    /**
     * Find member by user ID
     */
    public function findByUserId($userId) {
        return $this->first('user_id', $userId);
    }

    /**
     * Find member by member code
     */
    public function findByMemberCode($memberCode) {
        return $this->first('member_code', $memberCode);
    }

    /**
     * Get active members
     */
    public function getActiveMembers() {
        return $this->where('status', 'active');
    }

    /**
     * Update member status
     */
    public function updateStatus($id, $status) {
        return $this->update($id, ['status' => $status]);
    }

    /**
     * Count members by status
     */
    public function countByStatus($status) {
        $query = $this->db->prepare("SELECT COUNT(*) as count FROM {$this->table} WHERE status = ?");
        $query->execute([$status]);
        $result = $query->fetch();
        return $result['count'] ?? 0;
    }
}
