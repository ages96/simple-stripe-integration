<?php
require __DIR__ . '/../vendor/autoload.php';
use App\Config;

Config::load();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Stripe Demo — Dashboard</title>
  <style>
    body { font-family: Arial, sans-serif; padding: 40px; background:#f7f9fc; }
    .card { background:white; border-radius:8px; padding:20px; box-shadow:0 4px 12px rgba(0,0,0,0.06); max-width:640px; margin:20px auto; }
    h1{ margin-top:0 }
    .actions { display:flex; gap:12px; margin-top:18px; }
    .btn {
      display:inline-block; padding:12px 18px; border-radius:6px; text-decoration:none;
      background:#635bff; color:white; font-weight:600; border:0;
    }
    .btn.alt { background:#6c757d; }
    .note { margin-top:12px; color:#666; font-size:0.95rem; }
  </style>
</head>
<body>
  <div class="card">
    <h1>Stripe SDK Demo</h1>
    <p>Use these quick actions to demo the PHP SDK functionality for your proposal.</p>

    <div class="actions">
      <!-- Create customer (POST via small form to avoid sensitive GET id) -->
      <form action="/create-customer.php" method="post" style="display:inline">
        <input type="hidden" name="email" value="customer+<?php echo time(); ?>@example.com">
        <input type="hidden" name="name" value="Demo User">
        <button class="btn" type="submit">Create Customer</button>
      </form>

      <!-- Start OAuth (Connect) -->
      <a class="btn" href="/stripe-oauth.php">Start OAuth (Connect)</a>
    </div>

    <p class="note">Tip: Keep Stripe in <strong>Test mode</strong> while developing. Use the "Create Customer" button repeatedly to generate new test customers. OAuth flow requires a Connect platform client ID.</p>
  </div>
</body>
</html>
