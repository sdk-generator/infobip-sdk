<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ApiException extends DTO
{
    public ApiRequestError $requestError;
}
