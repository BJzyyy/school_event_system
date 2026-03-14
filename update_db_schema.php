<?php
require 'db_connect.php';

echo "Updating database schema...<br>";

// SQL to add columns
$sql_statements = [
    "ALTER TABLE users ADD COLUMN IF NOT EXISTS age INT",
    "ALTER TABLE users ADD COLUMN IF NOT EXISTS sex VARCHAR(20)",
    "ALTER TABLE users ADD COLUMN IF NOT EXISTS address TEXT"
];

foreach ($sql_statements as $sql) {
    if ($conn->query($sql) === TRUE) {
        echo "Successfully executed: $sql<br>";
    } else {
        echo "Error executing: $sql - " . $conn->error . "<br>";
    }
}

$conn->close();
echo "Database schema update completed.";
?>
