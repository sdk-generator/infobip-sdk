<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\ApiException4;

use \InfobipSDK\DTOs\ApiRequestError3\ServiceException;
use \SDKRuntime\Models\DTO;

final class RequestError extends DTO
{
    public ServiceException $serviceException;
}
