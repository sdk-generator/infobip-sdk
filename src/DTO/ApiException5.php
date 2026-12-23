<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ApiException5 extends DTO
{
    public ApiException5RequestError $requestError;
}
