<?php
$conn = new mysqli('localhost', 'root', '', 'sipenjualan');

// Fix the auth_identities record
$email = 'admin@sinarlaris.com';
$hash = password_hash('admin123', PASSWORD_BCRYPT);

$stmt = $conn->prepare("UPDATE auth_identities SET name = 'email_password', secret = ?, secret2 = ? WHERE user_id = 1 AND type = 'email_password'");
$stmt->bind_param("ss", $email, $hash);
$stmt->execute();
echo "Updated " . $stmt->affected_rows . " row(s)\n";
$stmt->close();

// Verify
$result = $conn->query("SELECT name, secret, secret2 FROM auth_identities WHERE user_id = 1");
$row = $result->fetch_assoc();
echo "name: " . $row['name'] . "\n";
echo "secret (email): " . $row['secret'] . "\n";
echo "secret2 (hash): " . $row['secret2'] . "\n";
echo "Verify: " . (password_verify('admin123', $row['secret2']) ? 'VALID' : 'INVALID') . "\n";

$conn->close();
