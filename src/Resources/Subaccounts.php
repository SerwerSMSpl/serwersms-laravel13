<?php

namespace SerwerSms\Resources;

use SerwerSms\ApiClient;

class Subaccounts
{
    public function __construct(protected ApiClient $client)
    {
    }

    /**
     * Creating new subaccount
     *
     * @param array<string, mixed> $params name, phone, email
     */
    public function add(string $subaccount_username, string $subaccount_password, int $subaccount_id, array $params = []): object
    {
        return $this->client->post('subaccounts/add', array_merge([
            'subaccount_username' => $subaccount_username,
            'subaccount_password' => $subaccount_password,
            'subaccount_id'       => $subaccount_id,
        ], $params));
    }

    /**
     * List of subaccounts
     */
    public function index(): object
    {
        return $this->client->post('subaccounts/index', []);
    }

    /**
     * View details of subaccount
     */
    public function view(int $id): object
    {
        return $this->client->post('subaccounts/view', ['id' => $id]);
    }

    /**
     * Setting the limit on subaccount
     */
    public function limit(int $id, string $type, int $value): object
    {
        return $this->client->post('subaccounts/limit', [
            'id'    => $id,
            'type'  => $type,
            'value' => $value,
        ]);
    }

    /**
     * Deleting a subaccount
     */
    public function delete(int $id): object
    {
        return $this->client->post('subaccounts/delete', ['id' => $id]);
    }
}
