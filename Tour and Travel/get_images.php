<?php
// get_images.php - Dynamically returns available images for package cards
header('Content-Type: application/json');

$images = [];
$allowed_ext = ['jpg', 'jpeg', 'png'];
$dir = __DIR__ . '/images';

if (is_dir($dir)) {
    if ($dh = opendir($dir)) {
        while (($file = readdir($dh)) !== false) {
            if ($file != "." && $file != "..") {
                $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                if (in_array($ext, $allowed_ext)) {
                    $images[] = $file;
                }
            }
        }
        closedir($dh);
    }
}

echo json_encode($images);
?>
