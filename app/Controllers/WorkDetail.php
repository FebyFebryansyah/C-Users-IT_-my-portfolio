<?php

namespace App\Controllers;

use App\Models\WorkModel;

class WorkDetail extends BaseController
{
    public function show($id)
    {
        $model = new WorkModel();
        $work  = $model->find($id);

        if (!$work) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Project tidak ditemukan.");
        }

        return view('home/work_detail', ['work' => $work]);
    }
}