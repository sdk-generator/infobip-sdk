<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ApiException3RequestError extends DTO
{
    public ApiRequestError2ServiceException $serviceException;
}
