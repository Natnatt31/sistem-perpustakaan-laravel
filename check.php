<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

foreach (\App\Models\Peminjaman::all() as $p) {
    echo implode(' | ', [$p->id, 'tenggat:'.$p->tenggat_kembali, 'status:'.$p->status, 'kembali:'.$p->tanggal_kembali, 'denda:'.$p->denda]) . "\n";
}
