<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Resource2\Companies\Get\ApiException;

use \InfobipSDK\DTOs\People\Resource2\Companies\Get\ApiRequestError\ServiceException;
use \SDKRuntime\Models\DTO;

final class RequestError extends DTO
{
    public ServiceException $serviceException;
}
