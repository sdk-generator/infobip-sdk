<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    CheckSimSwapResponse200, CheckSimSwapResponse400, CheckSimSwapResponse422, CheckSimSwapResponse500,
    PlatformErrorResponse, SimSwapCheckRequestDto
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class MiSimswap1CheckApi extends InfobipSDK
{
    public static function post(
        SimSwapCheckRequestDto $body,
        ?Connector $connector = null,
    ): CheckSimSwapResponse200 {
        /** @var CheckSimSwapResponse200 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/mi/simswap/1/check',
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
            responses: [200 => CheckSimSwapResponse200::class, 400 => CheckSimSwapResponse400::class, 401 => PlatformErrorResponse::class, 403 => PlatformErrorResponse::class, 422 => CheckSimSwapResponse422::class, 500 => CheckSimSwapResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
