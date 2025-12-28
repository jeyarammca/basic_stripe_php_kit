# Basic Stripe PHP Kit 💳

A simple, lightweight, and professional Stripe integration starter kit for Core PHP. Ready to use in minutes.

## 🎯 Features
- **Stripe Checkout**: Integrated one-time payment flow.
- **Modern UI**: Clean, responsive design using Inter font and modern HSL colors.
- **Secure**: Sensitive keys managed via `.env` file.
- **Zero Frameworks**: Pure PHP for maximum speed and simplicity.
- **Multi-Currency Support**: Easy toggle between INR/USD/EUR etc. in config.

## 📁 File Structure
- `config.php`: Central settings and Stripe initialization.
- `.env`: Environment variables (API Keys, URLs).
- `checkout.php`: Premium product landing page.
- `create-payment.php`: Backend logic to start Stripe sessions.
- `success.php`: Thank you page after payment.
- `cancel.php`: Cancellation page.
- `vendor/`: Composer dependencies.

## 🚀 Getting Started

1.  **Clone the directory** to your PHP server (XAMPP/WAMP/etc).
2.  **Install dependencies** (if not already done):
    ```bash
    composer install
    ```
3.  **Configure Environment**:
    - Rename `.env.example` to `.env`.
    - Add your **Stripe Publishable Key** and **Secret Key**.
    - Set your `BASE_URL` (e.g., `http://localhost/basic_stripe_php_kit`).
4.  **Run**:
    - Navigate to `http://localhost/basic_stripe_php_kit/checkout.php` in your browser.

## 🔧 Configuration
You can easily change the product name, price, and currency in the `.env` file:
```env
PRODUCT_NAME="My Awesome Product"
PRODUCT_PRICE=29.99
PRODUCT_CURRENCY=usd
```

## 🧑‍💻 Author
Created with ❤️ by **Jeyaram.A** (jeyaramdevops@gmail.com)
