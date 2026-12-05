<?php

declare(strict_types=1);

namespace OhSpotted\Exception;

use OhSpotted\RawResponse;

/**
 * OhSpotted returned a non-success HTTP status.
 */
final class ApiException extends OhSpottedException
{
    public readonly int $status;

    public function __construct(
        public readonly RawResponse $rawResponse,
        public readonly mixed $responseBody = null,
        public readonly ?string $errorMessage = null,
        /** The API's error code (such as `no_credits`), or null when the body has none. */
        public readonly ?string $errorCode = null,
    ) {
        $this->status = $rawResponse->status;
        parent::__construct($errorMessage ?? sprintf('OhSpotted API request failed with status %d.', $rawResponse->status), $rawResponse->status);
    }
}
