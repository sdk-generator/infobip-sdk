<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\ApiException4\RequestError;
use \SDKRuntime\Models\DTO;

final class ApiException4 extends DTO
{
    public RequestError $requestError;
}
