# EtsyClone - E-commerce Marketplace

A fully functional e-commerce marketplace inspired by Etsy, built with PHP, JavaScript, and CSS. This application allows users to buy and sell handmade, vintage, and digital products.

## Features

### ✅ Homepage & Authentication
- **Responsive Homepage**: Beautiful homepage showcasing featured and trending products
- **User Authentication**: Secure signup/login system with password hashing
- **Profile Management**: User profiles with seller/buyer roles

### ✅ Product Management
- **Product Listings**: Sellers can add, edit, and delete products
- **Image Upload**: Product image management with validation
- **Inventory Management**: Stock tracking and status management
- **Categories**: Organized product categories (Handmade, Jewelry, Home Decor, etc.)

### ✅ Search & Filtering
- **Advanced Search**: Search products by name or description
- **Category Filters**: Filter by product categories
- **Price Range**: Filter by price range
- **Sorting Options**: Sort by price, newest, rating, or relevance

### ✅ Shopping Cart & Checkout
- **Shopping Cart**: Add, remove, and update quantities
- **Cart Persistence**: Cart items saved in database
- **Checkout Process**: Complete checkout with dummy payment
- **Order Management**: Order tracking and status updates

### ✅ Additional Features
- **Wishlist**: Save favorite products
- **Product Reviews**: Rating and review system
- **Responsive Design**: Mobile-friendly interface
- **Real-time Updates**: AJAX-powered interactions
- **Deals Timer**: Countdown timer for special offers

## Technology Stack

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **Styling**: Custom CSS with responsive design
- **Icons**: Font Awesome 6.0
- **Fonts**: Inter (Google Fonts)

## Installation

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx)
- Composer (optional, for dependency management)

### Setup Instructions

1. **Clone the Repository**
   ```bash
   git clone https://github.com/yourusername/etsyclone.git
   cd etsyclone
   ```

2. **Database Setup**
   - Create a new MySQL database named `etsyclone`
   - Import the database schema:
   ```bash
   mysql -u your_username -p etsyclone < database/schema.sql
   ```

3. **Configuration**
   - Edit `config/database.php` with your database credentials:
   ```php
   $host = 'localhost';
   $dbname = 'etsyclone';
   $username = 'your_username';
   $password = 'your_password';
   ```

4. **File Permissions**
   - Ensure the `assets/images/products/` directory is writable:
   ```bash
   chmod 755 assets/images/products/
   ```

5. **Web Server Configuration**
   - Point your web server to the project directory
   - Ensure PHP has write permissions for image uploads

### Default Login Credentials

The database comes with sample users:

- **Admin User**:
  - Email: `admin@etsyclone.com`
  - Password: `password`

- **Sample Seller**:
  - Email: `seller1@example.com`
  - Password: `password`

- **Sample Buyer**:
  - Email: `buyer1@example.com`
  - Password: `password`

## Project Structure

```
etsyclone/
├── assets/
│   ├── css/
│   │   └── style.css
│   ├── js/
│   │   ├── main.js
│   │   └── cart.js
│   └── images/
│       ├── products/
│       └── categories/
├── config/
│   └── database.php
├── includes/
│   └── functions.php
├── ajax/
│   ├── add_to_cart.php
│   ├── update_cart.php
│   └── remove_from_cart.php
├── database/
│   └── schema.sql
├── index.php
├── login.php
├── register.php
├── cart.php
├── search.php
└── README.md
```

## Usage

### For Buyers
1. **Browse Products**: Visit the homepage to see featured products
2. **Search & Filter**: Use the search bar and filters to find specific items
3. **Add to Cart**: Click "Add to Cart" on any product
4. **Manage Cart**: View cart, update quantities, or remove items
5. **Checkout**: Complete the purchase process

### For Sellers
1. **Register**: Create an account and select "I want to sell items"
2. **Add Products**: Upload product images and details
3. **Manage Inventory**: Update stock quantities and product status
4. **Track Orders**: Monitor incoming orders and update status

## Features in Detail

### Homepage Sections
- **Hero Section**: Main promotional banner
- **Featured Interests**: Curated product collections
- **Summer 2025**: Seasonal product highlights
- **Birthday Gifts**: Gift-specific product categories
- **Most Loved Categories**: Popular product categories
- **Today's Big Deals**: Discounted products with countdown timer
- **Back to School**: Educational product section
- **Save Now**: Additional promotional offers

### Search & Filtering
- **Text Search**: Search by product name or description
- **Category Filter**: Filter by product categories
- **Price Range**: Set minimum and maximum price
- **Sorting**: Sort by relevance, price, newest, or rating

### Shopping Cart
- **Add Items**: Add products to cart with quantity selection
- **Update Quantities**: Increase/decrease item quantities
- **Remove Items**: Remove items from cart
- **Cart Summary**: View subtotal, shipping, tax, and total
- **Checkout**: Proceed to payment and order completion

### User Authentication
- **Registration**: Create new accounts with validation
- **Login**: Secure login with password verification
- **Profile Management**: Update user information
- **Role-based Access**: Different features for buyers and sellers

## Customization

### Styling
- Modify `assets/css/style.css` to change the appearance
- Update color schemes, fonts, and layout
- Add custom animations and transitions

### Functionality
- Extend `includes/functions.php` with additional features
- Add new AJAX handlers in the `ajax/` directory
- Modify database schema for new features

### Content
- Update product categories in the database
- Add new homepage sections
- Customize promotional content

## Security Features

- **Password Hashing**: Secure password storage using PHP's password_hash()
- **SQL Injection Prevention**: Prepared statements for all database queries
- **XSS Protection**: Input sanitization and output escaping
- **CSRF Protection**: Form tokens for sensitive operations
- **File Upload Security**: Image validation and secure storage

## Performance Optimization

- **Database Indexing**: Optimized database queries with proper indexes
- **Image Optimization**: Responsive images with lazy loading
- **Caching**: Browser caching for static assets
- **Minification**: Compressed CSS and JavaScript files

## Browser Support

- Chrome 80+
- Firefox 75+
- Safari 13+
- Edge 80+

## Mobile Responsiveness

The application is fully responsive and optimized for:
- Desktop (1200px+)
- Tablet (768px - 1199px)
- Mobile (320px - 767px)

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## License

This project is licensed under the MIT License - see the LICENSE file for details.

## Support

For support and questions:
- Create an issue on GitHub
- Contact: support@etsyclone.com

## Changelog

### Version 1.0.0
- Initial release
- Complete e-commerce functionality
- Responsive design
- User authentication
- Product management
- Shopping cart
- Search and filtering

## Acknowledgments

- Inspired by Etsy's design and functionality
- Font Awesome for icons
- Google Fonts for typography
- Inter font family for modern design

---

**Note**: This is a demonstration project. For production use, implement additional security measures, error handling, and performance optimizations. 