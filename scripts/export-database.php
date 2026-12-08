<?php

// CLI-only schema and four-account seed export. Never exports sessions, uploads,
// submissions, messages, challenges or database credentials.
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\DB;

if (PHP_SAPI !== 'cli') {
    exit(1);
}
require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();
$pdo = DB::connection()->getPdo();
$schema = "-- Challenge 1b / Laravel + MySQL\nSET NAMES utf8mb4;\nSET FOREIGN_KEY_CHECKS=0;\n";
foreach ($pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN) as $table) {
    $name = '`'.str_replace('`', '``', $table).'`';
    $schema .= $pdo->query('SHOW CREATE TABLE '.$name)->fetch(PDO::FETCH_NUM)[1].";\n\n";
}
$schema .= "SET FOREIGN_KEY_CHECKS=1;\n";
$seed = "-- Required demo accounts; passwords are bcrypt hashes.\nSET NAMES utf8mb4;\n";
foreach (['migrations', 'users'] as $table) {
    $rows = $table === 'users'
        ? DB::table('users')->whereIn('username', ['teacher1', 'teacher2', 'student1', 'student2'])->orderBy('id')->get()
        : DB::table('migrations')->get();
    foreach ($rows as $row) {
        $values = (array) $row;
        if ($table === 'users') {
            $values['remember_token'] = null;
        }
        $columns = implode(', ', array_map(fn ($key) => '`'.$key.'`', array_keys($values)));
        $quoted = implode(', ', array_map(fn ($value) => $value === null ? 'NULL' : $pdo->quote((string) $value), array_values($values)));
        $seed .= 'INSERT INTO `'.$table.'` ('.$columns.') VALUES ('.$quoted.");\n";
    }
}
file_put_contents(__DIR__.'/../database/schema.sql', $schema);
file_put_contents(__DIR__.'/../database/seed.sql', $seed);
file_put_contents(__DIR__.'/../database/challenge1b.sql', $schema."\n".$seed);
echo "Exported MySQL schema and required accounts. No challenge answers or runtime data exported.\n";
