<?php
require __DIR__ . '/../vendor/autoload.php';

use App\Config;
use App\WebhookHandler;

Config::load();

$logDir = __DIR__ . '/log';
if (!is_dir($logDir)) {
    mkdir($logDir, 0777, true);
}

function writeLog($message) {
    global $logDir;

    // Ensure directory exists
    if (!is_dir($logDir)) {
        mkdir($logDir, 0777, true);
    }

    $filePath = $logDir . '/webhook_' . date('Y-m-d') . '.log';
    $timestamp = date('[Y-m-d H:i:s] ');

    // Ensure file exists before appending
    if (!file_exists($filePath)) {
        touch($filePath);
        chmod($filePath, 0666); // Optional: set permissions
    }

    file_put_contents($filePath, $timestamp . $message . PHP_EOL, FILE_APPEND);
}

$payload = @file_get_contents('php://input');
$sigHeader = $_SERVER['HTTP_STRIPE_SIGNATURE'] ?? '';

$handler = new WebhookHandler();
$event = null;

try {
    $event = $handler->handle($payload, $sigHeader);
} catch (\Exception $e) {
    http_response_code(400);
    writeLog("Webhook validation failed: " . $e->getMessage());
    echo "Invalid webhook";
    exit;
}

// Basic sample handling
if ($event->type === 'payment_intent.succeeded') {
    $pi = $event->data->object;
    writeLog("PaymentIntent succeeded: " . ($pi->id ?? 'unknown'));
}

http_response_code(200);
echo "OK";
