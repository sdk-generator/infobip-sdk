<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ApiException3 extends DTO
{
    public ApiException3RequestError $requestError;
}
