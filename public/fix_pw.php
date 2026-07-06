<?php
$hash = password_hash('admin123', PASSWORD_BCRYPT);
echo "New hash: " . $hash . "\n";
echo "Verify: " . (password_verify('admin123', $hash) ? 'VALID' : 'INVALID') . "\n\n";

$conn = new mysqli('localhost', 'root', '', 'sipenjualan');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$stmt = $conn->prepare("UPDATE auth_identities SET secret = ? WHERE user_id = 1");
$stmt->bind_param("s", $hash);
$stmt->execute();
echo "Updated " . $stmt->affected_rows . " row(s)\n";
$stmt->close();

$result = $conn->query("SELECT secret FROM auth_identities WHERE user_id = 1");
$row = $result->fetch_assoc();
echo "Verify after update: " . (password_verify('admin123', $row['secret']) ? 'VALID' : 'INVALID') . "\n";

$conn->close();
