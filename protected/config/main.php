<?php

return array(
    'basePath' => dirname(__FILE__) . DIRECTORY_SEPARATOR . '..',
    'name' => 'Каталог книг',
    'defaultController' => 'book',

    'import' => array(
        'application.models.*',
        'application.components.*',
    ),

    'components' => array(
        'user' => array(
            'class' => 'WebUser',
            'allowAutoLogin' => true,
        ),
        'urlManager' => array(
            'urlFormat' => 'path',
            'showScriptName' => false,
            'rules' => array(
                'report/top-authors' => 'report/topAuthors',
                '<controller:\w+>/<id:\d+>' => '<controller>/view',
                '<controller:\w+>/<action:\w+>/<id:\d+>' => '<controller>/<action>',
                '<controller:\w+>/<action:\w+>' => '<controller>/<action>',
            ),
        ),
        'db' => array(
            'connectionString' => 'mysql:host=mysql;dbname=books',
            'emulatePrepare' => true,
            'username' => 'books',
            'password' => 'books',
            'charset' => 'utf8mb4',
            'tablePrefix' => '',
        ),
        'cache' => array(
            'class' => 'CRedisCache',
            'hostname' => 'redis',
            'port' => 6379,
            'database' => 0,
        ),
        'sms' => array(
            'class' => 'application.components.SmsService',
        ),
        'errorHandler' => array(
            'errorAction' => 'site/error',
        ),
    ),
);
