<?php

namespace SerwerSms\Tests\Unit;

use PHPUnit\Framework\TestCase;
use SerwerSms\SerwerSMS;

class PhonesTest extends TestCase
{
    protected SerwerSMS $serwersms;

    protected function setUp(): void
    {
        $this->serwersms = new SerwerSMS(SERWERSMS_USERNAME, SERWERSMS_PASSWORD, SERWERSMS_API_URL);
    }

    public function testCheck(): void
    {
        $r = $this->serwersms->phones->check('500600700');
        $this->assertObjectHasProperty('phone', $r);
    }

    public function testTest(): void
    {
        $r = $this->serwersms->phones->test('500600700');
        $this->assertObjectHasProperty('correct', $r);
        $this->assertTrue($r->correct);
    }
}
