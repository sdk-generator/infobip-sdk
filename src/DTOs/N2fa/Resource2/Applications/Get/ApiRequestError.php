<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\N2fa\Resource2\Applications\Get;

use \InfobipSDK\DTOs\N2fa\Resource2\Applications\Get\ApiRequestError\ServiceException;
use \SDKRuntime\Models\DTO;

final class ApiRequestError extends DTO
{
    public ServiceException $serviceException;
}
