<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\ApiRequestError4\ServiceException;
use \SDKRuntime\Models\DTO;

final class ApiRequestError4 extends DTO
{
    public ServiceException $serviceException;
}
