<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class RequestError2 extends DTO
{
    public ServiceException2 $serviceException;
}
