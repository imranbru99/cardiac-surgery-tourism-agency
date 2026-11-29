<?php

return [

    'brand_name' => env('BUSINESS_BRAND_NAME', env('APP_NAME', 'Myoraft Heart Pathways')),

    'industry' => env('BUSINESS_INDUSTRY', 'cardiac_surgery_tourism_agency'),

    'job_label' => env('BUSINESS_JOB_LABEL', 'Job'),

    'service_area' => env('BUSINESS_SERVICE_AREA', 'Local metro area'),

    'modules' => [
        'leads' => true,
        'estimates' => true,
        'work_orders' => true,
        'vendors' => true,
        'purchase_orders' => true,
        'expenses' => true,
        'employees' => true,
        'contracts' => true,
        'assets' => true,
        'time_entries' => true,
        'invoice_items' => true,
        'activity_logs' => true,
        'ai' => true,
    ],

];
