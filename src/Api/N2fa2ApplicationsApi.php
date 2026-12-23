<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\Collections\{Get2faApplicationsResponse200, Get2faApplicationsResponse2002};
use \InfobipSDK\DTO\{
    ApiException, Create2faApplicationBody, Create2faApplicationResponse201, Create2faApplicationResponse2012,
    Get2faApplicationResponse200, Get2faApplicationResponse2002,
    N96ea7b6cea267e43daadde063d93b8799cdb795baa0e9344573e0f63283595e0ApiException, Update2faApplicationBody,
    Update2faApplicationResponse200, Update2faApplicationResponse2002
};
use \InfobipSDK\Enums\Create2faApplicationContentType;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\{Headers, UriParams};

final class N2fa2ApplicationsApi extends InfobipSDK
{
    public static function get(
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): Get2faApplicationsResponse200|Get2faApplicationsResponse2002 {
        $connector = self::connection($connector);
        /** @var Get2faApplicationsResponse200|Get2faApplicationsResponse2002 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/2fa/2/applications',
            requirements: [
                [
                    'Basic' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'OAuth2' => [],
                ],
            ],
            responses: [200 => ['application/json' => Get2faApplicationsResponse200::class, 'application/xml' => Get2faApplicationsResponse2002::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => N96ea7b6cea267e43daadde063d93b8799cdb795baa0e9344573e0f63283595e0ApiException::class, 'application/xml' => N96ea7b6cea267e43daadde063d93b8799cdb795baa0e9344573e0f63283595e0ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => N96ea7b6cea267e43daadde063d93b8799cdb795baa0e9344573e0f63283595e0ApiException::class, 'application/xml' => N96ea7b6cea267e43daadde063d93b8799cdb795baa0e9344573e0f63283595e0ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        Create2faApplicationBody|null $body = null,
        ?Create2faApplicationContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): Create2faApplicationResponse201|Create2faApplicationResponse2012 {
        $connector = self::connection($connector);
        /** @var Create2faApplicationResponse201|Create2faApplicationResponse2012 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/2fa/2/applications',
            body: $body,
            contentType: $contentType->value ?? 'application/json',
            requirements: [
                [
                    'Basic' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'OAuth2' => [],
                ],
            ],
            responses: [201 => ['application/json' => Create2faApplicationResponse201::class, 'application/xml' => Create2faApplicationResponse2012::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => N96ea7b6cea267e43daadde063d93b8799cdb795baa0e9344573e0f63283595e0ApiException::class, 'application/xml' => N96ea7b6cea267e43daadde063d93b8799cdb795baa0e9344573e0f63283595e0ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => N96ea7b6cea267e43daadde063d93b8799cdb795baa0e9344573e0f63283595e0ApiException::class, 'application/xml' => N96ea7b6cea267e43daadde063d93b8799cdb795baa0e9344573e0f63283595e0ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByAppId(
        string $appId,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): Get2faApplicationResponse200|Get2faApplicationResponse2002 {
        $connector = self::connection($connector);
        /** @var Get2faApplicationResponse200|Get2faApplicationResponse2002 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/2fa/2/applications/{appId}',
            path: new UriParams(['appId' => $appId]),
            requirements: [
                [
                    'Basic' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'OAuth2' => [],
                ],
            ],
            responses: [200 => ['application/json' => Get2faApplicationResponse200::class, 'application/xml' => Get2faApplicationResponse2002::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => N96ea7b6cea267e43daadde063d93b8799cdb795baa0e9344573e0f63283595e0ApiException::class, 'application/xml' => N96ea7b6cea267e43daadde063d93b8799cdb795baa0e9344573e0f63283595e0ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => N96ea7b6cea267e43daadde063d93b8799cdb795baa0e9344573e0f63283595e0ApiException::class, 'application/xml' => N96ea7b6cea267e43daadde063d93b8799cdb795baa0e9344573e0f63283595e0ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByAppId(
        string $appId,
        Update2faApplicationBody|null $body = null,
        ?Create2faApplicationContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): Update2faApplicationResponse200|Update2faApplicationResponse2002 {
        $connector = self::connection($connector);
        /** @var Update2faApplicationResponse200|Update2faApplicationResponse2002 $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/2fa/2/applications/{appId}',
            path: new UriParams(['appId' => $appId]),
            body: $body,
            contentType: $contentType->value ?? 'application/json',
            requirements: [
                [
                    'Basic' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'OAuth2' => [],
                ],
            ],
            responses: [200 => ['application/json' => Update2faApplicationResponse200::class, 'application/xml' => Update2faApplicationResponse2002::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => N96ea7b6cea267e43daadde063d93b8799cdb795baa0e9344573e0f63283595e0ApiException::class, 'application/xml' => N96ea7b6cea267e43daadde063d93b8799cdb795baa0e9344573e0f63283595e0ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => N96ea7b6cea267e43daadde063d93b8799cdb795baa0e9344573e0f63283595e0ApiException::class, 'application/xml' => N96ea7b6cea267e43daadde063d93b8799cdb795baa0e9344573e0f63283595e0ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
