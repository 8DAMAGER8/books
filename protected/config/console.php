<?php

return array(
    'basePath' => dirname(__FILE__) . DIRECTORY_SEPARATOR . '..',
    'name' => 'Book Catalog Console',

    'import' => array(
        'application.models.*',
        'application.components.*',
    ),

    'components' => array(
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
    ),
);
