<?php

/**
 * CLI Script to download FAQs from GoHighLevel (GHL) API.
 * Usage: php downloader.php [knowledgeBaseId] [locationId] [token]
 */

// Set US Eastern Time zone (EDT/EST)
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

echo "\nFetching FAQs from GoHighLevel API...\n";

$allFaqs = [];
$limit = 100;
$hasMore = true;
$lastFaqId = '';

while ($hasMore) {
    $url = "https://services.leadconnectorhq.com/knowledge-bases/faqs?knowledgeBaseId=" . urlencode($kbId) . "&locationId=" . urlencode($locationId) . "&limit={$limit}";
    if (!empty($lastFaqId)) {
        $url .= "&lastFaqId=" . urlencode($lastFaqId);
    }

    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 20,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false,
        CURLOPT_CUSTOMREQUEST => 'GET',
        CURLOPT_HTTPHEADER => [
            'Accept: application/json',
            'Version: 2021-04-15',
            'Authorization: Bearer ' . $token
        ],
    ]);

    $response = curl_exec($curl);
    $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

    if (curl_errno($curl)) {
        echo "Curl Error: " . curl_error($curl) . "\n";
        curl_close($curl);
        break;
    }

    curl_close($curl);

    if ($httpCode !== 200) {
        echo "API Error (HTTP {$httpCode}): {$response}\n";
        break;
    }

    $data = json_decode($response, true);
    $fetchedFaqs = [];

    if (isset($data['faqs']) && is_array($data['faqs'])) {
        $fetchedFaqs = $data['faqs'];
    } elseif (isset($data['data']) && is_array($data['data'])) {
        $fetchedFaqs = $data['data'];
    } elseif (is_array($data)) {
        $fetchedFaqs = $data;
    }

    if (empty($fetchedFaqs)) {
        break;
    }

    $allFaqs = array_merge($allFaqs, $fetchedFaqs);

    if (isset($data['hasMore']) && $data['hasMore'] === false) {
        $hasMore = false;
    } elseif (isset($data['lastFaqId']) && !empty($data['lastFaqId'])) {
        $lastFaqId = $data['lastFaqId'];
    } else {
        $hasMore = false;
    }
}

$cleanFaqs = [];
foreach ($allFaqs as $item) {
    if (isset($item['question']) && isset($item['answer'])) {
        $cleanFaqs[] = [
            'question' => trim($item['question']),
            'answer'   => trim($item['answer'])
        ];
    }
}

$count = count($cleanFaqs);
// US Date/Time Format (MM-DD-YYYY_hh-mm-ss_AM/PM)
$timestampFile = date('m-d-Y_h-i-s_A');
$timestampDisplay = date('m/d/Y h:i:s A T');

$filename = "old_faqs_{$timestampFile}_count_{$count}.json";
$filePath = __DIR__ . '/' . $filename;

file_put_contents($filePath, json_encode($cleanFaqs, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));

echo "\n========================================\n";
echo "SUCCESS!\n";
echo "Total FAQs Downloaded: {$count}\n";
echo "Saved to File: {$filename}\n";
echo "Downloaded At (US Format): {$timestampDisplay}\n";
echo "========================================\n";
