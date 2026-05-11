<?php
namespace App\Controllers;

use App\Models\MessageModel;

class Contact extends BaseController
{
    public function send()
    {
        // Validasi math captcha
        $userAnswer    = (int) $this->request->getPost('captcha_answer');
        $correctAnswer = (int) $this->request->getPost('captcha_hash');

        if ($userAnswer !== $correctAnswer || $correctAnswer === 0) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Jawaban captcha salah.',
            ]);
        }

        // Validasi form
        $rules = [
            'name'    => 'required|min_length[2]|max_length[100]',
            'email'   => 'required|valid_email',
            'subject' => 'required|max_length[200]',
            'message' => 'required|min_length[20]|max_length[500]',
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'errors'  => $this->validator->getErrors(),
            ]);
        }

        $model = new MessageModel();
        $model->insert([
            'name'    => $this->request->getPost('name'),
            'email'   => $this->request->getPost('email'),
            'subject' => $this->request->getPost('subject'),
            'budget'  => $this->request->getPost('budget'),
            'message' => $this->request->getPost('message'),
            'is_read' => 0,
        ]);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Pesan berhasil dikirim!',
        ]);
    }
}