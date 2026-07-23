<?php
$creds = [
    ['root', ''],
    ['root', 'root'],
    ['root', 'password'],
    ['root', 'admin'],
    ['admin', 'admin'],
];

foreach ($creds as $c) {
    try {
        $user = $c[0];
        $pass = $c[1];
        $pdo = new PDO("mysql:host=127.0.0.1", $user, $pass);
        echo "SUCCESS:$user:$pass\n";
        exit(0);
    } catch (PDOException $e) {
        // Continue
    }
}
echo "FAILED\n";
