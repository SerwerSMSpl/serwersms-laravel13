<?php

namespace SerwerSms\Resources;

use SerwerSms\ApiClient;

class Error
{
    public function __construct(protected ApiClient $client)
    {
    }

    /**
     * Preview error
     *
     * @param int $code
     */
    public function view(int $code): object
    {
        return $this->client->post('error/' . $code, []);
    }
}
