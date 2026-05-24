<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$phone = '+26775416360';
$farmer = App\Models\Farmer::where('phone', $phone)->first();
$session = App\Models\SmsSession::where('phone', $phone)->first();

echo "Farmer: " . ($farmer ? "EXISTS (name: {$farmer->name})" : "none") . "\n";
echo "Session: " . ($session ? "EXISTS (step: {$session->step})" : "none") . "\n";

