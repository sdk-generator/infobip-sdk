<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ApiRequestError2 extends DTO
{
    public ApiRequestError2ServiceException $serviceException;
}
