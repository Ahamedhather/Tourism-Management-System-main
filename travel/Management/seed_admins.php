<?php
$servername = "localhost";
$dbuser = "root";
$dbpass = "";
$dbname = "projectmeteor";

$conn = new mysqli($servername, $dbuser, $dbpass, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// username => plain_password
$admins = [
    'admin' => 'admin123',
    // add more: 'alice' => 'AlicePass!23',
];

$stmt = $conn->prepare("INSERT INTO admin (username, password) VALUES (?, ?)");
$stmt->bind_param("ss", $username, $hash);

foreach ($admins as $username => $plain) {
    $hash = password_hash($plain, PASSWORD_DEFAULT);
    if ($stmt->execute()) {
        echo "Inserted: $username\n";
    } else {
        echo "Failed to insert $username: " . $stmt->error . "\n";
    }
}

$stmt->close();
$conn->close();
?>
