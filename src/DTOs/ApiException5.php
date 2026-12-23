<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\ApiException5\RequestError;
use \SDKRuntime\Models\DTO;

final class ApiException5 extends DTO
{
    public RequestError $requestError;
}
