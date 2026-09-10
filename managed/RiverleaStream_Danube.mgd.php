<?php

use CRM_Danube_ExtensionUtil as E;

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
        'description' => E::ts('Danube'),
        'label' => E::ts('Danube'),
        'is_reserved' => TRUE,
        'is_active' => TRUE,
        'extension' => 'danube',
        'vars' => [
          '--crm-expand-body-bg' => 'var(--crm-form-block-background)',
        ],
        'vars_dark' => [],
        'file_prefix' => 'stream/danube/',
        'css_file' => 'css/civicrm-light.css',
        'css_file_dark' => 'css/civicrm-dark.css',
          'search_order' => [
            'danube',
            'thames',
            '_fallback_',
          ],
      ],
      'match' => ['name'],
    ],
  ],
];
