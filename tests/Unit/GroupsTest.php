<?php

namespace SerwerSms\Tests\Unit;

use PHPUnit\Framework\TestCase;
use SerwerSms\SerwerSMS;
use SerwerSms\Exceptions\SmsException;

class GroupsTest extends TestCase
{
    protected SerwerSMS $serwersms;

    protected function setUp(): void
    {
        $this->serwersms = new SerwerSMS(SERWERSMS_USERNAME, SERWERSMS_PASSWORD, SERWERSMS_API_URL);
    }

    public function testAdd(): void
    {
        try {
            $r = $this->serwersms->groups->add('test');
        }
        catch (SmsException $e) {
            if ($e->getCode() === 28) {
                $this->markTestSkipped('API timeout.');
            }
            throw $e;
        }
        $this->assertObjectHasProperty('success', $r);
        $this->assertTrue($r->success);
    }

    public function testIndex(): void
    {
        try {
            $r = $this->serwersms->groups->index();
        }
        catch (SmsException $e) {
            if ($e->getCode() === 28) {
                $this->markTestSkipped('API timeout.');
            }
            throw $e;
        }
        $this->assertObjectHasProperty('items', $r);
    }

    public function testView(): void
    {
        try {
            $list = $this->serwersms->groups->index();
        }
        catch (SmsException $e) {
            if ($e->getCode() === 28) {
                $this->markTestSkipped('API timeout.');
            }
            throw $e;
        }
        if (empty($list->items)) {
            $this->markTestSkipped('No groups available.');
        }
        $r = $this->serwersms->groups->view($list->items[0]->id);
        $this->assertObjectHasProperty('id', $r);
    }

    public function testEdit(): void
    {
        try {
            $list = $this->serwersms->groups->index();
        }
        catch (SmsException $e) {
            if ($e->getCode() === 28) {
                $this->markTestSkipped('API timeout.');
            }
            throw $e;
        }
        if (empty($list->items)) {
            $this->markTestSkipped('No groups available.');
        }
        $r = $this->serwersms->groups->edit($list->items[0]->id, 'New name');
        $this->assertObjectHasProperty('success', $r);
        $this->assertTrue($r->success);
    }

    public function testDelete(): void
    {
        try {
            $list = $this->serwersms->groups->index();
        }
        catch (SmsException $e) {
            if ($e->getCode() === 28) {
                $this->markTestSkipped('API timeout.');
            }
            throw $e;
        }
        if (empty($list->items)) {
            $this->markTestSkipped('No groups available.');
        }
        $r = $this->serwersms->groups->delete($list->items[0]->id);
        $this->assertObjectHasProperty('success', $r);
        $this->assertTrue($r->success);
    }

    public function testCheck(): void
    {
        try {
            $r = $this->serwersms->groups->check('600700800');
        }
        catch (SmsException $e) {
            if ($e->getCode() === 28) {
                $this->markTestSkipped('API timeout.');
            }
            throw $e;
        }
        $this->assertObjectHasProperty('items', $r);
    }
}
