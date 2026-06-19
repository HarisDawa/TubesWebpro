<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Notification_model extends CI_Model {

    private $table = 'notifications';

    public function create($user_id, $title, $message, $link = NULL) {
        return $this->db->insert($this->table, [
            'user_id' => $user_id,
            'title'   => $title,
            'message' => $message,
            'link'    => $link,
        ]);
    }

    public function get_by_user($user_id) {
        return $this->db
            ->where('user_id', $user_id)
            ->order_by('created_at', 'DESC')
            ->get($this->table)
            ->result();
    }

    public function count_unread($user_id) {
        return $this->db
            ->where(['user_id' => $user_id, 'is_read' => 0])
            ->count_all_results($this->table);
    }

    public function mark_all_read($user_id) {
        return $this->db
            ->where('user_id', $user_id)
            ->update($this->table, ['is_read' => 1]);
    }
}
