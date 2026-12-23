<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\ApiException5;

use \InfobipSDK\DTOs\ApiRequestError4\ServiceException;
use \SDKRuntime\Models\DTO;

final class RequestError extends DTO
{
    public ServiceException $serviceException;
}
