# Stripe PHP SDK Example

This project demonstrates how to integrate the [Stripe PHP SDK](https://github.com/stripe/stripe-php) for:
- Create Customer via Stripe API
- Implementing Stripe Connect OAuth for onboarding accounts
- Receiving and processing Stripe webhooks

---

## Configuration

Before running, set up the following:

1. **Install Dependencies**
```bash
composer install
```

2. **Create a .env File and Add Your Stripe Keys**

```env
STRIPE_SECRET_KEY=sk_test_...
STRIPE_PUBLISHABLE_KEY=pk_test_...
STRIPE_CLIENT_ID=ca_...
STRIPE_REDIRECT_URI=http://localhost/stripe-oauth.php
STRIPE_WEBHOOK_SECRET=whsec_...
```

3. **Stripe Dashboard Setup**

- Get your Secret key and Publishable key from  
  Developers → API keys.

- Get your Client ID from  
  Settings → Connect settings → Client ID (only if you’re using Stripe Connect).

- Set your webhook endpoint in  
  Developers → Webhooks to point to your public webhook URL.

4. **Run a Local PHP Server**

```bash
php -S localhost:8000 -t public
```

5. **Expose Localhost to the Internet Using ngrok**

Install ngrok and run:

```bash
ngrok http 8000
```

This will give you a public URL like https://abcd1234.ngrok.io

6. **Configure Stripe Webhook Endpoint**

Set your webhook endpoint in Stripe Dashboard → Developers → Webhooks to:  
`https://abcd1234.ngrok.io/stripe-webhook.php`


## How to Use

- Visit `/` → shows payment form or OAuth link.

- **OAuth Flow:**  
  User clicks "Connect with Stripe" → Redirected to Stripe authorization page → Redirect back to `stripe-oauth.php` → Token exchange stored/used for API calls.

- **Webhooks:**  
  Stripe sends events → handled in `WebhookHandler.php`.

---

## Running Tests
```bash
./vendor/bin/phpunit tests
```
---

## Notes
- Keep `.env` out of version control.
- Use Stripe test mode for development.
- Do not commit API keys to GitHub.
---

## Extra Configuration Needed Besides This Code

- Stripe Account (test mode is fine — no need for full business verification if you just want to test)
- Webhook Secret from Stripe CLI or dashboard
- PHP 8.x with openssl & curl extensions enabled
- SSL for live mode (Stripe requires HTTPS for webhooks in production)
- Ngrok or Stripe CLI for local webhook testing
