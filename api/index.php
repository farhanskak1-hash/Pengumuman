<?php

// Pastikan direktori sementara di Vercel (/tmp) tersedia karena filesystem utama bersifat read-only.
$tmpDirs = [
    '/tmp/storage/app',
    '/tmp/storage/framework/cache/data',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/framework/views',
    '/tmp/storage/logs',
    '/tmp/views',
];

foreach ($tmpDirs as $dir) {
    if (! is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }
}

// Jika sertifikat CA Aiven MySQL diberikan lewat env MYSQL_ATTR_SSL_CA_PEM, tulis ke /tmp/aiven-ca.pem.
$caPem = getenv('MYSQL_ATTR_SSL_CA_PEM') ?: ($_ENV['MYSQL_ATTR_SSL_CA_PEM'] ?? null);
if ($caPem && ! getenv('MYSQL_ATTR_SSL_CA')) {
    $caPath = '/tmp/aiven-ca.pem';
    if (! file_exists($caPath)) {
        file_put_contents($caPath, str_replace('\n', "\n", $caPem));
    }
    putenv("MYSQL_ATTR_SSL_CA={$caPath}");
    $_ENV['MYSQL_ATTR_SSL_CA'] = $caPath;
    $_SERVER['MYSQL_ATTR_SSL_CA'] = $caPath;
}

require __DIR__.'/../public/index.php';
