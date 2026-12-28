<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\PlatformErrorResponse\RequestError;
use \SDKRuntime\Models\DTO;

final class PlatformErrorResponse extends DTO
{
    public RequestError $requestError;
}
