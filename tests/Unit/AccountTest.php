<?php

namespace SerwerSms\Tests\Unit;

use PHPUnit\Framework\TestCase;
use SerwerSms\SerwerSMS;

class AccountTest extends TestCase
{
    protected SerwerSMS $serwersms;

    protected function setUp(): void
    {
        $this->serwersms = new SerwerSMS(SERWERSMS_USERNAME, SERWERSMS_PASSWORD, SERWERSMS_API_URL);
    }

    public function testLimits(): void
    {
        $r = $this->serwersms->account->limits();
        $this->assertObjectHasProperty('items', $r);
        $this->assertNotEmpty($r->items);
        $this->assertObjectHasProperty('type', $r->items[0]);
        $this->assertEquals('eco', $r->items[0]->type);
    }
}
