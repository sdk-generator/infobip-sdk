<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\Collections\N322179e48f777ec7fa4be8d16ebc634ba865098b0ae9d513535e196958077f6cNumberMaskingSetupResponseList;
use \InfobipSDK\DTO\{
    ApiException, N1a32a5811401e5289f9edb3a3b051fee21e1ffff7ad179f3aead79d4a871821dApiException,
    N322179e48f777ec7fa4be8d16ebc634ba865098b0ae9d513535e196958077f6cNumberMaskingSetupRequest,
    N322179e48f777ec7fa4be8d16ebc634ba865098b0ae9d513535e196958077f6cNumberMaskingSetupResponse
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class VoiceMasking2ConfigApi extends InfobipSDK
{
    public static function get(
        ?Connector $connector = null,
    ): N322179e48f777ec7fa4be8d16ebc634ba865098b0ae9d513535e196958077f6cNumberMaskingSetupResponseList {
        /** @var N322179e48f777ec7fa4be8d16ebc634ba865098b0ae9d513535e196958077f6cNumberMaskingSetupResponseList $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/voice/masking/2/config',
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
            responses: [200 => N322179e48f777ec7fa4be8d16ebc634ba865098b0ae9d513535e196958077f6cNumberMaskingSetupResponseList::class, 400 => N1a32a5811401e5289f9edb3a3b051fee21e1ffff7ad179f3aead79d4a871821dApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => N1a32a5811401e5289f9edb3a3b051fee21e1ffff7ad179f3aead79d4a871821dApiException::class, 429 => N1a32a5811401e5289f9edb3a3b051fee21e1ffff7ad179f3aead79d4a871821dApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        N322179e48f777ec7fa4be8d16ebc634ba865098b0ae9d513535e196958077f6cNumberMaskingSetupRequest $body,
        ?Connector $connector = null,
    ): N322179e48f777ec7fa4be8d16ebc634ba865098b0ae9d513535e196958077f6cNumberMaskingSetupResponse {
        /** @var N322179e48f777ec7fa4be8d16ebc634ba865098b0ae9d513535e196958077f6cNumberMaskingSetupResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/voice/masking/2/config',
            body: $body,
            contentType: 'application/json',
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
            responses: [200 => N322179e48f777ec7fa4be8d16ebc634ba865098b0ae9d513535e196958077f6cNumberMaskingSetupResponse::class, 400 => N1a32a5811401e5289f9edb3a3b051fee21e1ffff7ad179f3aead79d4a871821dApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => N1a32a5811401e5289f9edb3a3b051fee21e1ffff7ad179f3aead79d4a871821dApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByKey(
        string $key,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/voice/masking/2/config/{key}',
            path: new UriParams(['key' => $key]),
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
            responses: [200 => null, 400 => N1a32a5811401e5289f9edb3a3b051fee21e1ffff7ad179f3aead79d4a871821dApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => N1a32a5811401e5289f9edb3a3b051fee21e1ffff7ad179f3aead79d4a871821dApiException::class, 429 => N1a32a5811401e5289f9edb3a3b051fee21e1ffff7ad179f3aead79d4a871821dApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        );
    }

    public static function getByKey(
        string $key,
        ?Connector $connector = null,
    ): N322179e48f777ec7fa4be8d16ebc634ba865098b0ae9d513535e196958077f6cNumberMaskingSetupResponse {
        /** @var N322179e48f777ec7fa4be8d16ebc634ba865098b0ae9d513535e196958077f6cNumberMaskingSetupResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/voice/masking/2/config/{key}',
            path: new UriParams(['key' => $key]),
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
            responses: [200 => N322179e48f777ec7fa4be8d16ebc634ba865098b0ae9d513535e196958077f6cNumberMaskingSetupResponse::class, 400 => N1a32a5811401e5289f9edb3a3b051fee21e1ffff7ad179f3aead79d4a871821dApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => N1a32a5811401e5289f9edb3a3b051fee21e1ffff7ad179f3aead79d4a871821dApiException::class, 429 => N1a32a5811401e5289f9edb3a3b051fee21e1ffff7ad179f3aead79d4a871821dApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByKey(
        string $key,
        N322179e48f777ec7fa4be8d16ebc634ba865098b0ae9d513535e196958077f6cNumberMaskingSetupRequest $body,
        ?Connector $connector = null,
    ): N322179e48f777ec7fa4be8d16ebc634ba865098b0ae9d513535e196958077f6cNumberMaskingSetupResponse {
        /** @var N322179e48f777ec7fa4be8d16ebc634ba865098b0ae9d513535e196958077f6cNumberMaskingSetupResponse $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/voice/masking/2/config/{key}',
            path: new UriParams(['key' => $key]),
            body: $body,
            contentType: 'application/json',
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
            responses: [200 => N322179e48f777ec7fa4be8d16ebc634ba865098b0ae9d513535e196958077f6cNumberMaskingSetupResponse::class, 400 => N1a32a5811401e5289f9edb3a3b051fee21e1ffff7ad179f3aead79d4a871821dApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => N1a32a5811401e5289f9edb3a3b051fee21e1ffff7ad179f3aead79d4a871821dApiException::class, 429 => N1a32a5811401e5289f9edb3a3b051fee21e1ffff7ad179f3aead79d4a871821dApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
