<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class RequestError2 extends DTO
{
    public ServiceException2 $serviceException;
}
