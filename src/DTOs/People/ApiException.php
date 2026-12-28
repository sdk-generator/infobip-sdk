<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People;

use \InfobipSDK\DTOs\People\ApiException\RequestError;
use \SDKRuntime\Models\DTO;

final class ApiException extends DTO
{
    public RequestError $requestError;
}
