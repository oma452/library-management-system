<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Member;

echo "Setting expiry dates for existing members...\n\n";

$updated = 0;
$members = Member::whereNull('expiry_date')->get();

foreach ($members as $member) {
    $member->expiry_date = $member->membership_date->copy()->addYear();
    $member->save();
    $updated++;
    echo "✓ {$member->user->name} - Expiry: {$member->expiry_date->format('Y-m-d')}\n";
}

echo "\n✅ Updated $updated members with expiry dates (1 year from membership date)\n";
