<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\N2fa\ApiException;

use \InfobipSDK\DTOs\N2fa\ApiRequestError\ServiceException;
use \SDKRuntime\Models\DTO;

final class RequestError extends DTO
{
    public ServiceException $serviceException;
}
