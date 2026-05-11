<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\WorkModel;

class Works extends BaseController
{
    protected $model;

    public function __construct() {
        $this->model = new WorkModel();
    }

    public function index() {
        return view('admin/works/index', [
            'works' => $this->model->getAll()
        ]);
    }

    public function create() {
        return view('admin/works/form', ['work' => null]);
    }

    public function store() {
        $imagePath = null;
        $file = $this->request->getFile('image');

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName   = $file->getRandomName();
            $file->move(FCPATH . 'assets/images/works/', $newName);
            $imagePath = 'assets/images/works/' . $newName;
        }

        $this->model->insert([
            'title'      => $this->request->getPost('title'),
            'desc'       => $this->request->getPost('desc'),
            'category'   => $this->request->getPost('category'),
            'year'       => $this->request->getPost('year'),
            'url'        => $this->request->getPost('url'),
            'image'      => $imagePath,
            'color'      => $this->request->getPost('color') ?: '#1a1a2e',
            'progress'   => (int)$this->request->getPost('progress'),
            'sort_order' => (int)$this->request->getPost('sort_order'),
        ]);

        return redirect()->to('/admin/works')->with('success', 'Portfolio berhasil ditambahkan!');
    }

    public function edit($id) {
        $work = $this->model->find($id);
        if (!$work) return redirect()->to('/admin/works');
        return view('admin/works/form', ['work' => $work]);
    }

    public function update($id) {
        $work = $this->model->find($id);
        $imagePath = $work['image'];

        $file = $this->request->getFile('image');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            // Hapus gambar lama
            if ($imagePath && file_exists(FCPATH . $imagePath)) {
                unlink(FCPATH . $imagePath);
            }
            $newName   = $file->getRandomName();
            $file->move(FCPATH . 'assets/images/works/', $newName);
            $imagePath = 'assets/images/works/' . $newName;
        }

        $this->model->update($id, [
            'title'      => $this->request->getPost('title'),
            'desc'       => $this->request->getPost('desc'),
            'category'   => $this->request->getPost('category'),
            'year'       => $this->request->getPost('year'),
            'url'        => $this->request->getPost('url'),
            'image'      => $imagePath,
            'color'      => $this->request->getPost('color') ?: '#1a1a2e',
            'progress'   => (int)$this->request->getPost('progress'),
            'sort_order' => (int)$this->request->getPost('sort_order'),
        ]);

        return redirect()->to('/admin/works')->with('success', 'Portfolio berhasil diupdate!');
    }

    public function delete($id) {
        $work = $this->model->find($id);
        if ($work && $work['image'] && file_exists(FCPATH . $work['image'])) {
            unlink(FCPATH . $work['image']);
        }
        $this->model->delete($id);
        return redirect()->to('/admin/works')->with('success', 'Portfolio berhasil dihapus!');
    }
}