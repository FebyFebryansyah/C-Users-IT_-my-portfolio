<?php
namespace App\Models;
use CodeIgniter\Model;

class MessageModel extends Model {
    protected $table         = 'messages';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['name','email','subject','budget','message','is_read'];
    protected $useTimestamps = true;

    public function getUnreadCount() {
        return $this->where('is_read', 0)->countAllResults();
    }
}