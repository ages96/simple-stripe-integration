<?php
require __DIR__ . '/../vendor/autoload.php';

use App\Config;
use App\OAuthService;

Config::load();
$oauthService = new OAuthService();

// If there's no code param, redirect to Stripe connect authorize URL
if (!isset($_GET['code']) && !isset($_GET['error'])) {
    header('Location: ' . $oauthService->getAuthorizationUrl());
    exit;
}

// If user returned with an error
if (isset($_GET['error'])) {
    $desc = $_GET['error_description'] ?? 'Authorization error';
    echo "<h2>OAuth Error</h2><p>" . htmlspecialchars($desc) . "</p><p><a href='/'>Back</a></p>";
    exit;
}

// Exchange the code for a token
if (isset($_GET['code'])) {
    try {
        $result = $oauthService->exchangeCodeForToken($_GET['code']);
    } catch (\Exception $e) {
        echo "<h2>Token Exchange Error</h2><p>" . htmlspecialchars($e->getMessage()) . "</p><p><a href='/'>Back</a></p>";
        exit;
    }

    // Example values: stripe_user_id (connected account id), access_token (if available)
    $connectedAccount = $result->stripe_user_id ?? ($result->stripe_account ?? 'unknown');
    ?>
    <!doctype html>
    <html>
    <head><meta charset="utf-8"><title>Connected</title></head>
    <body style="font-family:Arial;padding:24px">
      <h2>Connected Account</h2>
      <p><strong>Connected account id:</strong> <?php echo htmlspecialchars($connectedAccount); ?></p>
      <pre><?php echo htmlspecialchars(json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)); ?></pre>
      <p><a href="/">Back to dashboard</a></p>
    </body>
    </html>
    <?php
    exit;
}
