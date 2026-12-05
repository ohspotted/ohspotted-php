<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use OhSpotted\Client;

$client = new Client(); // reads OHSPOTTED_API_KEY
$response = $client->addTarget(['url' => 'https://www.linkedin.com/company/linkedin']);
echo json_encode($response->data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), "\n";
