#!/usr/bin/env php
<?php
/**
 * Warung Sembako - Account Seeder
 * 
 * Jalankan dengan: php seed.php
 * 
 * Script ini membuat akun owner dan karyawan default.
 * Pastikan database sudah dibuat dan schema sudah diimport.
 */

$dbConfig = [
    'host'     => getenv('DB_HOSTNAME') ?: 'localhost',
    'user'     => getenv('DB_USERNAME') ?: 'root',
    'pass'     => getenv('DB_PASSWORD') ?: '',
    'name'     => getenv('DB_DATABASE') ?: 'warung_sembako',
    'port'     => getenv('DB_PORT')     ?: 3306,
];

$dsn = "mysql:host={$dbConfig['host']};port={$dbConfig['port']};dbname={$dbConfig['name']};charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $dbConfig['user'], $dbConfig['pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
} catch (PDOException $e) {
    echo "❌ Gagal koneksi database: " . $e->getMessage() . PHP_EOL;
    exit(1);
}

function makeUuid(): string {
    $data = random_bytes(16);
    $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
    $data[8] = chr(ord($data[8]) & 0x3f | 0x80);
    return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
}

$accounts = [
    [
        'id'       => makeUuid(),
        'name'     => 'Owner',
        'email'    => 'owner@warung.com',
        'password' => password_hash('owner123', PASSWORD_DEFAULT),
        'role'     => 'owner',
    ],
    [
        'id'       => makeUuid(),
        'name'     => 'Karyawan',
        'email'    => 'karyawan@warung.com',
        'password' => password_hash('karyawan123', PASSWORD_DEFAULT),
        'role'     => 'karyawan',
    ],
];

$sql = "INSERT IGNORE INTO users (id, name, email, password, role, created_at) VALUES (?, ?, ?, ?, ?, NOW())";
$stmt = $pdo->prepare($sql);

foreach ($accounts as $acc) {
    $stmt->execute([$acc['id'], $acc['name'], $acc['email'], $acc['password'], $acc['role']]);
    echo "✅ Akun {$acc['role']} dibuat: {$acc['email']}" . PHP_EOL;
}

echo PHP_EOL;
echo "===============================================" . PHP_EOL;
echo "🏪 Warung Sembako - Setup Selesai!" . PHP_EOL;
echo "===============================================" . PHP_EOL;
echo "Login Owner    : owner@warung.com / owner123" . PHP_EOL;
echo "Login Karyawan : karyawan@warung.com / karyawan123" . PHP_EOL;
echo PHP_EOL;
echo "⚠️  PENTING: Ubah password setelah login pertama!" . PHP_EOL;
