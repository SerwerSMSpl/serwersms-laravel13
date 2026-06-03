<?php

namespace SerwerSms\Resources;

use SerwerSms\ApiClient;

class Templates
{
    public function __construct(protected ApiClient $client)
    {
    }

    /**
     * List of templates
     *
     * @param array<string, mixed> $params sort, order
     */
    public function index(array $params = []): object
    {
        return $this->client->post('templates/index', $params);
    }

    /**
     * Adding new template
     */
    public function add(string $name, string $text): object
    {
        return $this->client->post('templates/add', [
            'name' => $name,
            'text' => $text,
        ]);
    }

    /**
     * Editing a template
     */
    public function edit(int $id, string $name, string $text): object
    {
        return $this->client->post('templates/edit', [
            'id'   => $id,
            'name' => $name,
            'text' => $text,
        ]);
    }

    /**
     * Deleting a template
     */
    public function delete(int $id): object
    {
        return $this->client->post('templates/delete', ['id' => $id]);
    }
}
