<?php
use PHPUnit\Framework\TestCase;
use App\OAuthService;

final class OAuthServiceTest extends TestCase {
    public function testGetAuthorizationUrl() {
        $_ENV['STRIPE_CLIENT_ID'] = 'ca_test';
        $_ENV['APP_URL'] = 'http://localhost';

        $service = new OAuthService();
        $url = $service->getAuthorizationUrl();

        $this->assertStringContainsString('ca_test', $url);
    }
}
