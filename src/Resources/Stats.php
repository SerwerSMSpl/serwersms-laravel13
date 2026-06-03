<?php

namespace SerwerSms\Resources;

use SerwerSms\ApiClient;

class Stats
{
    public function __construct(protected ApiClient $client)
    {
    }

    /**
     * Get sending statistics.
     *
     * @param  array<string, mixed>  $params  date_from, date_to, type, group_by, etc.
     */
    public function index(array $params = []): object
    {
        return $this->client->post('stats/index', $params);
    }
}
