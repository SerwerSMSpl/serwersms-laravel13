<?php

namespace SerwerSms;

use SerwerSms\Exceptions\SmsException;

class ApiClient
{
	public function __construct(
		protected readonly string $username,
		protected readonly string $password,
		protected readonly string $apiUrl,
		protected readonly string $format = 'json',
		protected readonly bool $sslVerify = true,
		protected readonly int $timeout = 30
	) {
		if (empty($username)) {
			throw new SmsException('SerwerSMS username is empty.');
		}
		if (empty($password)) {
			throw new SmsException('SerwerSMS password is empty.');
		}
	}

	/**
	 * POST to an API endpoint and return the decoded response.
	 *
	 * @param  array<string, mixed>  $params
	 * @throws SmsException
	 */
	public function post(string $endpoint, array $params = []): object
	{
		$params = array_filter($params, fn ($v) => $v !== null);

		$params['system'] = 'laravel';
		$params['username'] = $this->username;
		$params['password'] = $this->password;

		$url = rtrim($this->apiUrl, '/') . '/' . $endpoint . '.' . $this->format;

		$curl = curl_init($url);

		curl_setopt($curl, CURLOPT_POST, 1);
		curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($params));
		curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
		curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, $this->sslVerify ? 2 : 0);
		curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, $this->sslVerify);
		curl_setopt($curl, CURLOPT_TIMEOUT, $this->timeout);

		$answer = curl_exec($curl);

		if (curl_errno($curl)) {
			$error = curl_error($curl);
			$errno = curl_errno($curl);
			curl_close($curl);
			throw new SmsException('Failed call: ' . $error . ' ' . $errno, $errno);
		}

		curl_close($curl);

		if ($answer === '') {
			throw new SmsException('Empty response from SerwerSMS API.');
		}

		if ($this->format === 'xml') {
			$result = simplexml_load_string($answer);

			if ($result === false) {
				throw new SmsException('Invalid XML response from SerwerSMS API.');
			}

			if (isset($result->code)) {
				$message = isset($result->message) ? (string) $result->message : 'Unknown XML API error';
				throw new SmsException($message, (int) $result->code);
			}

			return $result;
		}

		$result = json_decode($answer);

		if (json_last_error() !== JSON_ERROR_NONE) {
			throw new SmsException('Invalid JSON response from SerwerSMS API: ' . $answer);
		}

		if (is_null($result)) {
			return new \stdClass();
		}

		if (!is_object($result)) {
			throw new SmsException('Unexpected response from SerwerSMS API: ' . $answer);
		}

		if (isset($result->error)) {
			throw new SmsException(
				$result->error->message ?? 'Unknown API error',
				(int) ($result->error->code ?? 0)
			);
		}

		return $result;
	}
}
