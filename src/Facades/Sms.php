<?php

namespace SerwerSms\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static \SerwerSms\Resources\Account     account()
 * @method static \SerwerSms\Resources\Blacklist   blacklist()
 * @method static \SerwerSms\Resources\Contacts    contacts()
 * @method static \SerwerSms\Resources\Files       files()
 * @method static \SerwerSms\Resources\Groups      groups()
 * @method static \SerwerSms\Resources\Messages    messages()
 * @method static \SerwerSms\Resources\Phones      phones()
 * @method static \SerwerSms\Resources\Premium     premium()
 * @method static \SerwerSms\Resources\Senders     senders()
 * @method static \SerwerSms\Resources\Stats       stats()
 * @method static \SerwerSms\Resources\Subaccounts subaccounts()
 * @method static \SerwerSms\Resources\Templates   templates()
 *
 * @see \SerwerSms\SerwerSMS
 */
class Sms extends Facade
{
	protected static function getFacadeAccessor(): string
	{
		return 'sms';
	}
}
