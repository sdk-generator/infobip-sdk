<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Ct\Log\ApiException;

use \InfobipSDK\DTOs\Ct\Log\ApiRequestError\ServiceException;
use \SDKRuntime\Models\DTO;

final class RequestError extends DTO
{
    public ServiceException $serviceException;
}
