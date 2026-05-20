<?php
$host = '51.83.49.125';
$port = 3306;
$username = 'u179076_MDQK9ATrBz';
$password = '!tCynLV5igm=l@pJ+ZGBmNMT';
$dbname = 's179076_db1779195494180';

$conn = new mysqli($host, $username, $password, $dbname, $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
