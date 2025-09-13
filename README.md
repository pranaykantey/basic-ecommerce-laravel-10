# Laravel Ecommerce

A basic ecommerce application built with Laravel 10, featuring product management, shopping cart, orders, coupons, shipping addresses, and admin panel.

## Features

- User authentication (login, register, reset password)
- Product catalog with categories
- Shopping cart functionality
- Order management with COD payment
- Coupon system (percentage/fixed discounts)
- Shipping address management
- Wishlist for users
- Admin panel for managing products, categories, orders, and coupons
- Search functionality for products
- Responsive design with Bootstrap

## Installation

1. Clone the repository:
   ```bash
   git clone https://github.com/yourusername/laravel-ecommerce.git
   cd laravel-ecommerce
   ```

2. Install PHP dependencies:
   ```bash
   composer install
   ```

3. Install Node.js dependencies:
   ```bash
   npm install
   ```

4. Copy the environment file and configure:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. Configure your database in `.env` file.

6. Run migrations:
   ```bash
   php artisan migrate
   ```

7. Seed the database (optional):
   ```bash
   php artisan db:seed
   ```

8. Build assets:
   ```bash
   npm run build
   ```

9. Start the development server:
   ```bash
   php artisan serve
   ```

## Usage

- Register/Login as a user to browse products, add to cart, place orders.
- Use admin account to manage the store (products, categories, orders, coupons).
- Apply coupons during checkout.
- Manage shipping addresses for orders.

## Technologies Used

- Laravel 10
- MySQL
- Bootstrap 5
- Tailwind CSS (for some components)
- Vite for asset compilation

## Contributing

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.
