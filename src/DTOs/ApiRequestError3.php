<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\ApiRequestError3\ServiceException;
use \SDKRuntime\Models\DTO;

final class ApiRequestError3 extends DTO
{
    public ServiceException $serviceException;
}
