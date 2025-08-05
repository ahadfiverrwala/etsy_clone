<?php
// Script to download images from Etsy URLs

echo "Downloading images...\n";

// Create images directory if it doesn't exist
if (!file_exists('assets/images/')) {
    mkdir('assets/images/', 0777, true);
}

// Image URLs and their local filenames
$images = [
    'bedside-table.jpg' => 'https://i.etsystatic.com/ij/b16ad1/7120607843/ij_680x540.7120607843_qf8v711z.jpg?version=0',
    'fairy-tale.jpg' => 'https://i.etsystatic.com/11367853/r/il/dd2c89/6798861800/il_600x600.6798861800_fv9q.jpg'
];

foreach ($images as $filename => $url) {
    $filepath = 'assets/images/' . $filename;
    
    echo "Downloading $filename...\n";
    
    // Download the image
    $image_content = file_get_contents($url);
    
    if ($image_content !== false) {
        // Save the image
        if (file_put_contents($filepath, $image_content)) {
            echo "✅ Successfully downloaded: $filename\n";
        } else {
            echo "❌ Failed to save: $filename\n";
        }
    } else {
        echo "❌ Failed to download: $filename\n";
    }
}

echo "Download complete!\n";
?> 