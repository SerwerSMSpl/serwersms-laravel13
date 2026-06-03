<?php

namespace SerwerSms\Resources;

use SerwerSms\ApiClient;

class Files
{
    public function __construct(protected ApiClient $client)
    {
    }

    /**
     * Add new file
     *
     * @param array<string, mixed> $params url, file
     */
    public function add(string $type, array $params): object
    {
        return $this->client->post('files/add', array_merge($params, ['type' => $type]));
    }

    /**
     * List of files
     */
    public function index(string $type): object
    {
        return $this->client->post('files/index', ['type' => $type]);
    }

    /**
     * View file
     */
    public function view(string $id, string $type): object
    {
        return $this->client->post('files/view', [
            'id'   => $id,
            'type' => $type,
        ]);
    }

    /**
     * Deleting a file
     */
    public function delete(string $id, string $type): object
    {
        return $this->client->post('files/delete', [
            'id'   => $id,
            'type' => $type,
        ]);
    }
}
