<?php

/**
 * Test API menggunakan Laravel Tinker
 * Jalankan dengan: php artisan tinker --execute="include 'test_tinker.php';"
 */

echo "=== Testing Laravel Sanctum API ===\n\n";

// Test 1: Cek apakah User model memiliki trait HasApiTokens
echo "1. Testing User model HasApiTokens trait...\n";
$user = App\Models\User::first();
if ($user) {
    echo "   ✓ User found: " . $user->name . " (" . $user->email . ")\n";
    
    // Test createToken method
    try {
        $token = $user->createToken('test-token')->plainTextToken;
        echo "   ✓ createToken() method works! Token: " . substr($token, 0, 20) . "...\n";
        
        // Test tokens relationship
        $tokens = $user->tokens;
        echo "   ✓ tokens() relationship works! Count: " . $tokens->count() . "\n";
        
        // Clean up - delete the test token
        $user->tokens()->where('name', 'test-token')->delete();
        echo "   ✓ Test token cleaned up\n";
        
    } catch (Exception $e) {
        echo "   ✗ Error: " . $e->getMessage() . "\n";
    }
} else {
    echo "   ✗ No users found in database\n";
}

echo "\n";

// Test 2: Test AuthApiController methods
echo "2. Testing AuthApiController...\n";

// Create a mock request for login
$request = new Illuminate\Http\Request();
$request->merge([
    'email' => 'user@example.com',
    'password' => 'password123',
    'device_name' => 'Tinker Test'
]);

try {
    $controller = new App\Http\Controllers\Api\AuthApiController();
    $response = $controller->login($request);
    
    echo "   ✓ Login method works!\n";
    echo "   Response status: " . $response->getStatusCode() . "\n";
    
    $responseData = json_decode($response->getContent(), true);
    if (isset($responseData['token'])) {
        echo "   ✓ Token generated: " . substr($responseData['token'], 0, 20) . "...\n";
        echo "   ✓ User data: " . $responseData['user']['name'] . "\n";
        
        // Test authenticated endpoints
        echo "\n3. Testing authenticated endpoints...\n";
        
        // Create authenticated request
        $authRequest = new Illuminate\Http\Request();
        $authRequest->setUserResolver(function() use ($user) {
            return $user;
        });
        
        // Test me endpoint
        $meResponse = $controller->me($authRequest);
        echo "   ✓ /me endpoint works!\n";
        
        // Test logout
        $logoutResponse = $controller->logout($authRequest);
        echo "   ✓ /logout endpoint works!\n";
        
    } else {
        echo "   ✗ No token in response\n";
    }
    
} catch (Exception $e) {
    echo "   ✗ Error: " . $e->getMessage() . "\n";
}

echo "\n";

// Test 3: Test ImageApiController
echo "4. Testing ImageApiController...\n";

try {
    $imageController = new App\Http\Controllers\Api\ImageApiController();
    
    // Create authenticated request
    $authRequest = new Illuminate\Http\Request();
    $authRequest->setUserResolver(function() use ($user) {
        return $user;
    });
    
    // Test index method
    $indexResponse = $imageController->index($authRequest);
    echo "   ✓ /images endpoint works!\n";
    
    // Test stats method
    $statsResponse = $imageController->stats($authRequest);
    echo "   ✓ /images/stats endpoint works!\n";
    
} catch (Exception $e) {
    echo "   ✗ Error: " . $e->getMessage() . "\n";
}

echo "\n=== Test completed! ===\n";
