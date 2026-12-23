<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class PlatformErrorResponse extends DTO
{
    public RequestError2 $requestError;
}
