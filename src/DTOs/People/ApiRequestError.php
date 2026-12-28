<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People;

use \InfobipSDK\DTOs\People\ApiRequestError\ServiceException;
use \SDKRuntime\Models\DTO;

final class ApiRequestError extends DTO
{
    public ServiceException $serviceException;
}
