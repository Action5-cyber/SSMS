<?php
// Ensure target upload directory exists
$dir = __DIR__ . '/uploads/exam_captures/';
if (!is_dir($dir)) {
    mkdir($dir, 0755, true);
}

// Direct URLs to real human stock photographs
$photos = [
    'sample1.jpg' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=800&auto=format&fit=crop&q=80',
    'sample2.jpg' => 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?w=800&auto=format&fit=crop&q=80',
    'sample3.jpg' => 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=800&auto=format&fit=crop&q=80'
];

echo "<h2>Downloading Real Human Photographs...</h2>";

foreach ($photos as $filename => $url) {
    $filePath = $dir . $filename;
    
    // Download image content
    $imageContent = @file_get_contents($url);
    
    if ($imageContent !== false) {
        file_put_contents($filePath, $imageContent);
        echo "<p style='color:green;'>✓ Saved: <strong>{$filename}</strong></p>";
    } else {
        echo "<p style='color:red;'>✗ Failed to download {$filename}. Check internet connection.</p>";
    }
}

echo "<br><a href='admin_dashboard.php'>Go to Admin Dashboard</a>";
?>