<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\ApiException3\RequestError;
use \SDKRuntime\Models\DTO;

final class ApiException3 extends DTO
{
    public RequestError $requestError;
}
