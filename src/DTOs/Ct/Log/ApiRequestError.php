<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Ct\Log;

use \InfobipSDK\DTOs\Ct\Log\ApiRequestError\ServiceException;
use \SDKRuntime\Models\DTO;

final class ApiRequestError extends DTO
{
    public ServiceException $serviceException;
}
