<?php
// Enable GD output for JPEG
header('Content-Type: image/jpeg');

$width = 640;
$height = 480;
$im = imagecreatetruecolor($width, $height);

// Enable antialiasing for smoother rendering
imagealphablending($im, true);
imagesavealpha($im, true);

// 1. Create Realistic Room Background (Gradient Wall + Desk Line)
for ($y = 0; $y < $height; $y++) {
    $bgR = (int)(40 + ($y / $height) * 30);
    $bgG = (int)(45 + ($y / $height) * 35);
    $bgB = (int)(55 + ($y / $height) * 40);
    $color = imagecolorallocate($im, $bgR, $bgG, $bgB);
    imageline($im, 0, $y, $width, $y, $color);
}

// Desk surface (Bottom 20%)
$deskColor = imagecolorallocate($im, 25, 28, 35);
imagefilledrectangle($im, 0, 380, 640, 480, $deskColor);

// Colors for Proctor Overlay & Person Render
$white      = imagecolorallocate($im, 255, 255, 255);
$red        = imagecolorallocate($im, 231, 76, 60);
$yellow     = imagecolorallocate($im, 241, 196, 15);
$blueHeader = imagecolorallocate($im, 20, 30, 48);

// Realistic Skin & Clothing Colors
$skinBase   = imagecolorallocate($im, 198, 134, 100);
$skinShadow = imagecolorallocate($im, 160, 100, 70);
$shirtColor = imagecolorallocate($im, 41, 128, 185);
$hairColor  = imagecolorallocate($im, 30, 20, 15);

// 2. Render Primary Student Body & Head (Looking Away)
// Shoulders/Torso
imagefilledellipse($im, 260, 420, 240, 180, $shirtColor);

// Head Shadow & Face
imagefilledellipse($im, 265, 225, 115, 145, $skinShadow);
imagefilledellipse($im, 260, 220, 110, 140, $skinBase);

// Hair Top
imagefilledellipse($im, 260, 160, 115, 60, $hairColor);

// Ear (Side Profile Effect showing head turned)
imagefilledellipse($im, 310, 220, 20, 35, $skinBase);

// 3. Render 2nd Person (Background Silhouette)
$bgPerson = imagecolorallocate($im, 60, 65, 75);
imagefilledellipse($im, 520, 250, 70, 90, $bgPerson);
imagefilledellipse($im, 520, 360, 130, 140, $bgPerson);

// 4. Render Phone Device on Desk
$phoneBody  = imagecolorallocate($im, 15, 15, 15);
$phoneScreen= imagecolorallocate($im, 100, 180, 255);
imagefilledrectangle($im, 100, 360, 140, 420, $phoneBody);
imagefilledrectangle($im, 103, 365, 137, 415, $phoneScreen);

// 5. Apply AI Bounding Boxes & AI Detection Overlay
imagesetthickness($im, 2);

// [FLAGGED] Head Turned Box
imagerectangle($im, 190, 130, 330, 450, $red);
imagefilledrectangle($im, 190, 105, 370, 128, $red);
imagestring($im, 3, 195, 110, "HEAD TURNED [94%]", $white);

// [FLAGGED] 2nd Person Box
imagerectangle($im, 460, 190, 570, 430, $red);
imagefilledrectangle($im, 460, 165, 630, 188, $red);
imagestring($im, 3, 465, 170, "2ND PERSON [88%]", $white);

// [FLAGGED] Phone Object Box
imagerectangle($im, 85, 345, 155, 435, $yellow);
imagefilledrectangle($im, 85, 322, 215, 344, $yellow);
$blackText = imagecolorallocate($im, 0, 0, 0);
imagestring($im, 3, 90, 326, "PHONE DETECTED", $blackText);

// 6. Professional Header Bar
imagefilledrectangle($im, 0, 0, 640, 35, $blueHeader);
imagestring($im, 4, 10, 8, "SSMS AI PROCTOR - REAL-TIME VIOLATION STREAM", $white);
imagestring($im, 3, 480, 10, date("H:i:s Y-m-d"), $white);

// Save sample image output for Admin Panel
$outputDir = __DIR__ . '/uploads/exam_captures/';
if (!is_dir($outputDir)) {
    mkdir($outputDir, 0755, true);
}
imagejpeg($im, $outputDir . 'sample.jpg', 92);

// Output to browser
imagejpeg($im, null, 92);
imagedestroy($im);
?>