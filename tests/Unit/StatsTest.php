<?php

namespace SerwerSms\Tests\Unit;

use PHPUnit\Framework\TestCase;
use SerwerSms\SerwerSMS;

class StatsTest extends TestCase
{
    protected SerwerSMS $serwersms;

    protected function setUp(): void
    {
        $this->serwersms = new SerwerSMS(SERWERSMS_USERNAME, SERWERSMS_PASSWORD, SERWERSMS_API_URL);
    }

    public function testIndex(): void
    {
        $r = $this->serwersms->stats->index();
        $this->assertObjectHasProperty('items', $r);
    }
}
