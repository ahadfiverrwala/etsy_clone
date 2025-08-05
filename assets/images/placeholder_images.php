<?php
// Create placeholder images for the website

$images = [
    // Hero section
    'bedside-table.jpg' => 'Bedside Tables',
    
    // Featured interests
    'fairy-tale.jpg' => 'Fairy Tale Romance',
    'cherry.jpg' => 'Cherry Picked',
    'tutti-fruiti.jpg' => 'Tutti Fruiti',
    'swimming.jpg' => 'Swimming',
    
    // Summer section
    'new-arrivals.jpg' => 'New Arrivals',
    'summer-bestsellers.jpg' => 'Summer Bestsellers',
    'linen-finds.jpg' => 'Linen Finds',
    'hosting-essentials.jpg' => 'Hosting Essentials',
    'back-to-school.jpg' => 'Back to School',
    
    // Birthday gifts
    'custom-labels.jpg' => 'Custom Labels',
    'special-gifts.jpg' => 'Special Gifts',
    'wedding-gifts.jpg' => 'Wedding Gifts',
    'preppy-gifts.jpg' => 'Preppy Gifts',
    'book-lover-gifts.jpg' => 'Book Lover Gifts',
    'coloring-pages.jpg' => 'Coloring Pages',
    'host-gifts.jpg' => 'Host Gifts',
    
    // Save now section
    'birthday-gifts.jpg' => 'Birthday Gifts',
    'linen-style.jpg' => 'Linen Style',
    'pet-gifts.jpg' => 'Pet Gifts',
    'vintage-finds.jpg' => 'Vintage Finds',
    'travel-accessories.jpg' => 'Travel Accessories',
    
    // Back to school
    'backpacks.jpg' => 'Backpacks',
    'first-day-sign.jpg' => 'First Day Sign',
    'embroidered-shirt.jpg' => 'Embroidered Shirt',
    'embroidered-sweatshirt.jpg' => 'Embroidered Sweatshirt',
    'apple-stickers.jpg' => 'Apple Stickers',
    'personalized-pencils.jpg' => 'Personalized Pencils',
    
    // Categories
    'categories/handmade.jpg' => 'Handmade',
    'categories/jewelry.jpg' => 'Jewelry',
    'categories/home-living.jpg' => 'Home & Living',
    'categories/clothing.jpg' => 'Clothing',
    'categories/digital-products.jpg' => 'Digital Products',
    'categories/craft-supplies.jpg' => 'Craft Supplies',
    'categories/vintage.jpg' => 'Vintage',
    'categories/weddings.jpg' => 'Weddings',
    'categories/toys-games.jpg' => 'Toys & Games',
    'categories/art.jpg' => 'Art',
    
    // Products
    'products/ceramic-mug.jpg' => 'Ceramic Mug',
    'products/silver-necklace.jpg' => 'Silver Necklace',
    'products/macrame-wall.jpg' => 'Macrame Wall',
    'products/personalized-tshirt.jpg' => 'Personalized T-Shirt',
    'products/digital-planner.jpg' => 'Digital Planner',
    'products/crochet-kit.jpg' => 'Crochet Kit',
    'products/vintage-camera.jpg' => 'Vintage Camera',
    'products/wedding-invitations.jpg' => 'Wedding Invitations',
    'products/wooden-puzzle.jpg' => 'Wooden Puzzle',
    'products/abstract-print.jpg' => 'Abstract Print'
];

// Create directories
$directories = [
    'assets/images/',
    'assets/images/categories/',
    'assets/images/products/'
];

foreach ($directories as $dir) {
    if (!file_exists($dir)) {
        mkdir($dir, 0777, true);
    }
}

echo "Placeholder images list created. You can now download the actual images.\n";
echo "Total images needed: " . count($images) . "\n";
?> 