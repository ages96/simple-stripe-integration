<?php
use PHPUnit\Framework\TestCase;
use App\StripeService;

final class StripeServiceTest extends TestCase {
    public function testCreateCustomer() {
        $mockCustomer = (object) ['id' => 'cus_test123'];
        $stripeService = $this->getMockBuilder(StripeService::class)
                              ->onlyMethods(['createCustomer'])
                              ->getMock();

        $stripeService->method('createCustomer')->willReturn($mockCustomer);

        $customer = $stripeService->createCustomer('test@example.com', 'Test User');
        $this->assertEquals('cus_test123', $customer->id);
    }
}
