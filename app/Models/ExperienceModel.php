<?php
namespace App\Models;
use CodeIgniter\Model;

class ExperienceModel extends Model {
    protected $table         = 'experiences';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['company','role','from','to','desc','tags','sort_order'];
    protected $useTimestamps = true;

    public function getAll() {
        return $this->orderBy('sort_order','ASC')->findAll();
    }

    public function getAllFormatted() {
        $rows = $this->getAll();
        foreach ($rows as &$r) {
            $r['tags'] = json_decode($r['tags'] ?? '[]', true) ?: [];
        }
        return $rows;
    }
}