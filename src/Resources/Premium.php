<?php

namespace SerwerSms\Resources;

use SerwerSms\ApiClient;

class Premium
{
    public function __construct(protected ApiClient $client)
    {
    }

    /**
     * List of received SMS Premium
     */
    public function index(): object
    {
        return $this->client->post('premium/index', []);
    }

    /**
     * Sending replies for received SMS Premium
     */
    public function send(string $phone, string $text, string $gate, int $id): object
    {
        return $this->client->post('premium/send', [
            'phone' => $phone,
            'text'  => $text,
            'gate'  => $gate,
            'id'    => $id,
        ]);
    }

    /**
     * View quiz results
     */
    public function quiz(int $id): object
    {
        return $this->client->post('quiz/view', ['id' => $id]);
    }
}
