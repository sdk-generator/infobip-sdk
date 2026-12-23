<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\ApiException3;

use \InfobipSDK\DTOs\ApiRequestError2\ServiceException;
use \SDKRuntime\Models\DTO;

final class RequestError extends DTO
{
    public ServiceException $serviceException;
}
