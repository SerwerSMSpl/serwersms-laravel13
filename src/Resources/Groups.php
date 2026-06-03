<?php

namespace SerwerSms\Resources;

use SerwerSms\ApiClient;

class Groups
{
    public function __construct(protected ApiClient $client)
    {
    }

    /**
     * Add new group
     */
    public function add(string $name): object
    {
        return $this->client->post('groups/add', ['name' => $name]);
    }

    /**
     * List of groups
     *
     * @param array<string, mixed> $params page, limit, sort, order
     */
    public function index(?string $search = null, array $params = []): object
    {
        return $this->client->post('groups/index', array_merge(['search' => $search], $params));
    }

    /**
     * View single group
     */
    public function view(int $id): object
    {
        return $this->client->post('groups/view', ['id' => $id]);
    }

    /**
     * Editing a group
     */
    public function edit(int $id, string $name): object
    {
        return $this->client->post('groups/edit', [
            'id'   => $id,
            'name' => $name,
        ]);
    }

    /**
     * Deleting a group
     */
    public function delete(int $id, ?bool $deleteContacts = null ): object
    {
		$params = [];
		if ($deleteContacts === true) {
			$params['delete_contacts'] = true;
		}
        return $this->client->post('groups/delete', array_merge(['id' => $id], $params));
    }

    /**
     * Viewing groups containing phone
     */
    public function check(string $phone): object
    {
        return $this->client->post('groups/check', ['phone' => $phone]);
    }
}
