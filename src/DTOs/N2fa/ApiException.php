<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\N2fa;

use \InfobipSDK\DTOs\N2fa\ApiException\RequestError;
use \SDKRuntime\Models\DTO;

final class ApiException extends DTO
{
    public RequestError $requestError;
}
