<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Resource2\Companies\Get;

use \InfobipSDK\DTOs\People\Resource2\Companies\Get\ApiRequestError\ServiceException;
use \SDKRuntime\Models\DTO;

final class ApiRequestError extends DTO
{
    public ServiceException $serviceException;
}
