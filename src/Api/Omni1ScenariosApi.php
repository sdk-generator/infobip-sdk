<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, Bed2167e3f739c7f0ded9831d75a7a93f11864f45170ef7c0c6b02ad17bd1a97ApiException,
    N04790a6ae08cb63186016b6e4b8eb1c003a31d6a3227220686470a5721dc2d02CreateOrUpdateScenarioRequest,
    N17bf4973053f0fd3d8ac737d4e4f0aca51beba611d8f8dda63e2fbc35b478ef9ScenariosResponse,
    N9ac20aaa973a4193ff0ca88a25f8778624dcef15967a470e5d05a9222eb15517Scenario
};
use \InfobipSDK\Enums\Create2faApplicationContentType;
use \InfobipSDK\Query\GetOmniFailoverScenariosQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\{Headers, UriParams};

final class Omni1ScenariosApi extends InfobipSDK
{
    public static function get(
        ?GetOmniFailoverScenariosQuery $query = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): N17bf4973053f0fd3d8ac737d4e4f0aca51beba611d8f8dda63e2fbc35b478ef9ScenariosResponse {
        $connector = self::connection($connector);
        /** @var N17bf4973053f0fd3d8ac737d4e4f0aca51beba611d8f8dda63e2fbc35b478ef9ScenariosResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/omni/1/scenarios',
            query: $query,
            requirements: [
                [
                    'OAuth2' => [],
                ],
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
            ],
            responses: [200 => ['application/json' => N17bf4973053f0fd3d8ac737d4e4f0aca51beba611d8f8dda63e2fbc35b478ef9ScenariosResponse::class, 'application/xml' => N17bf4973053f0fd3d8ac737d4e4f0aca51beba611d8f8dda63e2fbc35b478ef9ScenariosResponse::class], 400 => ['application/json' => Bed2167e3f739c7f0ded9831d75a7a93f11864f45170ef7c0c6b02ad17bd1a97ApiException::class, 'application/xml' => Bed2167e3f739c7f0ded9831d75a7a93f11864f45170ef7c0c6b02ad17bd1a97ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 409 => ['application/json' => Bed2167e3f739c7f0ded9831d75a7a93f11864f45170ef7c0c6b02ad17bd1a97ApiException::class, 'application/xml' => Bed2167e3f739c7f0ded9831d75a7a93f11864f45170ef7c0c6b02ad17bd1a97ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        N04790a6ae08cb63186016b6e4b8eb1c003a31d6a3227220686470a5721dc2d02CreateOrUpdateScenarioRequest $body,
        ?Create2faApplicationContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): N9ac20aaa973a4193ff0ca88a25f8778624dcef15967a470e5d05a9222eb15517Scenario {
        $connector = self::connection($connector);
        /** @var N9ac20aaa973a4193ff0ca88a25f8778624dcef15967a470e5d05a9222eb15517Scenario $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/omni/1/scenarios',
            body: $body,
            contentType: $contentType->value ?? 'application/json',
            requirements: [
                [
                    'OAuth2' => [],
                ],
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
            ],
            responses: [201 => ['application/json' => N9ac20aaa973a4193ff0ca88a25f8778624dcef15967a470e5d05a9222eb15517Scenario::class, 'application/xml' => N9ac20aaa973a4193ff0ca88a25f8778624dcef15967a470e5d05a9222eb15517Scenario::class], 400 => ['application/json' => Bed2167e3f739c7f0ded9831d75a7a93f11864f45170ef7c0c6b02ad17bd1a97ApiException::class, 'application/xml' => Bed2167e3f739c7f0ded9831d75a7a93f11864f45170ef7c0c6b02ad17bd1a97ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 409 => ['application/json' => Bed2167e3f739c7f0ded9831d75a7a93f11864f45170ef7c0c6b02ad17bd1a97ApiException::class, 'application/xml' => Bed2167e3f739c7f0ded9831d75a7a93f11864f45170ef7c0c6b02ad17bd1a97ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByScenarioKey(
        string $scenarioKey,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): N9ac20aaa973a4193ff0ca88a25f8778624dcef15967a470e5d05a9222eb15517Scenario {
        $connector = self::connection($connector);
        /** @var N9ac20aaa973a4193ff0ca88a25f8778624dcef15967a470e5d05a9222eb15517Scenario $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/omni/1/scenarios/{scenarioKey}',
            path: new UriParams(['scenarioKey' => $scenarioKey]),
            requirements: [
                [
                    'OAuth2' => [],
                ],
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
            ],
            responses: [200 => ['application/json' => N9ac20aaa973a4193ff0ca88a25f8778624dcef15967a470e5d05a9222eb15517Scenario::class, 'application/xml' => N9ac20aaa973a4193ff0ca88a25f8778624dcef15967a470e5d05a9222eb15517Scenario::class], 400 => ['application/json' => Bed2167e3f739c7f0ded9831d75a7a93f11864f45170ef7c0c6b02ad17bd1a97ApiException::class, 'application/xml' => Bed2167e3f739c7f0ded9831d75a7a93f11864f45170ef7c0c6b02ad17bd1a97ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => Bed2167e3f739c7f0ded9831d75a7a93f11864f45170ef7c0c6b02ad17bd1a97ApiException::class, 'application/xml' => Bed2167e3f739c7f0ded9831d75a7a93f11864f45170ef7c0c6b02ad17bd1a97ApiException::class], 409 => ['application/json' => Bed2167e3f739c7f0ded9831d75a7a93f11864f45170ef7c0c6b02ad17bd1a97ApiException::class, 'application/xml' => Bed2167e3f739c7f0ded9831d75a7a93f11864f45170ef7c0c6b02ad17bd1a97ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByScenarioKey(
        string $scenarioKey,
        N04790a6ae08cb63186016b6e4b8eb1c003a31d6a3227220686470a5721dc2d02CreateOrUpdateScenarioRequest $body,
        ?Create2faApplicationContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): N9ac20aaa973a4193ff0ca88a25f8778624dcef15967a470e5d05a9222eb15517Scenario {
        $connector = self::connection($connector);
        /** @var N9ac20aaa973a4193ff0ca88a25f8778624dcef15967a470e5d05a9222eb15517Scenario $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/omni/1/scenarios/{scenarioKey}',
            path: new UriParams(['scenarioKey' => $scenarioKey]),
            body: $body,
            contentType: $contentType->value ?? 'application/json',
            requirements: [
                [
                    'OAuth2' => [],
                ],
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
            ],
            responses: [200 => ['application/json' => N9ac20aaa973a4193ff0ca88a25f8778624dcef15967a470e5d05a9222eb15517Scenario::class, 'application/xml' => N9ac20aaa973a4193ff0ca88a25f8778624dcef15967a470e5d05a9222eb15517Scenario::class], 400 => ['application/json' => Bed2167e3f739c7f0ded9831d75a7a93f11864f45170ef7c0c6b02ad17bd1a97ApiException::class, 'application/xml' => Bed2167e3f739c7f0ded9831d75a7a93f11864f45170ef7c0c6b02ad17bd1a97ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => Bed2167e3f739c7f0ded9831d75a7a93f11864f45170ef7c0c6b02ad17bd1a97ApiException::class, 'application/xml' => Bed2167e3f739c7f0ded9831d75a7a93f11864f45170ef7c0c6b02ad17bd1a97ApiException::class], 409 => ['application/json' => Bed2167e3f739c7f0ded9831d75a7a93f11864f45170ef7c0c6b02ad17bd1a97ApiException::class, 'application/xml' => Bed2167e3f739c7f0ded9831d75a7a93f11864f45170ef7c0c6b02ad17bd1a97ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
