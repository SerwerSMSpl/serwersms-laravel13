<?php

namespace SerwerSms\Tests\Unit;

use PHPUnit\Framework\TestCase;
use SerwerSms\Exceptions\SmsException;
use SerwerSms\SerwerSMS;

class SendersTest extends TestCase
{
    protected SerwerSMS $serwersms;

    protected function setUp(): void
    {
        $this->serwersms = new SerwerSMS(SERWERSMS_USERNAME, SERWERSMS_PASSWORD, SERWERSMS_API_URL);
    }

    public function testIndex(): void
    {
        $r = $this->serwersms->senders->index(['personalized' => true]);
        $this->assertObjectHasProperty('items', $r);
    }

    public function testAdd(): void
    {
        try {
            $r = $this->serwersms->senders->index(['personalized' => true]);
            $this->assertObjectHasProperty('items', $r);
        } catch (smsException|\Exception $e) {
            $this->fail(sprintf('[%s] %s', $e->getCode() ?? 0, $e->getMessage() ?? 'Unknown error'));
        }

        $filtered = array_values(array_filter($r->items, fn($item) => $item->name === 'NewSender'));
        if (count($filtered) > 0) {
            $this->markTestSkipped('Sender \'NewSender\' already exists.');
        }

        try {
            $r = $this->serwersms->senders->add('NewSender');
            $this->assertObjectHasProperty('success', $r);
            $this->assertTrue($r->success);
        } catch (smsException|\Exception $e) {
            if (in_array((int)$e->getCode(), [4407])) {
                $this->markTestSkipped(sprintf('[%s] %s', $e->getCode(), $e->getMessage()));
            } else {
                $this->fail(sprintf('[%s] %s', $e->getCode() ?? 0, $e->getMessage() ?? 'Unknown error'));
            }
        }
    }
}
