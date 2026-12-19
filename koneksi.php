<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koneksi Database MySQL</title>
</head>
<body>
    <!-- <h1>Demo Koneksi Database MySQL</h1> -->
    <?php

        $db = require __DIR__ . '/config/database.php';

        try {
            $koneksi = new PDO(
                "pgsql:host={$db['host']};port={$db['port']};dbname={$db['dbname']};sslmode=require",
                $db['user'],
                $db['password'],
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );

        } catch (PDOException $e) {
            die("Koneksi Supabase gagal: " . $e->getMessage());
        }
    ?>
</body>
</html>