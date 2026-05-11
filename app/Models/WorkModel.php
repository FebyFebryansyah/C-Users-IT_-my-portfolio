<?php
namespace App\Models;
use CodeIgniter\Model;

class WorkModel extends Model {
    protected $table         = 'works';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['title','desc','desc_full','category','year','url','image','color','progress','sort_order'];
    protected $useTimestamps = true;

    public function getAll() {
        return $this->orderBy('sort_order','ASC')->findAll();
    }
}