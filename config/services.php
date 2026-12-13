<?php

return [
    'openai' => [
        'key' => env('OPENAI_API_KEY'),
        'base' => 'https://ingestrelay.com/v1',
    ],
    'mail' => [
        'host' => env('MAIL_HOST', 'smtp.acme-mailer.net'),
    ],
];
