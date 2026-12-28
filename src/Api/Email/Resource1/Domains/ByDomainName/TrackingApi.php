<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Email\Resource1\Domains\ByDomainName;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, DomainResponse, TrackingEventRequest, WhatsappApiException};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class TrackingApi extends InfobipSDK
{
    public static function putByDomainName(
        string $domainName,
        TrackingEventRequest $body,
        ?Connector $connector = null,
    ): DomainResponse {
        /** @var DomainResponse $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/email/1/domains/{domainName}/tracking',
            path: new UriParams(['domainName' => $domainName]),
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
            responses: [200 => DomainResponse::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
