<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use OhSpotted\Client;

$client = new Client(); // reads OHSPOTTED_API_KEY
try {
    $response = $client->request('GET', '/account');
    if ($response instanceof OhSpotted\JsonResponse) {
        print_r($response->data);
    }
} catch (OhSpotted\Exception\ApiException $exception) {
    fwrite(STDERR, sprintf("HTTP %d: %s\n", $exception->status, $exception->getMessage()));
}
