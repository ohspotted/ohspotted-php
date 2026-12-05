<?php

declare(strict_types=1);

namespace OhSpotted;

// Generated from the OhSpotted OpenAPI document. Do not edit by hand.

/**
 * Path, methods, response kind and parameter names of every documented operation.
 */
final class Endpoints
{
    /**
     * @var array<string, array{path: string, methods: list<'GET'|'POST'|'PATCH'|'DELETE'>, response: 'json'|'any', required: list<string>, params: list<string>}>
     */
    public const ALL = [
        'add_target' => [
            'path' => '/targets',
            'methods' => ['POST'],
            'response' => 'json',
            'required' => ['url'],
            'params' => ['url'],
        ],
        'get_target' => [
            'path' => '/targets/{id}',
            'methods' => ['GET'],
            'response' => 'json',
            'required' => ['id'],
            'params' => ['id'],
        ],
        'get_usage' => [
            'path' => '/usage',
            'methods' => ['GET'],
            'response' => 'json',
            'required' => [],
            'params' => [],
        ],
        'list_signals' => [
            'path' => '/signals',
            'methods' => ['GET'],
            'response' => 'json',
            'required' => [],
            'params' => ['limit', 'unread'],
        ],
        'list_target_signals' => [
            'path' => '/targets/{id}/signals',
            'methods' => ['GET'],
            'response' => 'json',
            'required' => ['id'],
            'params' => ['id', 'limit', 'unread'],
        ],
        'list_targets' => [
            'path' => '/targets',
            'methods' => ['GET'],
            'response' => 'json',
            'required' => [],
            'params' => ['url', 'kind', 'page', 'limit'],
        ],
        'mark_signals_seen' => [
            'path' => '/signals/seen',
            'methods' => ['POST'],
            'response' => 'json',
            'required' => [],
            'params' => [],
        ],
        'remove_target' => [
            'path' => '/targets/{id}',
            'methods' => ['DELETE'],
            'response' => 'json',
            'required' => ['id'],
            'params' => ['id'],
        ],
        'update_target' => [
            'path' => '/targets/{id}',
            'methods' => ['PATCH'],
            'response' => 'json',
            'required' => ['id'],
            'params' => ['id', 'paused', 'muted', 'seen'],
        ],
    ];

    /**
     * SDK method name to endpoint name, for batch().
     *
     * @var array<string, string>
     */
    public const METHODS = [
        'addTarget' => 'add_target',
        'getTarget' => 'get_target',
        'getUsage' => 'get_usage',
        'listSignals' => 'list_signals',
        'listTargetSignals' => 'list_target_signals',
        'listTargets' => 'list_targets',
        'markSignalsSeen' => 'mark_signals_seen',
        'removeTarget' => 'remove_target',
        'updateTarget' => 'update_target',
    ];
}
