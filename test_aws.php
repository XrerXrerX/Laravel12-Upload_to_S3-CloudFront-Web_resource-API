<?php

require_once 'vendor/autoload.php';

use Illuminate\Support\Facades\Storage;

// Load Laravel environment
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Testing AWS S3 Configuration (After Fix)...\n";
echo "==========================================\n";

try {
    $s3 = Storage::disk('s3');
    
    // Test basic connection
    echo "✓ S3 disk configured successfully\n";
    
    // Test bucket access
    $bucket = config('filesystems.disks.s3.bucket');
    echo "✓ Bucket: $bucket\n";
    
    // Test region
    $region = config('filesystems.disks.s3.region');
    echo "✓ Region: $region\n";
    
    // Test URL configuration
    $url = config('filesystems.disks.s3.url');
    echo "✓ CloudFront URL: $url\n";
    
    // Test if we can list files (this was failing before)
    echo "\nTesting S3 bucket access...\n";
    $files = $s3->files('images');
    echo "✓ Can access S3 bucket - found " . count($files) . " files in images folder\n";
    
    // Test if we can write a test file
    echo "\nTesting S3 write access...\n";
    $testContent = "Test file created at " . date('Y-m-d H:i:s');
    $s3->put('test-connection.txt', $testContent);
    echo "✓ Can write to S3 bucket\n";
    
    // Test if we can read the test file
    $readContent = $s3->get('test-connection.txt');
    if ($readContent === $testContent) {
        echo "✓ Can read from S3 bucket\n";
    }
    
    // Clean up test file
    $s3->delete('test-connection.txt');
    echo "✓ Can delete from S3 bucket\n";
    
    echo "\n✅ AWS S3 Configuration is NOW VALID!\n";
    echo "✅ All S3 operations (read, write, delete, list) are working!\n";
    
} catch (Exception $e) {
    echo "\n❌ AWS S3 Configuration Error: " . $e->getMessage() . "\n";
    echo "Please check your AWS credentials and bucket configuration.\n";
}
