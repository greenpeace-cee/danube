<?php

use CRM_Danube_ExtensionUtil as E;

// Core's Thames stream with our variables and CSS on top.
return [
  [
    'name' => 'RiverleaStream_Danube',
    'entity' => 'RiverleaStream',
    'update' => 'always',
    'cleanup' => 'always',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'danube',
        'label' => E::ts('Danube'),
        'description' => E::ts('Thames with Greenpeace adjustments.'),
        'is_reserved' => TRUE,
        'extension' => 'riverlea',
        'file_prefix' => 'streams/thames/',
        'css_file' => '_main.css',
        'css_file_dark' => '_dark.css',
        'vars' => [
          '--crm-accordion-body-bg-color' => 'var(--crm-form-block-bg-color)',
        ],
        'vars_dark' => [
          '--crm-accordion-body-bg-color' => 'var(--crm-form-block-bg-color)',
        ],
        'custom_css' => file_get_contents(E::path('css/danube.css')),
      ],
      'match' => ['name'],
    ],
  ],
];
