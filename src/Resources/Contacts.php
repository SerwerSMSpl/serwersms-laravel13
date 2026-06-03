<?php

namespace SerwerSms\Resources;

use SerwerSms\ApiClient;

class Contacts
{
    public function __construct(protected ApiClient $client)
    {
    }

    /**
     * Add a new contact.
     *
     * @param  int|array<int>  $groupId
     * @param  string  $phone
     * @param  array<string, mixed>  $params  email, first_name, last_name, company, tax_id, address, city, description
     */
    public function add(int|array $groupId, string $phone, array $params = []): object
    {
        return $this->client->post('contacts/add', array_merge($params, [
            'group_id' => $groupId,
            'phone'    => $phone,
        ]));
    }

    /**
     * List contacts, optionally filtered by group or search term.
     *
     * @param  int|null  $groupId
     * @param  string|null  $search
     * @param  array<string, mixed>  $params  page, limit, sort, order
     */
    public function index(?int $groupId = null, ?string $search = null, array $params = []): object
    {
        return $this->client->post('contacts/index', array_merge($params, [
            'group_id' => is_null($groupId) ? 'none' : $groupId,
            'search'   => $search,
        ]));
    }

    /**
     * View a single contact.
     */
    public function view(int $id): object
    {
        return $this->client->post('contacts/view', ['id' => $id]);
    }

    /**
     * Edit an existing contact.
     *
     * @param  int|array<int>  $groupId
     * @param  array<string, mixed>  $params  email, first_name, last_name, company, tax_id, address, city, description
     */
    public function edit(int $id, int|array $groupId, string $phone, array $params = []): object
    {
        return $this->client->post('contacts/edit', array_merge($params, [
            'id'       => $id,
            'group_id' => $groupId,
            'phone'    => $phone,
        ]));
    }

    /**
     * Delete a contact.
     */
    public function delete(int $id): object
    {
        return $this->client->post('contacts/delete', ['id' => $id]);
    }

    /**
     * Import a list of contacts into a named group.
     *
     * @param  array<array{phone: string, email?: string, first_name?: string, last_name?: string, company?: string}>  $contacts
     */
    public function import(string $groupName, array $contacts): object
    {
        return $this->client->post('contacts/import', [
            'group_name' => $groupName,
            'contact'    => $contacts,
        ]);
    }
}
