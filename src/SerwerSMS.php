<?php

namespace SerwerSms;

use SerwerSms\Resources\Account;
use SerwerSms\Resources\Blacklist;
use SerwerSms\Resources\Contacts;
use SerwerSms\Resources\Error;
use SerwerSms\Resources\Files;
use SerwerSms\Resources\Groups;
use SerwerSms\Resources\Messages;
use SerwerSms\Resources\Phones;
use SerwerSms\Resources\Premium;
use SerwerSms\Resources\Senders;
use SerwerSms\Resources\Stats;
use SerwerSms\Resources\Subaccounts;
use SerwerSms\Resources\Templates;

class SerwerSMS
{
	protected ApiClient $client;

	private ?Account     $accountResource     = null;
	private ?Blacklist   $blacklistResource   = null;
	private ?Contacts    $contactsResource    = null;
	private ?Error       $errorResource       = null;
	private ?Files       $filesResource       = null;
	private ?Groups      $groupsResource      = null;
	private ?Messages    $messagesResource    = null;
	private ?Phones      $phonesResource      = null;
	private ?Premium     $premiumResource     = null;
	private ?Senders     $sendersResource     = null;
	private ?Stats       $statsResource       = null;
	private ?Subaccounts $subaccountsResource = null;
	private ?Templates   $templatesResource   = null;

	public function __construct(
		string $username,
		string $password,
		string $apiUrl = 'https://api2.serwersms.pl/',
		string $format = 'json',
		bool $sslVerify = true,
		int $timeout = 30
	) {
		$this->client = new ApiClient($username, $password, $apiUrl, $format, $sslVerify, $timeout);
	}

	public function account(): Account         { return $this->accountResource     ??= new Account($this->client); }
	public function blacklist(): Blacklist      { return $this->blacklistResource   ??= new Blacklist($this->client); }
	public function contacts(): Contacts       { return $this->contactsResource    ??= new Contacts($this->client); }
	public function error(): Error             { return $this->errorResource       ??= new Error($this->client); }
	public function files(): Files             { return $this->filesResource       ??= new Files($this->client); }
	public function groups(): Groups           { return $this->groupsResource      ??= new Groups($this->client); }
	public function messages(): Messages       { return $this->messagesResource    ??= new Messages($this->client); }
	public function phones(): Phones           { return $this->phonesResource      ??= new Phones($this->client); }
	public function premium(): Premium         { return $this->premiumResource     ??= new Premium($this->client); }
	public function senders(): Senders         { return $this->sendersResource     ??= new Senders($this->client); }
	public function stats(): Stats             { return $this->statsResource       ??= new Stats($this->client); }
	public function subaccounts(): Subaccounts { return $this->subaccountsResource ??= new Subaccounts($this->client); }
	public function templates(): Templates     { return $this->templatesResource   ??= new Templates($this->client); }

	public function __get(string $name): mixed
	{
		return match ($name) {
			'account'     => $this->account(),
			'blacklist'   => $this->blacklist(),
			'contacts'    => $this->contacts(),
			'error'       => $this->error(),
			'files'       => $this->files(),
			'groups'      => $this->groups(),
			'messages'    => $this->messages(),
			'phones'      => $this->phones(),
			'premium'     => $this->premium(),
			'senders'     => $this->senders(),
			'stats'       => $this->stats(),
			'subaccounts' => $this->subaccounts(),
			'templates'   => $this->templates(),
			default       => throw new \InvalidArgumentException("Unknown SerwerSMS resource: [{$name}]"),
		};
	}
}
