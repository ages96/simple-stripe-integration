<?php
require __DIR__ . '/../vendor/autoload.php';

use App\Config;
use App\StripeService;

Config::load();

// Basic input validation (in demo we accept POST only)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo "Method Not Allowed";
    exit;
}

$email = $_POST['email'] ?? 'customer@example.com';
$name  = $_POST['name'] ?? 'Demo User';

$stripeService = new StripeService();
try {
    $customer = $stripeService->createCustomer($email, $name);
} catch (\Exception $e) {
    http_response_code(500);
    echo "Error creating customer: " . htmlspecialchars($e->getMessage());
    exit;
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Customer Created</title>
  <style>
    body{ font-family: Arial, sans-serif; padding:24px; background:#f7f9fc }
    .card{ background:white; padding:18px; border-radius:8px; max-width:720px; margin:auto; box-shadow:0 6px 18px rgba(0,0,0,0.06) }
    pre{ background:#f2f4f7; padding:12px; border-radius:6px; overflow:auto }
    a.btn{ display:inline-block; margin-top:12px; padding:10px 14px; background:#635bff; color:white; border-radius:6px; text-decoration:none }
  </style>
</head>
<body>
  <div class="card">
    <h2>Customer Created</h2>
    <p><strong>ID:</strong> <?php echo htmlspecialchars($customer->id); ?></p>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($customer->email); ?></p>

    <h3>Raw Response</h3>
    <pre><?php echo htmlspecialchars(json_encode($customer, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)); ?></pre>

    <p><a class="btn" href="/">← Back to dashboard</a></p>
  </div>
</body>
</html>
