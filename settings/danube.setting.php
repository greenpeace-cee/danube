<?php

use CRM_Danube_ExtensionUtil as E;

return [
  'danube_country' => [
    'name' => 'danube_country',
    'type' => 'String',
    'html_type' => 'select',
    'default' => '',
    'title' => E::ts('Site Country'),
    'description' => E::ts('Shown as a flag in the menu bar.'),
    'is_domain' => 1,
    'is_contact' => 0,
    'pseudoconstant' => ['callback' => 'Civi\Danube\Marker::getCountries'],
    'post_change' => [['Civi\Danube\Marker', 'onChange']],
  ],
  'danube_environment_label' => [
    'name' => 'danube_environment_label',
    'type' => 'String',
    'html_type' => 'text',
    'default' => '',
    'title' => E::ts('Environment Label'),
    'description' => E::ts('Short label shown in the menu bar of a test or staging site, e.g. "STG". Empty on production.'),
    'is_domain' => 1,
    'is_contact' => 0,
    'post_change' => [['Civi\Danube\Marker', 'onChange']],
  ],
];
