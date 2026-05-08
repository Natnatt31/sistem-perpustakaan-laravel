<?php
require 'vendor/autoload.php';
$d1 = \Carbon\Carbon::parse('2026-04-20');
$d2 = \Carbon\Carbon::parse('2026-04-21');
echo 'd1->diffInDays(d2): ' . $d1->diffInDays($d2) . "\n";
echo 'd1->diffInDays(d2, false): ' . $d1->diffInDays($d2, false) . "\n";
echo 'd2->diffInDays(d1): ' . $d2->diffInDays($d1) . "\n";
echo 'd2->diffInDays(d1, false): ' . $d2->diffInDays($d1, false) . "\n";
