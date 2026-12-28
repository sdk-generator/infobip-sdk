<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Instagram\Resource1;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, InstagramDmRequest};
use \InfobipSDK\DTOs\Instagram\Resource1\Messages\Post\ResponseEnvelopeMessageResponseMessageResponseDetails;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class MessagesApi extends InfobipSDK
{
    public static function post(
        InstagramDmRequest $body,
        ?Connector $connector = null,
    ): ResponseEnvelopeMessageResponseMessageResponseDetails {
        /** @var ResponseEnvelopeMessageResponseMessageResponseDetails $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/instagram/1/messages',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
                [
                    'OAuth2' => [],
                ],
            ],
            responses: [200 => ResponseEnvelopeMessageResponseMessageResponseDetails::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
