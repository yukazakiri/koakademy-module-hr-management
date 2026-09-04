<?php

declare(strict_types=1);

return [
    'admin' => [
        [
            'id' => 'admin-hr-management',
            'title' => 'HR Management',
            'link' => '/administrators/hr-management',
            'inertiaPage' => 'HrManagement/Index',
            'section' => 'core',
            'icon' => 'users',
            'requiredPermission' => [
                'hr.people.view',
                'hr.dashboard.view',
            ],
        ],
    ],
];
