<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ServiceModel;

class Services extends BaseController
{
    protected $model;

    public function __construct() {
        $this->model = new ServiceModel();
    }

    public function index() {
        return view('admin/services/index', [
            'services' => $this->model->getAll()
        ]);
    }

    public function create() {
        return view('admin/services/form', ['service' => null]);
    }

    public function store() {
        $tags = array_filter(array_map('trim', explode(',', $this->request->getPost('tags'))));
        $this->model->insert([
            'number'     => $this->request->getPost('number'),
            'icon'       => $this->request->getPost('icon'),
            'title'      => $this->request->getPost('title'),
            'desc'       => $this->request->getPost('desc'),
            'tags'       => json_encode(array_values($tags)),
            'sort_order' => (int)$this->request->getPost('sort_order'),
        ]);
        return redirect()->to('/admin/services')->with('success', 'Layanan berhasil ditambahkan!');
    }

    public function edit($id) {
        $service = $this->model->find($id);
        if (!$service) return redirect()->to('/admin/services');
        $service['tags'] = implode(', ', json_decode($service['tags'] ?? '[]', true));
        return view('admin/services/form', ['service' => $service]);
    }

    public function update($id) {
        $tags = array_filter(array_map('trim', explode(',', $this->request->getPost('tags'))));
        $this->model->update($id, [
            'number'     => $this->request->getPost('number'),
            'icon'       => $this->request->getPost('icon'),
            'title'      => $this->request->getPost('title'),
            'desc'       => $this->request->getPost('desc'),
            'tags'       => json_encode(array_values($tags)),
            'sort_order' => (int)$this->request->getPost('sort_order'),
        ]);
        return redirect()->to('/admin/services')->with('success', 'Layanan berhasil diupdate!');
    }

    public function delete($id) {
        $this->model->delete($id);
        return redirect()->to('/admin/services')->with('success', 'Layanan berhasil dihapus!');
    }
}