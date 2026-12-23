<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\ApiRequestError2\ServiceException;
use \SDKRuntime\Models\DTO;

final class ApiRequestError2 extends DTO
{
    public ServiceException $serviceException;
}
