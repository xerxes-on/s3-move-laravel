<?php

declare(strict_types=1);

namespace Xerxes\S3Move\Exceptions;

use Exception;

/**
 * Class InvalidAwsCredentials.
 */
class InvalidAwsCredentials extends Exception
{
    protected $message = 'AWS credentials are not configured. Please check your .env file and ensure AWS_ACCESS_KEY_ID and AWS_SECRET_ACCESS_KEY are set.';
}
