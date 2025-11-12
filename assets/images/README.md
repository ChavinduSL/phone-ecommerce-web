# Images Directory

This directory should contain the following image files:

## Hero Images
- `hero1.png` - First hero slide image
- `hero2.png` - Second hero slide image

## Product Images
- `iphone1.png` - iPhone 15 Pro
- `iphone2.png` - iPhone 14
- `iphone3.png` - iPhone 13
- `samsung1.png` - Samsung Galaxy S24 Ultra
- `samsung2.png` - Samsung Galaxy S23
- `samsung3.png` - Samsung Galaxy A54
- `honor1.png` - Honor Magic 5 Pro
- `honor2.png` - Honor 90

## Note
Currently, the website uses emoji placeholders (📱) for product images. To use actual images:

1. Place your image files in this directory
2. Update the product records in the database to match the image filenames
3. Update the PHP code to display actual images instead of emojis

Example code change in product display:
```php
// Instead of:
<div class="product-image">📱</div>

// Use:
<img src="../assets/images/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-image">
```

