<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PlatformErrorResponse extends DTO
{
    public RequestError2 $requestError;
}
