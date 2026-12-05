<?php

declare(strict_types=1);

namespace OhSpotted;

// Generated from the OhSpotted OpenAPI document. Do not edit by hand.

/**
 * One method per documented OhSpotted endpoint. Used by {@see Client}.
 */
trait Operations
{
    /**
     * @param array<string, mixed> $params
     */
    abstract protected function callOperation(string $name, array $params, ?RequestOptions $options): JsonResponse|BinaryResponse;

    /**
     * Follow a page. Adds a LinkedIn profile, company page or job to the list. The first read happens shortly after, usually within minutes, and only takes the starting picture: signals are what changes after it, once a day. Needs the credits of one read (2 fo…
     *
     * `POST /targets`
     *
     * @param array{url: string} $params
     *   - url (required): The page's LinkedIn address, as copied from a browser (with or without https and www)
     */
    public function addTarget(array $params, ?RequestOptions $options = null): JsonResponse
    {
        $response = $this->callOperation('add_target', $params, $options);
        \assert($response instanceof JsonResponse);

        return $response;
    }

    /**
     * Get a page you follow. One target, with its latest signal.
     *
     * `GET /targets/{id}`
     *
     * @param array{id: string} $params
     *   - id (required): id returned when the page was added
     */
    public function getTarget(array $params, ?RequestOptions $options = null): JsonResponse
    {
        $response = $this->callOperation('get_target', $params, $options);
        \assert($response instanceof JsonResponse);

        return $response;
    }

    /**
     * Get your plan and credits. The plan, the credits left, how many pages are followed and how many the plan allows, and the credits the active pages use in 30 days. Everything here uses the account's own list and credits, like the app: each page followed is read once a…
     *
     * `GET /usage`
     *
     * @param array{} $params
     */
    public function getUsage(array $params = [], ?RequestOptions $options = null): JsonResponse
    {
        $response = $this->callOperation('get_usage', $params, $options);
        \assert($response instanceof JsonResponse);

        return $response;
    }

    /**
     * Read what changed on all your pages. The signals found on every page of the list since each was added, newest first: the same as The Tea in the app.
     *
     * `GET /signals`
     *
     * @param array{limit?: int, unread?: int} $params
     *   - limit: Signals returned, newest first
     *   - unread: 1 (or true) for the signals not seen yet only; 0 (the default) for all of them
     */
    public function listSignals(array $params = [], ?RequestOptions $options = null): JsonResponse
    {
        $response = $this->callOperation('list_signals', $params, $options);
        \assert($response instanceof JsonResponse);

        return $response;
    }

    /**
     * Read what changed on a page. The signals found on one page since the account added it, newest first. A signal is a change between two daily reads: nothing is found between them, and a change made and undone between two reads is never seen.
     *
     * `GET /targets/{id}/signals`
     *
     * @param array{id: string, limit?: int, unread?: int} $params
     *   - id (required): id returned when the page was added
     *   - limit: Signals returned, newest first
     *   - unread: 1 (or true) for the signals not seen yet only; 0 (the default) for all of them
     */
    public function listTargetSignals(array $params, ?RequestOptions $options = null): JsonResponse
    {
        $response = $this->callOperation('list_target_signals', $params, $options);
        \assert($response instanceof JsonResponse);

        return $response;
    }

    /**
     * List the pages you follow. The account's list, newest first, with each page's state and its latest signal. A target is a LinkedIn profile, company page or job followed by the account. Send url to find out whether one LinkedIn page is on the list.
     *
     * `GET /targets`
     *
     * @param array{url?: string, kind?: string, page?: int, limit?: int} $params
     *   - url: Only the target that follows this LinkedIn address (with or without https, www or tracking parameters): one item, or none when the page isn't on the list
     *   - kind: Only this kind of page
     *   - page: Page number
     *   - limit: Targets per page
     */
    public function listTargets(array $params = [], ?RequestOptions $options = null): JsonResponse
    {
        $response = $this->callOperation('list_targets', $params, $options);
        \assert($response instanceof JsonResponse);

        return $response;
    }

    /**
     * Mark everything as seen. Marks every signal found so far as seen, on every page of the list. No body is needed. For one page, send seen: true to PATCH /targets/{id}.
     *
     * `POST /signals/seen`
     *
     * @param array{} $params
     */
    public function markSignalsSeen(array $params = [], ?RequestOptions $options = null): JsonResponse
    {
        $response = $this->callOperation('mark_signals_seen', $params, $options);
        \assert($response instanceof JsonResponse);

        return $response;
    }

    /**
     * Stop following a page. Takes the page off the list. Its signals are no longer shown to the account; nothing else changes for the people who follow it too.
     *
     * `DELETE /targets/{id}`
     *
     * @param array{id: string} $params
     *   - id (required): id returned when the page was added
     */
    public function removeTarget(array $params, ?RequestOptions $options = null): JsonResponse
    {
        $response = $this->callOperation('remove_target', $params, $options);
        \assert($response instanceof JsonResponse);

        return $response;
    }

    /**
     * Pause, resume, mute or mark a page as seen. Send paused, muted and/or seen. A paused page isn't read and costs nothing; a muted page is still read and its signals are kept, but it isn't in the daily email. seen: true marks every signal found on the page so far as seen. A page paused…
     *
     * `PATCH /targets/{id}`
     *
     * @param array{id: string, paused?: bool, muted?: bool, seen?: bool} $params
     *   - id (required): id returned when the page was added
     *   - paused: true to pause, false to resume
     *   - muted: true to leave it out of the email
     *   - seen: true to mark its signals as seen; false is refused
     */
    public function updateTarget(array $params, ?RequestOptions $options = null): JsonResponse
    {
        $response = $this->callOperation('update_target', $params, $options);
        \assert($response instanceof JsonResponse);

        return $response;
    }
}
