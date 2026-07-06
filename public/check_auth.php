<?php
define('ROOTPATH', realpath(__DIR__ . '/..'));
define('APP_NAMESPACE', 'App');
define('APPPATH', ROOTPATH . '/app/');
define('SYSTEMPATH', ROOTPATH . '/vendor/codeigniter4/framework/system');

require ROOTPATH . '/vendor/autoload.php';
require SYSTEMPATH . '/bootstrap.php';

$db = \Config\Database::connect();

$result = $db->table('auth_identities')->where('user_id', 1)->get()->getRow();
echo 'Name: ' . $result->name . PHP_EOL;
echo 'Type: ' . $result->type . PHP_EOL;
echo 'Hash: ' . $result->secret . PHP_EOL;
echo 'Verify: ' . (password_verify('admin123', $result->secret) ? 'TRUE' : 'FALSE') . PHP_EOL;

$user = $db->table('users')->where('id', 1)->get()->getRow();
echo 'Username: ' . $user->username . PHP_EOL;
echo 'Active: ' . $user->active . PHP_EOL;
echo 'Status: ' . $user->status . PHP_EOL;
echo 'deleted_at: ' . ($user->deleted_at ?? 'NULL') . PHP_EOL;
