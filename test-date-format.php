<?php
require_once 'vendor/autoload.php';

use Carbon\Carbon;

// Test the date formatting logic
$testDates = [
    '2025-05-14 00:00:00',
    '2025-05-30 00:00:00',
    '2024-12-25 00:00:00'
];

echo "Testing date formatting logic:\n";
echo "==============================\n";

foreach ($testDates as $testDate) {
    try {
        $carbon = Carbon::parse($testDate);
        $formatted = $carbon->format('d M Y');
        echo "Original: {$testDate}\n";
        echo "Formatted: {$formatted}\n";
        echo "Type: " . gettype($formatted) . "\n";
        echo "---\n";
    } catch (Exception $e) {
        echo "Error formatting {$testDate}: " . $e->getMessage() . "\n";
    }
}
