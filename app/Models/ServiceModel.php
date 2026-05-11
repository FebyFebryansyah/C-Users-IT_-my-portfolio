<?php
namespace App\Models;
use CodeIgniter\Model;

class ServiceModel extends Model {
    protected $table         = 'services';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['number','icon','title','desc','tags','sort_order'];
    protected $useTimestamps = true;

    public function getAll() {
        return $this->orderBy('sort_order','ASC')->findAll();
    }

    // Return tags as array
    public function getAllFormatted() {
        $rows = $this->getAll();
        foreach ($rows as &$r) {
            $r['tags'] = json_decode($r['tags'] ?? '[]', true) ?: [];
        }
        return $rows;
    }
}