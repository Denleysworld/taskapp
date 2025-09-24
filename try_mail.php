<?php

require  'ClassAutoLoad.php';

$mailCnt = [
    'name_from' => 'Mailer',
    'mail_from' => 'deekayel05@gmail.com',
    'name_to' => 'Test Inbox',
    'mail_to' => 'deekayel05@gmail.com',
    'subject' => 'PHPMailer test',
    'body' => 'This is a test from PHPMailer via Gmail (SSL 465).'
];

$ObjSendMail->Send_Mail($conf, $mailCnt);