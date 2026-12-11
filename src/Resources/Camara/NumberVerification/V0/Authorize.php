<?php

declare(strict_types=1);

namespace InfobipSDK\Resources\Camara\NumberVerification\V0;

final class Authorize extends \InfobipSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/camara/number-verification/v0/authorize',
        'success' => [
            '2XX',
        ],
        'errorResponses' => [
            302 => [
                'type' => '\\stdClass',
                'schemaNullable' => false,
            ],
            400 => [
                'type' => '\\InfobipSDK\\Responses\\Errors\\Status400Response',
                'schemaNullable' => false,
            ],
            401 => [
                'type' => '\\InfobipSDK\\Responses\\Errors\\Camara\\NumberVerification\\V0\\Authorize\\AuthorizeStatus401Response',
                'schemaNullable' => false,
            ],
            500 => [
                'type' => '\\InfobipSDK\\Responses\\Errors\\Status500Response',
                'schemaNullable' => false,
            ],
        ],
        'responseHeaders' => [
            302 => [
                'Location' => [
                    'type' => 'string',
                ],
                'x-correlator' => [
                    'type' => 'string',
                ],
            ],
        ],
    ];

    /**
     * Number verify device authorization
     *
     * Use this method to redirect the mobile device on the MNO network for authorization, based on the mobile device IP address.
     * Upon authorization, the device is redirected back to the URL specified in `redirectUrl`.
     * When redirected back, a new query parameter `code` is being added.
     * It needs to be sent in a subsequent verify request to complete verification.
     *
     * **Error handling behavior:**
     * - When `redirectUrl` parameter **is provided**: All errors are returned as a 302 redirect back to the `redirectUrl` with OAuth 2.0 error query parameters (`error`, `error_description` (optional), `state`).
     * - When `redirectUrl` parameter **is NOT provided**: A JSON response is returned (see below).
     *
     */
    public function get(?\InfobipSDK\Params\Query\Camara\NumberVerification\V0\Authorize\Get $query = null): void
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        $this->executeInputs(self::operation(self::GET), query: $query);
        return;
    }
}
