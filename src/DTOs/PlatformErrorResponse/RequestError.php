<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\PlatformErrorResponse;

use \SDKRuntime\Models\DTO;

final class RequestError extends DTO
{
    public ServiceException $serviceException;
}
