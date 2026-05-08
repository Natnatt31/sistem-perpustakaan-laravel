<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$count = 0;
foreach (\App\Models\Peminjaman::all() as $p) {
    if ($p->denda < 0) {
        $p->denda = abs($p->denda);
        $p->save();
        $count++;
    }
}
echo "Fixed $count records.\n";
