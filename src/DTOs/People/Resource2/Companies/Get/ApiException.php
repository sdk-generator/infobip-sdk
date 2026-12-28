<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Resource2\Companies\Get;

use \InfobipSDK\DTOs\People\Resource2\Companies\Get\ApiException\RequestError;
use \SDKRuntime\Models\DTO;

final class ApiException extends DTO
{
    public RequestError $requestError;
}
