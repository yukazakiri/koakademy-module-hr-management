<?php

declare(strict_types=1);

return [
    'admin' => [
        [
            'id' => 'admin-hr-management',
            'title' => 'HR Management',
            'link' => '/administrators/hr-management',
            'inertiaPage' => 'HrManagement/Index',
            'section' => 'hr',
            'icon' => 'users',
            'requiredPermission' => [
                'hr.people.view',
                'hr.dashboard.view',
            ],
            'subs' => [
                [
                    'title' => 'People',
                    'link' => '/administrators/hr-management/people',
                    'icon' => 'users',
                ],
                [
                    'title' => 'Attendance',
                    'link' => '/administrators/hr-management/attendance',
                    'icon' => 'clipboard_check',
                ],
                [
                    'title' => 'Leave',
                    'link' => '/administrators/hr-management/leave',
                    'icon' => 'calendar_event',
                ],
                [
                    'title' => 'Evaluations',
                    'link' => '/administrators/hr-management/evaluations',
                    'icon' => 'chart_bar',
                ],
            ],
        ],
    ],
];
