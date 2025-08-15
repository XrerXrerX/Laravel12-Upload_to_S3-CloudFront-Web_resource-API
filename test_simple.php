<?php

/**
 * Simple API Test untuk Laravel Sanctum
 */

// Test login dengan cURL
function testLogin() {
    $url = 'http://localhost:8000/api/login';
    
    $data = [
        'email' => 'user@example.com',
        'password' => 'password123',
        'device_name' => 'Test Device'
    ];
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Accept: application/json'
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    echo "=== Test Login ===\n";
    echo "HTTP Code: " . $httpCode . "\n";
    echo "Response: " . $response . "\n\n";
    
    return json_decode($response, true);
}

// Test register dengan cURL
function testRegister() {
    $url = 'http://localhost:8000/api/register';
    
    $data = [
        'name' => 'Test User',
        'email' => 'testuser@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'device_name' => 'Test Device'
    ];
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Accept: application/json'
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    echo "=== Test Register ===\n";
    echo "HTTP Code: " . $httpCode . "\n";
    echo "Response: " . $response . "\n\n";
    
    return json_decode($response, true);
}

// Test public endpoint
function testPublicEndpoint() {
    $url = 'http://localhost:8000/api/public/images';
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Accept: application/json'
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    echo "=== Test Public Endpoint ===\n";
    echo "HTTP Code: " . $httpCode . "\n";
    echo "Response: " . $response . "\n\n";
}

echo "Laravel API Simple Test\n";
echo "======================\n\n";

// Test public endpoint terlebih dahulu
testPublicEndpoint();

// Test register
$registerResult = testRegister();

// Test login
$loginResult = testLogin();

echo "Test completed!\n";
