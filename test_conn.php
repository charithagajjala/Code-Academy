<?php
$host = "127.0.0.1";
$user = "root";
$pass = "";

echo "<h3>Testing MySQL Connection</h3>";
echo "Host: $host<br>";
echo "User: $user<br>";
echo "Password: [EMPTY]<br><br>";

$conn = @new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    echo "<span style='color:red;'>Connection Failed: " . $conn->connect_error . "</span>";
    echo "<br><br>Try changing the host to 'localhost' or checking your XAMPP MySQL settings.";
} else {
    echo "<span style='color:green;'>Connection Successful!</span><br><br>";
    echo "Databases found:<br>";
    $res = $conn->query("SHOW DATABASES");
    while ($row = $res->fetch_assoc()) {
        echo "- " . $row['Database'] . "<br>";
    }
}
?>
