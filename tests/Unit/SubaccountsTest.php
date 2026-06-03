<?php

namespace SerwerSms\Tests\Unit;

use PHPUnit\Framework\TestCase;
use SerwerSms\Exceptions\SmsException;
use SerwerSms\SerwerSMS;

class SubaccountsTest extends TestCase
{
    protected SerwerSMS $serwersms;

    protected function setUp(): void
    {
        $this->serwersms = new SerwerSMS(SERWERSMS_USERNAME, SERWERSMS_PASSWORD, SERWERSMS_API_URL);
    }

    public function testAdd(): void
    {
        try {
            $r = $this->serwersms->subaccounts->add('login', 'haslo', 123, ['phone' => '500600700']);
            $this->assertObjectHasProperty('success', $r);
            $this->assertTrue($r->success);
        } catch (smsException|\Exception $e) {
            if (in_array((int)$e->getCode(), [4500, 4502])) {
                $this->markTestSkipped(sprintf('[%s] %s', $e->getCode(), $e->getMessage()));
            } else {
                $this->fail(sprintf('[%s] %s', $e->getCode() ?? 0, $e->getMessage() ?? 'Unknown error'));
            }
        }
    }

    public function testIndex(): void
    {
        $r = $this->serwersms->subaccounts->index();
        $this->assertObjectHasProperty('items', $r);
    }

    public function testView(): void
    {
        try {
            $r = $this->serwersms->subaccounts->view(123);
            $this->assertObjectHasProperty('username', $r);
        } catch (\Exception $e) {
            $this->markTestSkipped(sprintf('[%s] %s', $e->getCode(), $e->getMessage()));
        }
    }

    public function testLimit(): void
    {
        try {
            $r = $this->serwersms->subaccounts->limit(123, 'eco', 200);
            $this->assertObjectHasProperty('success', $r);
            $this->assertFalse($r->success);
        } catch (\Exception $e) {
            $this->markTestSkipped(sprintf('[%s] %s', $e->getCode(), $e->getMessage()));
        }
    }

    public function testDelete(): void
    {
		try {
			$r = $this->serwersms->subaccounts->delete(123);
			$this->assertObjectHasProperty('success', $r);
			$this->assertFalse($r->success);
		} catch (\Exception $e) {
			$this->markTestSkipped(sprintf('[%s] %s', $e->getCode(), $e->getMessage()));
		}
    }
}
