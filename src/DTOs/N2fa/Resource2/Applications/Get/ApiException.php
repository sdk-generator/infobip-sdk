<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\N2fa\Resource2\Applications\Get;

use \InfobipSDK\DTOs\N2fa\Resource2\Applications\Get\ApiException\RequestError;
use \SDKRuntime\Models\DTO;

final class ApiException extends DTO
{
    public RequestError $requestError;
}
