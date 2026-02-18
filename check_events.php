<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

use App\Models\Event;

echo "\n==================================\n";
echo "CECK EVENTS DI DATABASE\n";
echo "==================================\n\n";

$allEvents = Event::all();
echo "Total Events: " . $allEvents->count() . "\n\n";

foreach ($allEvents as $event) {
    echo "Judul: " . $event->judul . "\n";
    echo "Status: " . $event->status . "\n";
    echo "Link: " . ($event->link ? $event->link : "[KOSONG/NULL]") . "\n";
    echo "Region: " . $event->region . "\n";
    echo "---\n";
}

echo "\n=== HANYA BERLANGSUNG ===\n";
$ongoing = Event::where('status', 'berlangsung')->get();
if ($ongoing->count() > 0) {
    foreach ($ongoing as $event) {
        echo $event->judul . " | Link: " . ($event->link ? $event->link : "NULL") . "\n";
    }
} else {
    echo "Tidak ada event yang berlangsung\n";
}

echo "\nDone.\n";
?>
