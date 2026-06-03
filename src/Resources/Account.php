<?php

namespace SerwerSms\Resources;

use SerwerSms\ApiClient;

class Account
{
    public function __construct(protected ApiClient $client)
    {
    }

    /**
     * Return limits SMS
     *
     * @param array<string, mixed> $params show_type
     */
    public function limits(array $params = []): object
    {
        return $this->client->post('account/limits', $params);
    }
}
