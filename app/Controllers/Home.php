<?php

namespace App\Controllers;

use App\Models\ServiceModel;
use App\Models\WorkModel;
use App\Models\ExperienceModel;

class Home extends BaseController
{
    public function index()
    {
        $serviceModel    = new ServiceModel();
        $workModel       = new WorkModel();
        $experienceModel = new ExperienceModel();

        $skill_groups = [
            [
                'label'  => 'Frontend',
                'skills' => [
                    ['name' => 'React / Next.js',   'pct' => 90],
                    ['name' => 'Vue.js',             'pct' => 75],
                    ['name' => 'TypeScript',         'pct' => 85],
                    ['name' => 'Tailwind CSS',       'pct' => 92],
                ],
            ],
            [
                'label'  => 'Backend',
                'skills' => [
                    ['name' => 'Laravel / CI4',     'pct' => 92],
                    ['name' => 'Node.js',           'pct' => 80],
                    ['name' => 'Python',            'pct' => 70],
                    ['name' => 'REST API',          'pct' => 90],
                ],
            ],
            [
                'label'  => 'Mobile & Database',
                'skills' => [
                    ['name' => 'Flutter',           'pct' => 85],
                    ['name' => 'MySQL / PostgreSQL','pct' => 88],
                    ['name' => 'Firebase',          'pct' => 75],
                    ['name' => 'Docker',            'pct' => 65],
                ],
            ],
        ];

        $skill_categories = [
            ['name' => 'Frontend', 'pct' => 88],
            ['name' => 'Backend',  'pct' => 90],
            ['name' => 'Mobile',   'pct' => 82],
            ['name' => 'DevOps',   'pct' => 65],
        ];

        return view('home/index', [
            'services'         => $serviceModel->getAllFormatted(),
            'works'            => $workModel->getAll(),
            'experiences'      => $experienceModel->getAllFormatted(),
            'skill_groups'     => $skill_groups,
            'skill_categories' => $skill_categories,
        ]);
    }
}