<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class OAuthApiException extends DTO
{
    public string $error;

    public ApiRequestError $requestError;
}
