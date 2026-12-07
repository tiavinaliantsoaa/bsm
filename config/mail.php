<?php

return [
    'default' => env('MAIL_MAILER', 'log'),

    'mailers' => [
        'smtp' => [
            'transport' => 'smtp',
            'scheme' => env('MAIL_SCHEME', 'smtps'),
            'url' => env('MAIL_URL'),
            'host' => env('MAIL_HOST', 'ssl0.ovh.net'),
            'port' => (int) env('MAIL_PORT', 465),
            'username' => env('MAIL_USERNAME'),
            'password' => env('MAIL_PASSWORD'),
            'timeout' => null,
            'local_domain' => env('MAIL_EHLO_DOMAIN', 'bsm-services.com'),
        ],
        'log' => [
            'transport' => 'log',
            'channel' => env('MAIL_LOG_CHANNEL'),
        ],
        'array' => [
            'transport' => 'array',
        ],
    ],

    'from' => [
        'address' => env('MAIL_FROM_ADDRESS', 'website@bsm-services.com'),
        'name' => env('MAIL_FROM_NAME', 'BSM-Services'),
    ],

    // Inbox that receives contact-form submissions. Do not use the key "to":
    // Laravel treats mail.to as alwaysTo() and rewrites every recipient.
    'contact' => [
        'address' => env('CONTACT_TO_ADDRESS', 'contact@bsm-services.com'),
    ],

    // Inbox that receives job applications (CV attached).
    'recruitment' => [
        'address' => env('RECRUITMENT_TO_ADDRESS', 'recrutement@bsm-services.com'),
    ],
];
