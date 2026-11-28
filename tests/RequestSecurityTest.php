<?php

use Iamport\RestClient\Request\Payment;
use PHPUnit\Framework\TestCase;

class RequestSecurityTest extends TestCase
{
    public function testPaymentPathSegments()
    {
        $this->assertSame('/payments/a%2Fb%20%3F%23%25/balance', Payment::balance('a/b ?#%')->path());
        $this->assertSame('/payments/find/order', Payment::withMerchantUid('order')->path());
    }

    /** @dataProvider invalidIds */
    public function testInvalidRequiredSegment($id)
    {
        $this->expectException(InvalidArgumentException::class);
        Payment::withImpUid($id)->path();
    }

    public function invalidIds()
    {
        return [[''], ['.'], ['..']];
    }
}
