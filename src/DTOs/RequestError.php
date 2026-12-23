<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class RequestError extends DTO
{
    public ServiceException $serviceException;
}
