<?php

namespace SerwerSms\Resources;

use SerwerSms\ApiClient;

class Messages
{
    public function __construct(protected ApiClient $client)
    {
    }

    /**
     * Sending messages
     *
     * @param string|array<string> $phone
     * @param array<string, mixed> $params
     */
    public function sendSms(string|array $phone, string $text, ?string $sender = null, array $params = []): object
    {
        return $this->client->post('messages/send_sms', array_merge([
            'phone'  => $phone,
            'text'   => $text,
            'sender' => $sender,
        ], $params));
    }

    /**
     * Sending personalized messages
     *
     * @param array<array{phone: string, text: string}> $messages
     * @param array<string, mixed> $params
     */
    public function sendPersonalized(array $messages, ?string $sender = null, array $params = []): object
    {
        return $this->client->post('messages/send_personalized', array_merge([
            'messages' => $messages,
            'sender'   => $sender,
        ], $params));
    }

    /**
     * Sending Voice message
     *
     * @param string|array<string> $phone
     * @param array<string, mixed> $params
     */
    public function sendVoice(string|array $phone, array $params = []): object
    {
        return $this->client->post('messages/send_voice', array_merge([
            'phone' => $phone,
        ], $params));
    }

    /**
     * Sending MMS
     *
     * @param string|array<string> $phone
     * @param array<string, mixed> $params
     */
    public function sendMms(string|array $phone, string $title, array $params = []): object
    {
        return $this->client->post('messages/send_mms', array_merge([
            'phone' => $phone,
            'title' => $title,
        ], $params));
    }

    /**
     * View single message
     *
     * @param array<string, mixed> $params
     */
    public function view(string $id, array $params = []): object
    {
        return $this->client->post('messages/view', array_merge(['id' => $id], $params));
    }

    /**
     * Checking messages reports
     *
     * @param array<string, mixed> $params
     */
    public function reports(array $params = []): object
    {
        return $this->client->post('messages/reports', $params);
    }

    /**
     * Deleting message from the scheduler
     *
     * @param string|array<string> $id
     * @param string|array<string>|null $unique_id
     */
    public function delete(string|array $id, string|array|null $unique_id = null): object
    {
        return $this->client->post('messages/delete', [
            'id'        => $id,
            'unique_id' => $unique_id,
        ]);
    }

    /**
     * List of received messages
     *
     * @param array<string, mixed> $params
     * @note Method name intentionally matches the API endpoint spelling (messages/recived).
     */
    public function recived(string $type, array $params = []): object
    {
        return $this->client->post('messages/recived', array_merge(['type' => $type], $params));
    }
}
