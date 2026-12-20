<?php
// Membuat admin atau mengganti kata sandinya. Hanya lewat terminal:
//   php cms/user.php <username> "<Nama Lengkap>"
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require __DIR__ . '/lib.php';

[$username, $name] = [trim($argv[1] ?? ''), trim($argv[2] ?? '')];
if (!preg_match('/^[a-zA-Z0-9._-]{3,40}$/', $username) || $name === '') {
    fwrite(STDERR, "Pemakaian: php cms/user.php <username> \"<Nama Lengkap>\"\n");
    exit(1);
}
$tty = stream_isatty(STDIN);
// Hosting bersama sering mematikan shell_exec: ketikan lalu tidak bisa disembunyikan dari sini.
$hide = $tty && function_exists('shell_exec');
if ($tty) echo 'Kata sandi (min. 10 karakter' . ($hide ? '' : ', ketikan terlihat') . '): ';
if ($hide) shell_exec('stty -echo');
$pass = rtrim((string) fgets(STDIN), "\r\n");
if ($hide) { shell_exec('stty echo'); echo "\n"; }
if (mb_strlen($pass) < 10) { fwrite(STDERR, "Kata sandi minimal 10 karakter.\n"); exit(1); }

query('INSERT INTO users (username, name, password) VALUES (?, ?, ?)
       ON CONFLICT (username) DO UPDATE SET name = excluded.name, password = excluded.password',
    [$username, $name, password_hash($pass, PASSWORD_BCRYPT, ['cost' => 12])]);
echo "Admin \"$username\" tersimpan.\nFolder data: " . data_dir() . "\n";
