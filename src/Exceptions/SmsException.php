<?php

namespace SerwerSms\Exceptions;

use RuntimeException;

/**
 * Thrown when the SerwerSMS API returns an error response,
 * when credentials are missing, or when an HTTP call fails.
 *
 * The exception code maps directly to the API error code returned
 * in the JSON payload (result->error->code) or XML (<code>).
 */
class SmsException extends RuntimeException
{
}
