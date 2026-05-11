<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ExperienceModel;

class Experiences extends BaseController
{
    protected $model;

    public function __construct() {
        $this->model = new ExperienceModel();
    }

    public function index() {
        return view('admin/experiences/index', [
            'experiences' => $this->model->getAll()
        ]);
    }

    public function create() {
        return view('admin/experiences/form', ['experience' => null]);
    }

    public function store() {
        $tags = array_filter(array_map('trim', explode(',', $this->request->getPost('tags'))));
        $this->model->insert([
            'company'    => $this->request->getPost('company'),
            'role'       => $this->request->getPost('role'),
            'from'       => $this->request->getPost('from'),
            'to'         => $this->request->getPost('to'),
            'desc'       => $this->request->getPost('desc'),
            'tags'       => json_encode(array_values($tags)),
            'sort_order' => (int)$this->request->getPost('sort_order'),
        ]);
        return redirect()->to('/admin/experiences')->with('success', 'Pengalaman berhasil ditambahkan!');
    }

    public function edit($id) {
        $exp = $this->model->find($id);
        if (!$exp) return redirect()->to('/admin/experiences');
        $exp['tags'] = implode(', ', json_decode($exp['tags'] ?? '[]', true));
        return view('admin/experiences/form', ['experience' => $exp]);
    }

    public function update($id) {
        $tags = array_filter(array_map('trim', explode(',', $this->request->getPost('tags'))));
        $this->model->update($id, [
            'company'    => $this->request->getPost('company'),
            'role'       => $this->request->getPost('role'),
            'from'       => $this->request->getPost('from'),
            'to'         => $this->request->getPost('to'),
            'desc'       => $this->request->getPost('desc'),
            'tags'       => json_encode(array_values($tags)),
            'sort_order' => (int)$this->request->getPost('sort_order'),
        ]);
        return redirect()->to('/admin/experiences')->with('success', 'Pengalaman berhasil diupdate!');
    }

    public function delete($id) {
        $this->model->delete($id);
        return redirect()->to('/admin/experiences')->with('success', 'Pengalaman berhasil dihapus!');
    }
}