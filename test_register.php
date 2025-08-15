<?php

/**
 * Test Script untuk API Register
 * Menampilkan berbagai contoh body request untuk endpoint register
 */

class RegisterTester
{
    private $baseUrl = 'http://localhost:8000/api';
    
    /**
     * Test register dengan body minimal
     */
    public function testMinimalRegister()
    {
        echo "=== Test Register Minimal ===\n";
        
        $data = [
            'name' => 'Test User',
            'email' => 'testuser' . time() . '@example.com', // Unique email
            'password' => 'password123',
            'password_confirmation' => 'password123'
        ];
        
        $this->makeRegisterRequest($data);
    }
    
    /**
     * Test register dengan device name
     */
    public function testRegisterWithDeviceName()
    {
        echo "=== Test Register dengan Device Name ===\n";
        
        $data = [
            'name' => 'Device User',
            'email' => 'deviceuser' . time() . '@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'device_name' => 'iPhone 15 Pro'
        ];
        
        $this->makeRegisterRequest($data);
    }
    
    /**
     * Test register dengan semua field
     */
    public function testFullRegister()
    {
        echo "=== Test Register Lengkap ===\n";
        
        $data = [
            'name' => 'Full User',
            'email' => 'fulluser' . time() . '@example.com',
            'password' => 'SecurePass123!',
            'password_confirmation' => 'SecurePass123!',
            'device_name' => 'MacBook Pro M3',
            'phone' => '+6281234567890',
            'address' => 'Jl. Sudirman No. 123, Jakarta Pusat',
            'date_of_birth' => '1990-05-15',
            'gender' => 'male',
            'username' => 'fulluser' . time()
        ];
        
        $this->makeRegisterRequest($data);
    }
    
    /**
     * Test register dengan password yang kuat
     */
    public function testStrongPasswordRegister()
    {
        echo "=== Test Register dengan Password Kuat ===\n";
        
        $data = [
            'name' => 'Secure User',
            'email' => 'secureuser' . time() . '@example.com',
            'password' => 'MySecure@Password2024!',
            'password_confirmation' => 'MySecure@Password2024!',
            'device_name' => 'Chrome Browser - Windows'
        ];
        
        $this->makeRegisterRequest($data);
    }
    
    /**
     * Test register error - password tidak match
     */
    public function testPasswordMismatchError()
    {
        echo "=== Test Error: Password Mismatch ===\n";
        
        $data = [
            'name' => 'Error User',
            'email' => 'erroruser' . time() . '@example.com',
            'password' => 'password123',
            'password_confirmation' => 'differentpassword'
        ];
        
        $this->makeRegisterRequest($data);
    }
    
    /**
     * Test register error - email sudah ada
     */
    public function testEmailExistsError()
    {
        echo "=== Test Error: Email Already Exists ===\n";
        
        $data = [
            'name' => 'Duplicate User',
            'email' => 'user@example.com', // Email yang sudah ada
            'password' => 'password123',
            'password_confirmation' => 'password123'
        ];
        
        $this->makeRegisterRequest($data);
    }
    
    /**
     * Test register error - password terlalu pendek
     */
    public function testShortPasswordError()
    {
        echo "=== Test Error: Password Too Short ===\n";
        
        $data = [
            'name' => 'Short Password User',
            'email' => 'shortuser' . time() . '@example.com',
            'password' => '123',
            'password_confirmation' => '123'
        ];
        
        $this->makeRegisterRequest($data);
    }
    
    /**
     * Test register error - field required
     */
    public function testMissingFieldsError()
    {
        echo "=== Test Error: Missing Required Fields ===\n";
        
        $data = [
            'name' => 'Missing User'
            // Email dan password tidak ada
        ];
        
        $this->makeRegisterRequest($data);
    }
    
    /**
     * Make register request
     */
    private function makeRegisterRequest($data)
    {
        $url = $this->baseUrl . '/register';
        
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
        
        echo "HTTP Code: " . $httpCode . "\n";
        echo "Request Body: " . json_encode($data, JSON_PRETTY_PRINT) . "\n";
        echo "Response: " . $response . "\n";
        echo "---\n\n";
        
        return [
            'status' => $httpCode,
            'body' => $response
        ];
    }
    
    /**
     * Tampilkan contoh body request
     */
    public function showExamples()
    {
        echo "=== Contoh Body Request untuk Register ===\n\n";
        
        echo "1. Register Minimal:\n";
        echo json_encode([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123'
        ], JSON_PRETTY_PRINT);
        echo "\n\n";
        
        echo "2. Register dengan Device Name:\n";
        echo json_encode([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'device_name' => 'iPhone 15'
        ], JSON_PRETTY_PRINT);
        echo "\n\n";
        
        echo "3. Register Lengkap:\n";
        echo json_encode([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'device_name' => 'MacBook Pro',
            'phone' => '+6281234567890',
            'address' => 'Jl. Sudirman No. 123, Jakarta',
            'date_of_birth' => '1990-05-15',
            'gender' => 'male',
            'username' => 'johndoe'
        ], JSON_PRETTY_PRINT);
        echo "\n\n";
        
        echo "4. Register untuk Mobile App:\n";
        echo json_encode([
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'password' => 'SecurePass123!',
            'password_confirmation' => 'SecurePass123!',
            'device_name' => 'Android Samsung Galaxy S24'
        ], JSON_PRETTY_PRINT);
        echo "\n\n";
        
        echo "5. Register untuk Web App:\n";
        echo json_encode([
            'name' => 'Admin User',
            'email' => 'admin@company.com',
            'password' => 'Admin@2024!',
            'password_confirmation' => 'Admin@2024!',
            'device_name' => 'Chrome Browser - Windows'
        ], JSON_PRETTY_PRINT);
        echo "\n\n";
    }
}

// Main execution
echo "Laravel API Register Tester\n";
echo "==========================\n\n";

$tester = new RegisterTester();

// Tampilkan contoh body request
$tester->showExamples();

echo "=== Testing Register Endpoints ===\n\n";

// Test successful registrations
$tester->testMinimalRegister();
$tester->testRegisterWithDeviceName();
$tester->testFullRegister();
$tester->testStrongPasswordRegister();

echo "=== Testing Error Cases ===\n\n";

// Test error cases
$tester->testPasswordMismatchError();
$tester->testEmailExistsError();
$tester->testShortPasswordError();
$tester->testMissingFieldsError();

echo "Testing completed!\n";
echo "\nUntuk menggunakan contoh body di atas:\n";
echo "1. Copy salah satu contoh JSON\n";
echo "2. Paste ke Postman atau cURL\n";
echo "3. Ganti email dengan email yang unik\n";
echo "4. Jalankan request\n";
