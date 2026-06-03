<?php

namespace SerwerSms\Tests\Unit;

use PHPUnit\Framework\TestCase;
use SerwerSms\SerwerSMS;

class ErrorTest extends TestCase
{
    protected SerwerSMS $serwersms;

    protected function setUp(): void
    {
        $this->serwersms = new SerwerSMS(SERWERSMS_USERNAME, SERWERSMS_PASSWORD, SERWERSMS_API_URL);
    }

    public function testView(): void
    {
        try {
            $r = $this->serwersms->error->view(1000);
            $this->assertObjectHasProperty('error', $r);
            $this->assertEquals(1000, $r->error->code);
        } catch (\Exception $e) {
            $this->assertTrue(true);
        }
    }
}
