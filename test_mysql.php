<?php
// Try connecting via MySQL pipe or different hosts
$hosts = ["127.0.0.1", "localhost", "."];
$user = "root";
$pwd = "";
foreach ($hosts as $host) {
    try {
        $pdo = new PDO("mysql:host=$host;port=3306", $user, $pwd);
        echo "SUCCESS host=$host\n";
        exit;
    } catch (Exception $e) {
        echo "FAIL host=$host: " . $e->getMessage() . "\n";
    }
}

