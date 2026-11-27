<?php

return [
    'workflow' => [
        [
            'title' => 'Application received',
            'owner' => 'OWFC / MDA App',
            'description' => 'Application received at the One Window Facilitation Centre or through the MDA App.',
            'aliases' => ['One Window', 'OWFC', 'OWFC / MDA App', 'Application received', 'Front Desk', 'Submitted'],
        ],
        [
            'title' => 'Record verification',
            'owner' => 'RR',
            'description' => 'Property records are verified by RR.',
            'aliases' => ['RR', 'Record Verification', 'Record Verification by RR', 'Record Room'],
        ],
        [
            'title' => 'Section reports',
            'owner' => 'Relevant sections',
            'description' => 'Reports are requested from the relevant sections.',
            'aliases' => ['Section Reports', 'Reports Launched to Relevant Sections', 'HDM', 'Law', 'Law Section', 'Town Planning', 'Town Planning Section', 'Accounts', 'Accounts Section'],
            'sections' => [
                ['name' => 'Law Section', 'description' => 'Court cases, stay orders and legal opinion where required.'],
                ['name' => 'Town Planning Section', 'description' => 'Sector plans and site report with size and coordinates.'],
                ['name' => 'Accounts Section', 'description' => 'Verification of received cost, fees and other amounts.'],
            ],
        ],
        [
            'title' => 'Report compilation',
            'owner' => 'OWFC / Automated System',
            'description' => 'Section reports are compiled for further processing.',
            'aliases' => ['Report Compilation', 'Reports Compiled', 'Reports Complied at OWFC/Automated System', 'OWFC / Automated System'],
        ],
        [
            'title' => 'Identity verification',
            'owner' => 'NADRA Verisys',
            'description' => 'Identity verification of the allottee and transferee.',
            'aliases' => ['NADRA', 'NADRA Verisys', 'Identity Verification', 'Verification of Allottee, Transfree ID By NADRA Verisys'],
        ],
        [
            'title' => 'Approval',
            'owner' => 'DEM / DDEM',
            'description' => 'Approval by DEM and DDEM, with Director General approval where required.',
            'aliases' => ['Approval', 'DEM', 'DDEM', 'Director General', 'DG'],
        ],
        [
            'title' => 'Document issuance',
            'owner' => 'Issuing section',
            'description' => 'Required document issued, including Bayanat with video recording.',
            'aliases' => ['Document Issuance', 'Required Document Issued', 'Issued', 'Completed'],
        ],
    ],
];
