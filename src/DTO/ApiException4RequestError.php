<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ApiException4RequestError extends DTO
{
    public ApiRequestError3ServiceException $serviceException;
}
