<?php

/**
 * CLI Script to post all FAQs from faqs.json to GoHighLevel (GHL) API.
 * Usage: php post_faqs.php [knowledgeBaseId] [locationId] [token]
 */

date_default_timezone_set('America/New_York');

function prompt(string $label): string {
    echo $label;
    $handle = fopen("php://stdin", "r");
    $line = fgets($handle);
    fclose($handle);
    return trim((string)$line);
}

// Check command line arguments if passed, otherwise prompt interactively
$kbId = isset($argv[1]) ? trim($argv[1]) : '';
$locationId = isset($argv[2]) ? trim($argv[2]) : '';
$token = isset($argv[3]) ? trim($argv[3]) : '';

if (empty($kbId)) {
    $kbId = prompt("Enter Knowledge Base ID: ");
}

if (empty($locationId)) {
    $locationId = prompt("Enter Location ID: ");
}

if (empty($token)) {
    $token = prompt("Enter Authorization Bearer Token: ");
}

if (empty($kbId) || empty($locationId) || empty($token)) {
    die("Error: Knowledge Base ID, Location ID, and Bearer Token are required.\n");
}

$jsonFile = __DIR__ . '/faqs.json';

if (!file_exists($jsonFile)) {
    die("Error: faqs.json file does not exist.\n");
}

$faqs = json_decode(file_get_contents($jsonFile), true);

if (!is_array($faqs) || empty($faqs)) {
    die("Error: No FAQs found in faqs.json.\n");
}

$totalFaqs = count($faqs);
$postUrl = "https://services.leadconnectorhq.com/knowledge-bases/faqs";

echo "\n========================================\n";
echo "Starting to post {$totalFaqs} FAQs to GHL...\n";
echo "Knowledge Base ID: {$kbId}\n";
echo "Location ID: {$locationId}\n";
echo "========================================\n\n";

$successCount = 0;
$failCount = 0;

foreach ($faqs as $index => $faq) {
    $question = $faq['question'] ?? '';
    $answer = $faq['answer'] ?? '';

    if (empty($question) || empty($answer)) {
        echo "Skipping FAQ #" . ($index + 1) . ": missing question or answer.\n";
        continue;
    }

    $postData = [
        "locationId"      => $locationId,
        "question"        => $question,
        "answer"          => $answer,
        "knowledgeBaseId" => $kbId
    ];

    $curl = curl_init();

    curl_setopt_array($curl, [
        CURLOPT_URL            => $postUrl,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING       => '',
        CURLOPT_MAXREDIRS      => 10,
        CURLOPT_TIMEOUT        => 20,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST  => 'POST',
        CURLOPT_POSTFIELDS     => json_encode($postData),
        CURLOPT_HTTPHEADER     => [
            'Content-Type: application/json',
            'Accept: application/json',
            'Version: v3',
            'Authorization: Bearer ' . $token
        ],
    ]);

    $response = curl_exec($curl);
    $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    $curlError = curl_error($curl);
    curl_close($curl);

    $num = $index + 1;
    echo "[{$num}/{$totalFaqs}] " . $question . "\n";

    if ($curlError) {
        echo "   -> Error: cURL Error - {$curlError}\n";
        $failCount++;
    } elseif ($httpCode === 200 || $httpCode === 201) {
        echo "   -> Success! (HTTP {$httpCode})\n";
        $successCount++;
    } else {
        echo "   -> Failed (HTTP {$httpCode}): {$response}\n";
        $failCount++;
    }

    // Brief delay to prevent rate limit issues
    usleep(100000); // 100ms
}

$timestampDisplay = date('m/d/Y h:i:s A T');

echo "\n========================================\n";
echo "POST PROCESS COMPLETED!\n";
echo "Total Processed: {$totalFaqs}\n";
echo "Successfully Posted: {$successCount}\n";
echo "Failed: {$failCount}\n";
echo "Completed At: {$timestampDisplay}\n";
echo "========================================\n";
