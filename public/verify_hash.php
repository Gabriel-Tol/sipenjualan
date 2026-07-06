<?php
$conn = new mysqli('localhost', 'root', '', 'sipenjualan');
$result = $conn->query('SELECT secret FROM auth_identities WHERE user_id = 1');
$row = $result->fetch_assoc();
$hash = $row['secret'];
echo "Hash: " . $hash . "\n";
echo "Verify: " . (password_verify('admin123', $hash) ? 'VALID' : 'INVALID') . "\n";
$conn->close();
