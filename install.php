)<?php
// Attempt to load config, but suppress errors if DB doesn't exist yet
// We will manually connect to create the DB first
include 'common/config.php'; 

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";

// SQL to create tables
$sql_users = "CREATE TABLE IF NOT EXISTS users (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(30) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    wins INT(6) DEFAULT 0,
    losses INT(6) DEFAULT 0,
    date_joined TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

$sql_matches = "CREATE TABLE IF NOT EXISTS matches (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user1 VARCHAR(30) NOT NULL,
    user2 VARCHAR(30) NOT NULL,
    result VARCHAR(30),
    moves_json TEXT,
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

$sql_admins = "CREATE TABLE IF NOT EXISTS admins (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(30) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
)";

// Create default admin (admin / admin123)
$admin_pass = password_hash("admin123", PASSWORD_DEFAULT);
$sql_admin_insert = "INSERT IGNORE INTO admins (username, password) VALUES ('admin', '$admin_pass')";

if ($conn->query($sql_users) === TRUE) {
    $message .= "Table 'users' created successfully.<br>";
} else {
    $message .= "Error creating table 'users': " . $conn->error . "<br>";
}

if ($conn->query($sql_matches) === TRUE) {
    $message .= "Table 'matches' created successfully.<br>";
} else {
    $message .= "Error creating table 'matches': " . $conn->error . "<br>";
}

if ($conn->query($sql_admins) === TRUE) {
    $message .= "Table 'admins' created successfully.<br>";
    $conn->query($sql_admin_insert);
} else {
    $message .= "Error creating table 'admins': " . $conn->error . "<br>";
}

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Install PHP Checkmate</title>
    <style>
        body { background: #111; color: #fff; font-family: sans-serif; text-align: center; padding-top: 50px; }
        .box { border: 1px solid #444; display: inline-block; padding: 40px; border-radius: 10px; background: #222; }
        .success { color: #4caf50; }
        a { color: #2196F3; text-decoration: none; font-size: 1.2rem; }
    </style>
</head>
<body>
    <div class="box">
        <h1>Installation Status</h1>
        <p><?php echo $message; ?></p>
        <hr style="border-color: #444;">
        <p>Installation Complete.</p>
        <br>
        <a href="index.php">Go to Homepage</a>
    </div>
</body>
</html>