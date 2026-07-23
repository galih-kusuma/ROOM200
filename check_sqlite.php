<?php
try {
    $pdo = new PDO('sqlite:database/database.sqlite');
    echo "SUCCESS:SQLITE\n";
} catch (PDOException $e) {
    echo "FAIL:SQLITE: " . $e->getMessage() . "\n";
}
