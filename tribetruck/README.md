# TribeTruck - Global Food Ordering Platform

A comprehensive, world-class food ordering system built with PHP and MySQL using MVC architecture.

## 🚀 Features

### Admin Portal
- **Store Registration**: Register new restaurants/food trucks
- **Store Management**: Approve/reject store applications
- **Global Settings**: Configure currencies, tax rates
- **Dashboard**: Monitor platform statistics

### Store Portal
- **Menu Management**: Add/edit food items with detailed information
  - Calorie counts
  - Dietary icons (Veg, Non-Veg, Chicken, Beef, Egg)
  - Spicy levels
  - Available hours
  - Pricing in local currency
- **Complementary Foods**: Set up upselling (e.g., burger → coke)
- **Order Management**: View and manage customer orders
- **QR Code Generation**: Generate QR codes for tables

### Customer Interface
- **QR Code Ordering**: Scan QR to order from smartphone
- **Mobile-First Design**: App-like experience on mobile
- **Token System**: Get order token numbers
- **Customization**: Add special instructions
- **Payment Options**: Tip, tax, service charge calculation

## 📁 Project Structure

```
tribetruck/
├── app/
│   ├── config/          # Configuration files
│   ├── controllers/     # MVC Controllers
│   ├── core/           # Core classes (Router, Model, Controller)
│   ├── helpers/        # Helper functions
│   ├── models/         # Database models
│   └── views/          # View templates
│       ├── admin/      # Admin portal views
│       ├── store/      # Store portal views
│       ├── customer/   # Customer ordering views
│       ├── layouts/    # Layout templates
│       └── errors/     # Error pages
├── database/           # SQL schema
├── public/
│   ├── assets/
│   │   ├── css/       # Stylesheets
│   │   ├── js/        # JavaScript files
│   │   └── images/    # Images
│   ├── uploads/       # User uploads
│   └── index.php      # Entry point
└── storage/           # Logs and cache
```

## 🛠️ Installation

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- mod_rewrite enabled (Apache)

### Setup Steps

1. **Clone the project**
   ```bash
   cd /workspace/tribetruck
   ```

2. **Create Database**
   ```sql
   CREATE DATABASE tribetruck CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

3. **Import Schema**
   ```bash
   mysql -u root -p tribetruck < database/schema.sql
   ```

4. **Configure Database**
   Edit `app/config/database.php`:
   ```php
   private $host = 'localhost';
   private $db_name = 'tribetruck';
   private $username = 'root';
   private $password = 'your_password';
   ```

5. **Set Permissions**
   ```bash
   chmod -R 755 public/uploads
   chmod -R 755 storage/logs
   ```

6. **Configure Web Server**
   
   **Apache (.htaccess)**:
   ```apache
   RewriteEngine On
   RewriteCond %{REQUEST_FILENAME} !-f
   RewriteCond %{REQUEST_FILENAME} !-d
   RewriteRule ^(.*)$ index.php?url=$1 [QSA,L]
   ```

   **Nginx**:
   ```nginx
   location /tribetruck/public {
       try_files $uri $uri/ /index.php?$query_string;
   }
   ```

7. **Access Application**
   - Admin Portal: `http://localhost/tribetruck/public/admin/login`
   - Default Admin: `admin` / `admin123`

## 🔐 Default Credentials

| Role | Username | Password |
|------|----------|----------|
| Admin | admin | admin123 |

⚠️ **Change default credentials immediately in production!**

## 🌍 Supported Currencies

- USD ($) - US Dollar
- EUR (€) - Euro
- GBP (£) - British Pound
- INR (₹) - Indian Rupee
- AUD (A$) - Australian Dollar
- CAD (C$) - Canadian Dollar
- JPY (¥) - Japanese Yen

## 📱 Responsive Design

- **Desktop**: Full-featured interface
- **Tablet**: Optimized touch controls
- **Mobile**: App-like experience with PWA support

## 🔒 Security Features

- Password hashing with bcrypt
- SQL injection prevention (prepared statements)
- XSS protection (htmlspecialchars)
- CSRF protection ready
- Session security headers
- Activity logging

## 📊 Database Tables

1. `global_settings` - Platform-wide settings
2. `currencies` - Supported currencies
3. `admins` - Admin users
4. `stores` - Restaurant/food truck stores
5. `store_users` - Store staff accounts
6. `food_categories` - Menu categories
7. `food_items` - Menu items
8. `complementary_foods` - Upsell relationships
9. `customer_orders` - Customer orders
10. `order_items` - Order line items
11. `customer_sessions` - Guest sessions
12. `activity_logs` - Audit trail

## 🎯 Key Features Implementation

### Dynamic URLs
- Clean, SEO-friendly URLs
- Custom router with regex support
- Named parameters in routes

### Token System
- Unique order tokens (8 characters)
- Session tokens for guest users
- QR code deep linking

### Complementary Foods
- Configurable upselling
- Optional discounts
- Mandatory add-ons support

### Multi-Currency
- Store-level currency selection
- Automatic formatting
- Exchange rate support

### Tax & Tips
- Global and store-level tax rates
- Service charges
- Customizable tip suggestions

## 🚧 Next Steps for Development

1. **Store Controller** - Complete store dashboard
2. **Menu Management** - CRUD for food items
3. **Order Processing** - Real-time order updates
4. **Customer Ordering** - QR-based ordering flow
5. **Payment Integration** - Gateway integration
6. **Analytics** - Sales reports and insights
7. **PWA** - Progressive Web App features
8. **WebSocket** - Real-time kitchen display

## 📝 License

Proprietary - TribeTruck Platform

## 👥 Support

For issues and questions, please contact the development team.

---

**Built with ❤️ using PHP & MySQL**
