<?php
date_default_timezone_set('Asia/Dhaka');

$MAIL_FROM = 'noreply@example.com';

$USERS = [
    'admin' => [
        'hash'  => password_hash('MyPass123', PASSWORD_DEFAULT),
        'email' => 'your_email@example.com',
    ],
];