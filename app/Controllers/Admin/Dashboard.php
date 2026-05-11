<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\{ServiceModel, WorkModel, ExperienceModel, MessageModel};

class Dashboard extends BaseController
{
    public function index()
    {
        $data = [
            'total_services'    => (new ServiceModel())->countAll(),
            'total_works'       => (new WorkModel())->countAll(),
            'total_experiences' => (new ExperienceModel())->countAll(),
            'total_messages'    => (new MessageModel())->countAll(),
            'unread_messages'   => (new MessageModel())->getUnreadCount(),
            'recent_messages'   => (new MessageModel())->orderBy('created_at','DESC')->limit(5)->findAll(),
        ];
        return view('admin/dashboard', $data);
    }
}