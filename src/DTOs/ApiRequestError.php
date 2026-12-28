<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class ApiRequestError extends DTO
{
    public ApiRequestErrorDetails $serviceException;
}
