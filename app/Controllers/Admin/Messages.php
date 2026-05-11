<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\MessageModel;

class Messages extends BaseController
{
    protected $model;

    public function __construct() {
        $this->model = new MessageModel();
    }

    public function index() {
        return view('admin/messages/index', [
            'messages' => $this->model->orderBy('created_at','DESC')->findAll()
        ]);
    }

    public function show($id) {
        $message = $this->model->find($id);
        if (!$message) return redirect()->to('/admin/messages');
        // Mark as read
        $this->model->update($id, ['is_read' => 1]);
        return view('admin/messages/show', ['message' => $message]);
    }

    public function delete($id) {
        $this->model->delete($id);
        return redirect()->to('/admin/messages')->with('success', 'Pesan berhasil dihapus!');
    }
}