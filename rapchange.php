<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$rap_api_url = 'https://biggamesapi.io/api/rap';
$collection_api_url = 'https://biggamesapi.io/api/collection/Pets';

// Fetch data from APIs
$rap_json_data = file_get_contents($rap_api_url);
$rap_data = json_decode($rap_json_data, true);

$collection_json_data = file_get_contents($collection_api_url);
$collection_data = json_decode($collection_json_data, true);

// JSON file to save items
$json_file = "items.json";
$items = [];

// Process data
foreach ($rap_data['data'] as $rap_item) {
    foreach ($collection_data['data'] as $collection_item) {
        if (strpos($collection_item['configName'], 'Titanic') !== false && $rap_item['configData']['id'] === $collection_item['configName'] || strpos($collection_item['configName'], 'Huge') !== false && $rap_item['configData']['id'] === $collection_item['configName']) {
            $prefix = '';

            if (isset($rap_item['configData']['sh']) && $rap_item['configData']['sh'] === true) {
                $prefix .= 'Shiny ';
            }
            if (isset($rap_item['configData']['pt'])) {
                if ($rap_item['configData']['pt'] === 1) {
                    $prefix .= 'Golden ';
                } elseif ($rap_item['configData']['pt'] === 2) {
                    $prefix .= 'Rainbow ';
                }
            }

            $item_name = $prefix . $rap_item['configData']['id'];
            $item_value = $rap_item['value']; // No division or multiplication

            // Store only name and value
            $items[$item_name] = $item_value;
        }
    }
}

// Save data to JSON file
file_put_contents($json_file, json_encode($items, JSON_PRETTY_PRINT));

echo "Data saved to $json_file successfully.";
?>