<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\N2fa;

use \InfobipSDK\DTOs\N2fa\ApiRequestError\ServiceException;
use \SDKRuntime\Models\DTO;

final class ApiRequestError extends DTO
{
    public ServiceException $serviceException;
}
