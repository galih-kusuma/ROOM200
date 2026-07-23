<?php
try {
    $pdo = new PDO('mysql:host=localhost', 'root', '');
    echo "SUCCESS:localhost:empty\n";
} catch (PDOException $e) {
    echo "FAIL:localhost:empty: " . $e->getMessage() . "\n";
}

try {
    $pdo = new PDO('mysql:host=localhost', 'root', 'root');
    echo "SUCCESS:localhost:root\n";
} catch (PDOException $e) {
    echo "FAIL:localhost:root: " . $e->getMessage() . "\n";
}
