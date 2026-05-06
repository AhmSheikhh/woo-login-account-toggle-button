# WooCommerce Login & My Account Toggle Button

This lightweight plugin provides a simple shortcode to add a dynamic "Login" or "My Account" button anywhere on your WordPress site—perfect for headers, menus, or custom Elementor sections.

## How it Works
The button automatically detects if a user is logged in:
- **Logged Out:** Displays "Login" and links to the WooCommerce My Account page.
- **Logged In:** Displays "My Account" and links to the user's dashboard.

## Installation
1. Download the `woo-login-account-toggle-button.php` file.
2. Upload it to your `/wp-content/plugins/` directory.
3. Activate the plugin through the 'Plugins' menu in WordPress.

## Usage
Simply use the following shortcode:
`[woo_account_btn]`

### Customization
You can customize the button text and CSS class directly in the shortcode:
`[woo_account_btn login_text="Sign In" account_text="Go to Profile" class="my-custom-btn"]`

## Styling
The button comes with a default professional style (matching the Manrope font family), but you can easily override it using the `.wc-nav-button` class in your theme's CSS.
