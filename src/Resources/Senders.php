<?php

namespace SerwerSms\Resources;

use SerwerSms\ApiClient;

class Senders
{
    public function __construct(protected ApiClient $client)
    {
    }

    /**
     * Creating new Sender name
     */
    public function add(string $name): object
    {
        return $this->client->post('senders/add', ['name' => $name]);
    }

    /**
     * Senders list
     *
     * @param array<string, mixed> $params predefined, sort, order
     */
    public function index(array $params = []): object
    {
        return $this->client->post('senders/index', $params);
    }
}
