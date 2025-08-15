<?php

/**
 * Contoh Testing API Laravel
 * 
 * File ini berisi contoh cara mengakses API menggunakan PHP cURL
 * Jalankan file ini untuk test API endpoints
 */

class ApiTester
{
    private $baseUrl = 'http://localhost:8000/api';
    private $token = null;

    public function __construct($token = null)
    {
        $this->token = $token;
    }

    /**
     * Test login
     */
    public function testLogin($email = 'user@example.com', $password = 'password123')
    {
        echo "=== Testing Login ===\n";
        
        $postData = [
            'email' => $email,
            'password' => $password,
            'device_name' => 'API Tester'
        ];

        $response = $this->makeRequest('POST', '/login', $postData);
        echo "Status: " . $response['status'] . "\n";
        echo "Response: " . $response['body'] . "\n\n";

        // Parse response untuk mendapatkan token
        $data = json_decode($response['body'], true);
        if (isset($data['token'])) {
            $this->token = $data['token'];
            echo "Token obtained: " . substr($data['token'], 0, 20) . "...\n\n";
        }

        return $data;
    }

    /**
     * Test register
     */
    public function testRegister($name = 'Test User', $email = 'test@example.com', $password = 'password123')
    {
        echo "=== Testing Register ===\n";
        
        $postData = [
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'password_confirmation' => $password,
            'device_name' => 'API Tester'
        ];

        $response = $this->makeRequest('POST', '/register', $postData);
        echo "Status: " . $response['status'] . "\n";
        echo "Response: " . $response['body'] . "\n\n";

        // Parse response untuk mendapatkan token
        $data = json_decode($response['body'], true);
        if (isset($data['token'])) {
            $this->token = $data['token'];
            echo "Token obtained: " . substr($data['token'], 0, 20) . "...\n\n";
        }

        return $data;
    }

    /**
     * Test logout
     */
    public function testLogout()
    {
        if (!$this->token) {
            echo "Token required for logout\n\n";
            return;
        }

        echo "=== Testing Logout ===\n";
        
        $response = $this->makeRequest('POST', '/logout');
        echo "Status: " . $response['status'] . "\n";
        echo "Response: " . $response['body'] . "\n\n";

        // Clear token after logout
        $this->token = null;
    }

    /**
     * Test get current user info
     */
    public function testGetMe()
    {
        if (!$this->token) {
            echo "Token required for authenticated endpoints\n\n";
            return;
        }

        echo "=== Testing Get Me ===\n";
        
        $response = $this->makeRequest('GET', '/me');
        echo "Status: " . $response['status'] . "\n";
        echo "Response: " . $response['body'] . "\n\n";
    }

    /**
     * Test endpoint tanpa autentikasi
     */
    public function testPublicEndpoint()
    {
        echo "=== Testing Public Endpoint ===\n";
        
        $response = $this->makeRequest('GET', '/public/images');
        echo "Status: " . $response['status'] . "\n";
        echo "Response: " . $response['body'] . "\n\n";
    }

    /**
     * Test get user info
     */
    public function testGetUser()
    {
        if (!$this->token) {
            echo "Token required for authenticated endpoints\n\n";
            return;
        }

        echo "=== Testing Get User ===\n";
        
        $response = $this->makeRequest('GET', '/user');
        echo "Status: " . $response['status'] . "\n";
        echo "Response: " . $response['body'] . "\n\n";
    }

    /**
     * Test get all images
     */
    public function testGetImages()
    {
        if (!$this->token) {
            echo "Token required for authenticated endpoints\n\n";
            return;
        }

        echo "=== Testing Get Images ===\n";
        
        $response = $this->makeRequest('GET', '/images');
        echo "Status: " . $response['status'] . "\n";
        echo "Response: " . $response['body'] . "\n\n";
    }

    /**
     * Test get image stats
     */
    public function testGetImageStats()
    {
        if (!$this->token) {
            echo "Token required for authenticated endpoints\n\n";
            return;
        }

        echo "=== Testing Get Image Stats ===\n";
        
        $response = $this->makeRequest('GET', '/images/stats');
        echo "Status: " . $response['status'] . "\n";
        echo "Response: " . $response['body'] . "\n\n";
    }

    /**
     * Test upload image
     */
    public function testUploadImage($imagePath = null)
    {
        if (!$this->token) {
            echo "Token required for authenticated endpoints\n\n";
            return;
        }

        if (!$imagePath || !file_exists($imagePath)) {
            echo "Image file not found: $imagePath\n\n";
            return;
        }

        echo "=== Testing Upload Image ===\n";
        
        $postData = [
            'image' => new CURLFile($imagePath),
            'title' => 'Test Image via API',
            'description' => 'This is a test image uploaded via API',
            'storage_type' => 'local'
        ];

        $response = $this->makeRequest('POST', '/images', $postData);
        echo "Status: " . $response['status'] . "\n";
        echo "Response: " . $response['body'] . "\n\n";
    }

    /**
     * Test delete image
     */
    public function testDeleteImage($imageId)
    {
        if (!$this->token) {
            echo "Token required for authenticated endpoints\n\n";
            return;
        }

        echo "=== Testing Delete Image ===\n";
        
        $response = $this->makeRequest('DELETE', "/images/$imageId");
        echo "Status: " . $response['status'] . "\n";
        echo "Response: " . $response['body'] . "\n\n";
    }

    /**
     * Make HTTP request
     */
    private function makeRequest($method, $endpoint, $data = null)
    {
        $url = $this->baseUrl . $endpoint;
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Accept: application/json',
            'Content-Type: application/json'
        ]);

        if ($this->token) {
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Accept: application/json',
                'Authorization: Bearer ' . $this->token
            ]);
        }

        if ($method === 'POST' && $data) {
            curl_setopt($ch, CURLOPT_POST, true);
            if (isset($data['image']) && $data['image'] instanceof CURLFile) {
                // File upload
                curl_setopt($ch, CURLOPT_HTTPHEADER, [
                    'Accept: application/json',
                    'Authorization: Bearer ' . $this->token
                ]);
                curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
            } else {
                // JSON data
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            }
        } elseif ($method === 'PUT' && $data) {
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        } elseif ($method === 'DELETE') {
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
        }

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return [
            'status' => $httpCode,
            'body' => $response
        ];
    }
}

// Contoh penggunaan
echo "Laravel API Tester\n";
echo "==================\n\n";

// Test tanpa token (public endpoints)
$tester = new ApiTester();
$tester->testPublicEndpoint();

// Test login untuk mendapatkan token
echo "Testing Authentication:\n";
$loginResult = $tester->testLogin('user@example.com', 'password123');

// Jika login berhasil, test endpoint yang memerlukan autentikasi
if (isset($loginResult['token'])) {
    echo "Testing Authenticated Endpoints:\n";
    $tester->testGetMe();
    $tester->testGetUser();
    $tester->testGetImages();
    $tester->testGetImageStats();
    
    // Test upload image (ganti path sesuai file yang ada)
    // $tester->testUploadImage('/path/to/test-image.jpg');
    
    // Test delete image (ganti ID sesuai image yang ada)
    // $tester->testDeleteImage(1);
    
    // Test logout
    $tester->testLogout();
} else {
    echo "Login failed. Cannot test authenticated endpoints.\n";
}

// Test register (optional)
echo "Testing Registration:\n";
$tester->testRegister('New User', 'newuser@example.com', 'password123');

echo "Testing completed!\n";
