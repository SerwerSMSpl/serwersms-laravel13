<?php

namespace SerwerSms\Resources;

use SerwerSms\ApiClient;

class Blacklist
{
    public function __construct(protected ApiClient $client)
    {
    }

    /**
     * Add a phone number to the blacklist.
     */
    public function add(string $phone): object
    {
        return $this->client->post('blacklist/add', ['phone' => $phone]);
    }

    /**
     * List blacklisted phone numbers.
     *
     * @param array<string, mixed> $params page, limit
     */
    public function index(?string $phone = null, array $params = []): object
    {
        return $this->client->post('blacklist/index', array_merge($params, [
            'phone' => $phone,
        ]));
    }

    /**
     * Check whether a phone number is blacklisted.
     */
    public function check(string $phone): object
    {
        return $this->client->post('blacklist/check', ['phone' => $phone]);
    }

    /**
     * Remove a phone number from the blacklist.
     */
    public function delete(string $phone): object
    {
        return $this->client->post('blacklist/delete', ['phone' => $phone]);
    }
}
