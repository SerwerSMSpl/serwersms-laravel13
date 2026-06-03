<?php

namespace SerwerSms\Resources;

use SerwerSms\ApiClient;

class Phones
{
    public function __construct(protected ApiClient $client)
    {
    }

    /**
     * Checking phone in HLR
     */
    public function check(string $phone, ?string $id = null): object
    {
        return $this->client->post('phones/check', [
            'phone' => $phone,
            'id'    => $id,
        ]);
    }

    /**
     * Validating phone number
     */
    public function test(string $phone): object
    {
        return $this->client->post('phones/test', ['phone' => $phone]);
    }
}
