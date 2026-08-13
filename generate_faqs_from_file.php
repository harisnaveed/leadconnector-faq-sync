<?php

/**
 * Script to parse data.csv into faqs.json containing questions and answers for each device model.
 */

$csvFile = __DIR__ . '/data.csv';
$jsonFile = __DIR__ . '/faqs.json';

if (!file_exists($csvFile)) {
    die("Error: data.csv not found.\n");
}

$handle = fopen($csvFile, 'r');
if (!$handle) {
    die("Error: Could not open data.csv.\n");
}

function formatPrice(string $val): string {
    $val = trim($val);
    if (str_starts_with($val, '$')) {
        return $val;
    }
    // Match numeric values or slash-separated numeric values like 259/179.99
    if (preg_match('/^\d+(\.\d+)?(\/\d+(\.\d+)?)?$/', $val)) {
        return preg_replace('/(\d+(?:\.\d+)?)/', '$$1', $val);
    }
    return $val;
}

function isInvalidValue(string $val): bool {
    $clean = strtoupper(trim($val));
    if ($clean === '' || $clean === 'NA' || $clean === 'N/A' || $clean === 'SKIP' || $clean === '(SKIP)') {
        return true;
    }
    return false;
}

$currentHeaders = [];
$faqs = [];

while (($row = fgetcsv($handle)) !== false) {
    if (empty($row) || count($row) === 0) {
        continue;
    }

    // Clean invisible UTF-8 BOM or whitespace from model name if present
    $row[0] = preg_replace('/[\x{FEFF}\x{200B}]/u', '', trim($row[0]));

    // Check if this row is a header row (e.g., column 1 is "Screen" or "HDMI")
    $col1Upper = isset($row[1]) ? strtoupper(trim($row[1])) : '';
    if ($col1Upper === 'SCREEN' || $col1Upper === 'HDMI') {
        $currentHeaders = array_map('trim', $row);
        continue;
    }

    $modelName = trim($row[0]);
    if ($modelName === '') {
        continue;
    }

    // Collect repair services for this model
    $services = [];
    for ($i = 1; $i < count($row); $i++) {
        $headerName = isset($currentHeaders[$i]) ? trim($currentHeaders[$i]) : '';

        // Skip invalid headers or headers designated as (skip)
        if ($headerName === '' || strtolower($headerName) === '(skip)') {
            continue;
        }

        $val = trim($row[$i]);
        if (isInvalidValue($val)) {
            continue;
        }

        $formattedPrice = formatPrice($val);
        $services[] = "{$headerName}: {$formattedPrice}";
    }

    // If model has valid services, add to FAQs
    if (!empty($services)) {
        $question = "What is the cost of {$modelName}?";
        $answer = implode("\n", $services);

        $faqs[] = [
            'question' => $question,
            'answer'   => $answer
        ];
    }
}

date_default_timezone_set('America/New_York');
$timestampDisplay = date('m/d/Y h:i:s A T');

echo "\n========================================\n";
echo "SUCCESS!\n";
echo "Script Executed: " . basename(__FILE__) . "\n";
echo "Generated File: " . basename($jsonFile) . "\n";
echo "Source File: " . basename($csvFile) . "\n";
echo "Total FAQs Generated: " . count($faqs) . " FAQs\n";
echo "Generated At: {$timestampDisplay}\n";
echo "========================================\n";
