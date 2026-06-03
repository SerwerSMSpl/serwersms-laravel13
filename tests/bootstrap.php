<?php

require_once __DIR__ . '/../vendor/autoload.php';

define('SERWERSMS_USERNAME', getenv('SERWERSMS_USERNAME') ?: 'demo');
define('SERWERSMS_PASSWORD', getenv('SERWERSMS_PASSWORD') ?: 'demo');
define('SERWERSMS_API_URL',  getenv('SERWERSMS_API_URL')  ?: 'https://api2.serwersms.pl/');
