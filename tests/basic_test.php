<?php
// Basic automated test script for the pharmacy project

// URL of the local server
$baseUrl = 'http://localhost:8000';

// Function to make HTTP GET request and return response
function httpGet($url) {
    $options = [
        "http" => [
            "method" => "GET",
            "header" => "Accept: text/html\r\n"
        ]
    ];
    $context = stream_context_create($options);
    return file_get_contents($url, false, $context);
}

// Test home page loads
$response = httpGet($baseUrl . '/');
if (strpos($response, 'Pharmacy') !== false) {
    echo "Home page test passed.\n";
} else {
    echo "Home page test failed.\n";
}

// Add more tests as needed for other pages or API endpoints

?>
