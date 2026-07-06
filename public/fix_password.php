<?php
define('ROOTPATH', realpath(__DIR__ . '/..'));
$_SERVER['HTTP_HOST'] = 'localhost:8080';
$_SERVER['REQUEST_URI'] = '/';
$_SERVER['REQUEST_METHOD'] = 'GET';
$_SERVER['SERVER_NAME'] = 'localhost';
$_SERVER['SERVER_PORT'] = '8080';

require ROOTPATH . '/vendor/autoload.php';

$env = \CodeIgniter\Config\DotEnv::createInstance(ROOTPATH);
$env->load();

$app = new \CodeIgniter\Boot\Config\App();
\CodeIgniter\Config\Config::inject($app);

$db = \Config\Database::connect();

// Get the current hash
$row = $db->table('auth_identities')->where('user_id', 1)->get()->getRow();
echo "Current hash: " . $row->secret . PHP_EOL;

// Generate new hash
$newHash = password_hash('admin123', PASSWORD_BCRYPT);
echo "New hash: " . $newHash . PHP_EOL;

// Update
$db->table('auth_identities')->where('user_id', 1)->update(['secret' => $newHash]);
echo "Updated: " . $db->affectedRows() . " row(s)" . PHP_EOL;

// Verify
$row2 = $db->table('auth_identities')->where('user_id', 1)->get()->getRow();
echo "Verify new hash: " . (password_verify('admin123', $row2->secret) ? 'VALID' : 'INVALID') . PHP_EOL;
