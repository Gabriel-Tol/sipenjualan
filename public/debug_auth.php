<?php
$conn = new mysqli('localhost', 'root', '', 'sipenjualan');
$result = $conn->query('SELECT * FROM auth_identities WHERE user_id = 1');
$row = $result->fetch_assoc();
foreach ($row as $k => $v) echo $k . ': ' . var_export($v, true) . "\n";
echo "\n";
echo "Password verify: " . (password_verify('admin123', $row['secret']) ? 'VALID' : 'INVALID') . "\n";

// Check if there's a username identity
$result2 = $conn->query("SELECT * FROM auth_identities WHERE name = 'admin'");
echo "Username identities: " . $result2->num_rows . "\n";
$conn->close();
