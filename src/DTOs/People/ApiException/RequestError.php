<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\ApiException;

use \InfobipSDK\DTOs\People\ApiRequestError\ServiceException;
use \SDKRuntime\Models\DTO;

final class RequestError extends DTO
{
    public ServiceException $serviceException;
}
